<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Detail Pelanggan
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                Informasi pelanggan yang tersimpan pada aplikasi layanan Masagi Computer.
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

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">

                    <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-4 mb-6">
                        <div>
                            <h3 class="text-xl font-semibold text-gray-900">
                                {{ $customer->name }}
                            </h3>

                            <div class="mt-2">
                                @if ($customer->customer_type === 'instansi')
                                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-700">
                                        Instansi
                                    </span>
                                @else
                                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-700">
                                        Pelanggan Biasa
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="flex gap-2">
                            <a href="{{ route('customers.index') }}"
                               class="px-4 py-2 bg-gray-100 text-gray-700 rounded-md text-sm font-semibold hover:bg-gray-200">
                                Kembali
                            </a>

                            <a href="{{ route('customers.edit', $customer) }}"
                               class="px-4 py-2 bg-yellow-500 text-white rounded-md text-sm font-semibold hover:bg-yellow-600">
                                Edit Pelanggan
                            </a>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="border border-gray-100 rounded-lg p-4">
                            <h4 class="font-semibold text-gray-900 mb-3">
                                Data Kontak
                            </h4>

                            <dl class="space-y-3 text-sm">
                                <div>
                                    <dt class="text-gray-500">Nama Pelanggan</dt>
                                    <dd class="font-medium text-gray-900">
                                        {{ $customer->name }}
                                    </dd>
                                </div>

                                <div>
                                    <dt class="text-gray-500">Nomor HP</dt>
                                    <dd class="font-medium text-gray-900">
                                        {{ $customer->phone }}
                                    </dd>
                                </div>

                                <div>
                                    <dt class="text-gray-500">Email</dt>
                                    <dd class="font-medium text-gray-900">
                                        {{ $customer->email ?: '-' }}
                                    </dd>
                                </div>

                                <div>
                                    <dt class="text-gray-500">Alamat</dt>
                                    <dd class="font-medium text-gray-900 whitespace-pre-line">
                                        {{ $customer->address ?: '-' }}
                                    </dd>
                                </div>
                            </dl>
                        </div>

                        <div class="border border-gray-100 rounded-lg p-4">
                            <h4 class="font-semibold text-gray-900 mb-3">
                                Data Instansi
                            </h4>

                            <dl class="space-y-3 text-sm">
                                <div>
                                    <dt class="text-gray-500">Nama Instansi</dt>
                                    <dd class="font-medium text-gray-900">
                                        {{ $customer->institution_name ?: '-' }}
                                    </dd>
                                </div>

                                <div>
                                    <dt class="text-gray-500">Penanggung Jawab Instansi</dt>
                                    <dd class="font-medium text-gray-900">
                                        {{ $customer->institution_contact_person ?: '-' }}
                                    </dd>
                                </div>

                                <div>
                                    <dt class="text-gray-500">Nomor Kontak Instansi</dt>
                                    <dd class="font-medium text-gray-900">
                                        {{ $customer->institution_phone ?: '-' }}
                                    </dd>
                                </div>
                            </dl>
                        </div>
                    </div>

                    <div class="mt-6 border border-gray-100 rounded-lg p-4">
                        <h4 class="font-semibold text-gray-900 mb-2">
                            Catatan
                        </h4>

                        <p class="text-sm text-gray-700 whitespace-pre-line">
                            {{ $customer->notes ?: 'Tidak ada catatan.' }}
                        </p>
                    </div>

                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">

                        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3 mb-4">
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900">
                                    Perangkat Pelanggan
                                </h3>
                                <p class="text-sm text-gray-500">
                                    Daftar perangkat milik pelanggan ini.
                                </p>
                            </div>

                            <a href="{{ route('customers.devices.create', $customer) }}"
                               class="inline-flex items-center justify-center px-4 py-2 bg-gray-900 text-white rounded-md text-sm font-semibold hover:bg-gray-700">
                                Tambah Perangkat
                            </a>
                        </div>

                        @if ($customer->devices->count())
                            <div class="space-y-3">
                                @foreach ($customer->devices as $device)
                                    <div class="border border-gray-100 rounded-lg p-4">
                                        <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-3">
                                            <div>
                                                <p class="font-semibold text-gray-900">
                                                    {{ $device->displayName() ?: 'Perangkat' }}
                                                </p>

                                                <p class="text-sm text-gray-500">
                                                    Serial Number: {{ $device->serial_number ?: '-' }}
                                                </p>

                                                <p class="text-sm text-gray-500 mt-1">
                                                    Kelengkapan: {{ $device->accessories ?: '-' }}
                                                </p>

                                                <p class="text-sm text-gray-500 mt-1">
                                                    Kondisi Awal: {{ $device->initial_condition ?: '-' }}
                                                </p>

                                                @if ($device->notes)
                                                    <p class="text-sm text-gray-500 mt-1">
                                                        Catatan: {{ $device->notes }}
                                                    </p>
                                                @endif
                                            </div>

                                            <div class="flex gap-2">
                                                <a href="{{ route('devices.edit', $device) }}"
                                                   class="text-sm font-semibold text-yellow-600 hover:text-yellow-900">
                                                    Edit
                                                </a>

                                                <form method="POST"
                                                      action="{{ route('devices.destroy', $device) }}"
                                                      onsubmit="return confirm('Yakin ingin menghapus perangkat ini?')">
                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit"
                                                            class="text-sm font-semibold text-red-600 hover:text-red-900">
                                                        Hapus
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="border border-dashed border-gray-200 rounded-lg p-6 text-center">
                                <p class="text-sm text-gray-500 mb-4">
                                    Belum ada perangkat yang tercatat untuk pelanggan ini.
                                </p>

                                <a href="{{ route('customers.devices.create', $customer) }}"
                                   class="inline-flex items-center justify-center px-4 py-2 bg-gray-900 text-white rounded-md text-sm font-semibold hover:bg-gray-700">
                                    Tambah Perangkat Pertama
                                </a>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">
                            Riwayat Layanan
                        </h3>

                        @if ($customer->serviceOrders->count())
                            <div class="space-y-3">
                                @foreach ($customer->serviceOrders as $serviceOrder)
                                    <div class="border border-gray-100 rounded-lg p-4">
                                        <p class="font-semibold text-gray-900">
                                            {{ $serviceOrder->receipt_code }}
                                        </p>

                                        <p class="text-sm text-gray-500">
                                            Status: {{ str_replace('_', ' ', $serviceOrder->status) }}
                                        </p>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-sm text-gray-500">
                                Belum ada layanan perbaikan untuk pelanggan ini.
                            </p>
                        @endif
                    </div>
                </div>

            </div>

        </div>
    </div>
</x-app-layout>