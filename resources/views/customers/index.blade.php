<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Data Pelanggan
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                Mengelola data pelanggan biasa dan instansi Masagi Computer.
            </p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 rounded-lg bg-green-50 border border-green-200 px-4 py-3 text-sm text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-4 rounded-lg bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">
                    {{ session('error') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">

                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900">
                                Daftar Pelanggan
                            </h3>
                            <p class="text-sm text-gray-500">
                                Data pelanggan digunakan untuk pencatatan layanan perbaikan.
                            </p>
                        </div>

                        <a href="{{ route('customers.create') }}"
                           class="inline-flex items-center justify-center px-4 py-2 bg-gray-900 rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                            Tambah Pelanggan
                        </a>
                    </div>

                    <form method="GET" action="{{ route('customers.index') }}" class="mb-6">
                        <div class="flex flex-col md:flex-row gap-3">
                            <input type="text"
                                   name="search"
                                   value="{{ $search }}"
                                   placeholder="Cari nama, nomor HP, atau instansi..."
                                   class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">

                            <button type="submit"
                                    class="px-4 py-2 bg-indigo-600 text-white rounded-md text-sm font-semibold hover:bg-indigo-700">
                                Cari
                            </button>

                            @if ($search)
                                <a href="{{ route('customers.index') }}"
                                   class="px-4 py-2 bg-gray-100 text-gray-700 rounded-md text-sm font-semibold hover:bg-gray-200 text-center">
                                    Reset
                                </a>
                            @endif
                        </div>
                    </form>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">
                                        Pelanggan
                                    </th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">
                                        Jenis
                                    </th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">
                                        Kontak
                                    </th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">
                                        Instansi
                                    </th>
                                    <th class="px-4 py-3 text-right text-xs font-semibold text-gray-500 uppercase">
                                        Aksi
                                    </th>
                                </tr>
                            </thead>

                            <tbody class="bg-white divide-y divide-gray-100">
                                @forelse ($customers as $customer)
                                    <tr>
                                        <td class="px-4 py-3">
                                            <div class="font-semibold text-gray-900">
                                                {{ $customer->name }}
                                            </div>
                                            <div class="text-xs text-gray-500">
                                                Dibuat: {{ $customer->created_at->format('d M Y H:i') }}
                                            </div>
                                        </td>

                                        <td class="px-4 py-3">
                                            @if ($customer->customer_type === 'instansi')
                                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-700">
                                                    Instansi
                                                </span>
                                            @else
                                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-700">
                                                    Biasa
                                                </span>
                                            @endif
                                        </td>

                                        <td class="px-4 py-3 text-sm text-gray-700">
                                            <div>{{ $customer->phone }}</div>
                                            <div class="text-xs text-gray-500">
                                                {{ $customer->email ?: '-' }}
                                            </div>
                                        </td>

                                        <td class="px-4 py-3 text-sm text-gray-700">
                                            {{ $customer->institution_name ?: '-' }}
                                        </td>

                                        <td class="px-4 py-3">
                                            <div class="flex justify-end gap-2">
                                                <a href="{{ route('customers.show', $customer) }}"
                                                   class="text-sm font-semibold text-indigo-600 hover:text-indigo-900">
                                                    Detail
                                                </a>

                                                <a href="{{ route('customers.edit', $customer) }}"
                                                   class="text-sm font-semibold text-yellow-600 hover:text-yellow-900">
                                                    Edit
                                                </a>

                                                <form method="POST"
                                                      action="{{ route('customers.destroy', $customer) }}"
                                                      onsubmit="return confirm('Yakin ingin menghapus pelanggan ini?')">
                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit"
                                                            class="text-sm font-semibold text-red-600 hover:text-red-900">
                                                        Hapus
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-4 py-8 text-center text-sm text-gray-500">
                                            Belum ada data pelanggan.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-6">
                        {{ $customers->links() }}
                    </div>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>