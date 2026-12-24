<?php

namespace App\Http\Controllers;

use App\Models\ServiceOrder;

use App\Models\ActivityLog;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserManagementController extends Controller
{
    public function index(): View
    {
        $users = User::with('role')
            ->latest()
            ->paginate(10);

        return view('users.index', [
            'users' => $users,
        ]);
    }

    public function create(): View
    {
        $roles = Role::orderBy('label')->get();

        return view('users.create', [
            'roles' => $roles,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'role_id' => ['required', 'exists:roles,id'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'role_id.required' => 'Role wajib dipilih.',
            'role_id.exists' => 'Role tidak ditemukan.',
            'name.required' => 'Nama user wajib diisi.',
            'email.required' => 'Email user wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sesuai.',
        ]);

        $newUser = User::create([
            'role_id' => $data['role_id'],
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'is_active' => $request->boolean('is_active'),
        ] );
        ActivityLog::record('created', $newUser, $newUser->name);

        return redirect()
            ->route('users.index')
            ->with('success', 'User internal berhasil ditambahkan.');
    }

    public function edit(User $user): View
    {
        $roles = Role::orderBy('label')->get();

        return view('users.edit', [
            'user' => $user,
            'roles' => $roles,
            'activeOrderCount' => $user->assignedServiceOrders()->whereNotIn('status', ['selesai','batal','tidak_dapat_diperbaiki'])->count(),
            'replacementTechnicians' => User::where('is_active', true)->where('id', '!=', $user->id)->whereHas('role', fn ($q) => $q->where('name', 'teknisi'))->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $isCurrentUser = auth()->id() === $user->id;

        $data = $request->validate([
            'role_id' => [
                $isCurrentUser ? 'nullable' : 'required',
                'exists:roles,id',
            ],
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'is_active' => ['nullable', 'boolean'],
            'replacement_technician_id' => ['nullable', 'exists:users,id'],
        ], [
            'role_id.required' => 'Role wajib dipilih.',
            'role_id.exists' => 'Role tidak ditemukan.',
            'name.required' => 'Nama user wajib diisi.',
            'email.required' => 'Email user wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sesuai.',
        ]);

        $activeOrders = $user->assignedServiceOrders()->whereNotIn('status', ['selesai','batal','tidak_dapat_diperbaiki']);
        $willDeactivate = ! $isCurrentUser && ! $request->boolean('is_active');
        if ($willDeactivate && $activeOrders->exists() && empty($data['replacement_technician_id'])) {
            return back()->withInput()->with('error', 'Teknisi masih mempunyai '.$activeOrders->count().' layanan aktif. Pilih teknisi pengganti terlebih dahulu.');
        }
        if ($willDeactivate && ! empty($data['replacement_technician_id'])) {
            $activeOrders->update(['technician_id' => $data['replacement_technician_id']]);
        }

        $user->name = $data['name'];
        $user->email = $data['email'];

        if (! $isCurrentUser) {
            $user->role_id = $data['role_id'];
            $user->is_active = $request->boolean('is_active');
        } else {
            $user->is_active = true;
        }

        if (! empty($data['password'])) {
            $user->password = Hash::make($data['password']);
        }

        $user->save();
        ActivityLog::record('updated', $user, $user->name, 'Aktif: '.($user->is_active ? 'ya' : 'tidak'));

        return redirect()
            ->route('users.index')
            ->with('success', 'User internal berhasil diperbarui.');
    }

    public function toggleActive(User $user): RedirectResponse
    {
        if (auth()->id() === $user->id) {
            return back()->with('error', 'User yang sedang login tidak dapat dinonaktifkan.');
        }

        if ($user->is_active && $user->assignedServiceOrders()->whereNotIn('status', ['selesai','batal','tidak_dapat_diperbaiki'])->exists()) {
            return back()->with('error', 'Teknisi masih mempunyai layanan aktif. Pindahkan tugasnya melalui form edit user terlebih dahulu.');
        }

        $user->update([
            'is_active' => ! $user->is_active,
        ]);

        return back()->with('success', 'Status user berhasil diperbarui.');
    }
}
