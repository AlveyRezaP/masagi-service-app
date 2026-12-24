<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-1">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Edit User Internal
            </h2>
            <p class="text-sm text-gray-500">
                Perbarui data akun internal aplikasi Masagi Computer.
            </p>
        </div>
    </x-slot>

    @php
        $isCurrentUser = auth()->id() === $user->id;
    @endphp

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white border border-gray-200 shadow-sm rounded-lg overflow-hidden">
                <div class="px-5 py-4 border-b border-gray-200">
                    <h3 class="font-bold text-gray-900">
                        Form Edit User
                    </h3>
                    <p class="text-sm text-gray-500">
                        Kosongkan password jika tidak ingin mengubah password.
                    </p>
                </div>

                <form method="POST" action="{{ route('users.update', $user) }}" class="p-5 space-y-5">
                    @csrf
                    @method('PUT')

                    @if ($isCurrentUser)
                        <div class="rounded-md border border-blue-200 bg-blue-50 px-4 py-3 text-sm text-blue-800">
                            Akun ini sedang digunakan untuk login. Role dan status aktif tidak dapat diubah agar akses akun tetap aman.
                        </div>
                    @endif

                    <div>
                        <label for="role_id" class="block text-sm font-medium text-gray-700">
                            Role
                        </label>

                        @if ($isCurrentUser)
                            <input type="hidden" name="role_id" value="{{ $user->role_id }}">

                            <select id="role_id"
                                    class="mt-1 block w-full rounded-md border-gray-300 bg-gray-100 text-gray-600 shadow-sm"
                                    disabled>
                                @foreach ($roles as $role)
                                    <option value="{{ $role->id }}" @selected($user->role_id == $role->id)>
                                        {{ $role->label }} ({{ $role->name }})
                                    </option>
                                @endforeach
                            </select>

                            <p class="mt-1 text-xs text-gray-500">
                                Role akun yang sedang login tidak dapat diubah dari halaman ini.
                            </p>
                        @else
                            <select id="role_id"
                                    name="role_id"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                    required>
                                <option value="">Pilih Role</option>

                                @foreach ($roles as $role)
                                    <option value="{{ $role->id }}" @selected(old('role_id', $user->role_id) == $role->id)>
                                        {{ $role->label }} ({{ $role->name }})
                                    </option>
                                @endforeach
                            </select>
                        @endif

                        @error('role_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700">
                            Nama User
                        </label>
                        <input type="text"
                               id="name"
                               name="name"
                               value="{{ old('name', $user->name) }}"
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                               required>

                        @error('name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700">
                            Email
                        </label>
                        <input type="email"
                               id="email"
                               name="email"
                               value="{{ old('email', $user->email) }}"
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                               required>

                        @error('email')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label for="password" class="block text-sm font-medium text-gray-700">
                                Password Baru
                            </label>
                            <input type="password"
                                   id="password"
                                   name="password"
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">

                            @error('password')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="password_confirmation" class="block text-sm font-medium text-gray-700">
                                Konfirmasi Password Baru
                            </label>
                            <input type="password"
                                   id="password_confirmation"
                                   name="password_confirmation"
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>
                    </div>

                    <div>
                        @if ($isCurrentUser)
                            <input type="hidden" name="is_active" value="1">

                            <div class="flex items-center gap-2">
                                <input type="checkbox"
                                       id="is_active"
                                       value="1"
                                       class="rounded border-gray-300 text-indigo-600 shadow-sm"
                                       checked
                                       disabled>

                                <label for="is_active" class="text-sm text-gray-700">
                                    User aktif
                                </label>
                            </div>

                            <p class="mt-1 text-xs text-gray-500">
                                Status akun yang sedang login tidak dapat dinonaktifkan.
                            </p>
                        @else
                            <div class="flex items-center gap-2">
                                <input type="checkbox"
                                       id="is_active"
                                       name="is_active"
                                       value="1"
                                       class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                                       @checked(old('is_active', $user->is_active))>

                                <label for="is_active" class="text-sm text-gray-700">
                                    User aktif
                                </label>
                            </div>
                        @endif
                    </div>

                                        @if (($activeOrderCount ?? 0) > 0)
                        <div class="rounded-md border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800">
                            User ini masih mempunyai {{ $activeOrderCount }} layanan aktif. Bila dinonaktifkan, pilih teknisi pengganti.
                            <select name="replacement_technician_id" class="mt-2 block w-full rounded-md border-gray-300 shadow-sm">
                                <option value="">Pilih teknisi pengganti</option>
                                @foreach ($replacementTechnicians as $technician)
                                    <option value="{{ $technician->id }}">{{ $technician->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    @endif
                    <div class="flex items-center justify-between pt-4 border-t border-gray-200">
                        <a href="{{ route('users.index') }}"
                           style="background-color: #e5e7eb; color: #111827;"
                           class="px-4 py-2 rounded-md text-sm font-semibold">
                            Kembali
                        </a>

                        <button type="submit"
                                style="background-color: #111827; color: white;"
                                class="px-4 py-2 rounded-md text-sm font-semibold">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</x-app-layout>