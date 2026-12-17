<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-1">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Manajemen User Internal
            </h2>
            <p class="text-sm text-gray-500">
                Kelola akun service advisor, teknisi, kepala toko, dan super admin.
            </p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if (session('success'))
                <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-md text-sm">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-md text-sm">
                    {{ session('error') }}
                </div>
            @endif

            <div class="bg-white border border-gray-200 shadow-sm rounded-lg overflow-hidden">
                <div class="px-5 py-4 border-b border-gray-200 flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h3 class="font-bold text-gray-900">
                            Daftar User
                        </h3>
                        <p class="text-sm text-gray-500">
                            Data akun internal yang dapat mengakses aplikasi.
                        </p>
                    </div>

                    <a href="{{ route('users.create') }}"
                       style="background-color: #111827; color: white;"
                       class="px-4 py-2 rounded-md text-sm font-semibold">
                        Tambah User
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-5 py-3 text-left text-xs font-bold text-gray-500 uppercase">
                                    Nama
                                </th>
                                <th class="px-5 py-3 text-left text-xs font-bold text-gray-500 uppercase">
                                    Email
                                </th>
                                <th class="px-5 py-3 text-left text-xs font-bold text-gray-500 uppercase">
                                    Role
                                </th>
                                <th class="px-5 py-3 text-left text-xs font-bold text-gray-500 uppercase">
                                    Status
                                </th>
                                <th class="px-5 py-3 text-right text-xs font-bold text-gray-500 uppercase">
                                    Aksi
                                </th>
                            </tr>
                        </thead>

                        <tbody class="bg-white divide-y divide-gray-100">
                            @forelse ($users as $user)
                                @php
                                    $isCurrentUser = auth()->id() === $user->id;
                                @endphp

                                <tr>
                                    <td class="px-5 py-4 text-sm">
                                        <div class="font-semibold text-gray-900">
                                            {{ $user->name }}
                                        </div>

                                        @if ($isCurrentUser)
                                            <div class="mt-1 inline-flex px-2 py-1 rounded-full text-xs font-semibold"
                                                 style="background-color: #eef2ff; color: #4338ca;">
                                                Akun sedang login
                                            </div>
                                        @endif
                                    </td>

                                    <td class="px-5 py-4 text-sm text-gray-700">
                                        {{ $user->email }}
                                    </td>

                                    <td class="px-5 py-4 text-sm text-gray-700">
                                        {{ $user->role?->label ?? '-' }}
                                        <div class="text-xs text-gray-500">
                                            {{ $user->role?->name ?? '-' }}
                                        </div>
                                    </td>

                                    <td class="px-5 py-4 text-sm">
                                        @if ($user->is_active)
                                            <span class="inline-flex px-3 py-1 rounded-full text-xs font-bold"
                                                  style="background-color: #16a34a; color: white;">
                                                Aktif
                                            </span>
                                        @else
                                            <span class="inline-flex px-3 py-1 rounded-full text-xs font-bold"
                                                  style="background-color: #dc2626; color: white;">
                                                Nonaktif
                                            </span>
                                        @endif
                                    </td>

                                    <td class="px-5 py-4 text-sm text-right">
                                        <div class="flex justify-end items-center gap-2">
                                            <a href="{{ route('users.edit', $user) }}"
                                               style="background-color: #f59e0b; color: white;"
                                               class="px-3 py-2 rounded-md text-xs font-semibold">
                                                Edit
                                            </a>

                                            @if (! $isCurrentUser)
                                                <form method="POST"
                                                      action="{{ route('users.toggle-active', $user) }}"
                                                      onsubmit="return confirm('Yakin ingin mengubah status user ini?')">
                                                    @csrf
                                                    @method('PATCH')

                                                    <button type="submit"
                                                            style="background-color: {{ $user->is_active ? '#dc2626' : '#16a34a' }}; color: white;"
                                                            class="px-3 py-2 rounded-md text-xs font-semibold">
                                                        {{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                                    </button>
                                                </form>
                                            @else
                                                <span class="px-3 py-2 rounded-md text-xs font-semibold"
                                                      style="background-color: #e5e7eb; color: #374151;">
                                                    Tidak dapat dinonaktifkan
                                                </span>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-5 py-8 text-center text-sm text-gray-500">
                                        Belum ada data user internal.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="px-5 py-4 border-t border-gray-200">
                    {{ $users->links() }}
                </div>
            </div>

        </div>
    </div>
</x-app-layout>