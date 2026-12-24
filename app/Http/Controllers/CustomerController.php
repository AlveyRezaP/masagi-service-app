<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;

use App\Http\Requests\StoreCustomerRequest;
use App\Http\Requests\UpdateCustomerRequest;
use App\Models\Customer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CustomerController extends Controller
{
    /**
     * Menampilkan daftar customer.
     */
    public function index(Request $request): View
    {
        $search = $request->input('search');

        $customers = Customer::query()
            ->when($search, function ($query) use ($search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('name', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%")
                        ->orWhere('institution_name', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('customers.index', compact('customers', 'search'));
    }

    /**
     * Menampilkan form tambah customer.
     */
    public function create(): View
    {
        return view('customers.create');
    }

    /**
     * Menyimpan customer baru.
     */
    public function store(StoreCustomerRequest $request): RedirectResponse
    {
        $customer = Customer::create($request->validated());
        ActivityLog::record('created', $customer, $customer->name);

        return redirect()
            ->route('customers.index')
            ->with('success', 'Data pelanggan berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail customer.
     */
    public function show(Customer $customer): View
    {
        $customer->load(['devices', 'serviceOrders']);

        return view('customers.show', compact('customer'));
    }

    /**
     * Menampilkan form edit customer.
     */
    public function edit(Customer $customer): View
    {
        return view('customers.edit', compact('customer'));
    }

    /**
     * Memperbarui data pelanggan.
     */
    public function update(UpdateCustomerRequest $request, Customer $customer): RedirectResponse
    {
        $customer->update($request->validated());
        ActivityLog::record('updated', $customer, $customer->name);

        return redirect()
            ->route('customers.show', $customer)
            ->with('success', 'Data pelanggan berhasil diperbarui.');
    }

    /**
     * Menghapus customer menggunakan soft delete.
     */
    public function destroy(Customer $customer): RedirectResponse
    {
        if ($customer->serviceOrders()->exists()) {
            return redirect()
                ->route('customers.index')
                ->with('error', 'Pelanggan tidak dapat dihapus karena sudah memiliki data layanan.');
        }

        ActivityLog::record('deleted', $customer, $customer->name);
        $customer->delete();

        return redirect()
            ->route('customers.index')
            ->with('success', 'Data pelanggan berhasil dihapus.');
    }
}