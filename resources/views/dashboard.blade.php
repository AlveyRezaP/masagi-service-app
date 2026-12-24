<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-1">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Dashboard
            </h2>
            <p class="text-sm text-gray-500">
                Ringkasan layanan perbaikan perangkat digital Masagi Computer.
            </p>
        </div>
    </x-slot>

    @php
        $user = auth()->user();

        $canAccessReports = $user?->hasRole('super_admin')
            || $user?->hasRole('kepala_toko')
            || $user?->hasRole('service_advisor');

        $statusLabels = [
            'pemeriksaan' => 'Pemeriksaan',
            'menunggu_persetujuan' => 'Menunggu Persetujuan',
            'disetujui' => 'Disetujui',
            'perbaikan_servis' => 'Perbaikan / Servis',
            'siap_diambil' => 'Siap Diambil',
            'selesai' => 'Selesai',
            'batal' => 'Batal',
            'tidak_dapat_diperbaiki' => 'Tidak Dapat Diperbaiki',
        ];

        $statusColors = [
            'pemeriksaan' => '#4f46e5',
            'menunggu_persetujuan' => '#d97706',
            'disetujui' => '#2563eb',
            'perbaikan_servis' => '#7c3aed',
            'siap_diambil' => '#0891b2',
            'selesai' => '#16a34a',
            'batal' => '#dc2626',
            'tidak_dapat_diperbaiki' => '#991b1b',
        ];
    @endphp

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-white border border-gray-200 shadow-sm rounded-lg p-5">
                    <p class="text-sm text-gray-500">Total Pelanggan</p>
                    <p class="mt-2 text-3xl font-bold text-gray-900">{{ $totalCustomers }}</p>
                </div>

                <div class="bg-white border border-gray-200 shadow-sm rounded-lg p-5">
                    <p class="text-sm text-gray-500">Total Perangkat</p>
                    <p class="mt-2 text-3xl font-bold text-gray-900">{{ $totalDevices }}</p>
                </div>

                <div class="bg-white border border-gray-200 shadow-sm rounded-lg p-5">
                    <p class="text-sm text-gray-500">Total Layanan</p>
                    <p class="mt-2 text-3xl font-bold text-gray-900">{{ $totalServiceOrders }}</p>
                </div>

                <div class="bg-white border border-gray-200 shadow-sm rounded-lg p-5">
                    <p class="text-sm text-gray-500">Pendapatan Diterima</p>
                    <p class="mt-2 text-2xl font-bold text-gray-900">
                        Rp {{ number_format($totalRevenue ?? 0, 0, ',', '.') }}
                    </p>
                    <p class="mt-2 text-xs text-gray-500">
                        Tagihan selesai Rp {{ number_format($completedBilledAmount ?? 0, 0, ',', '.') }} ·
                        Belum bayar Rp {{ number_format($unpaidCompletedAmount ?? 0, 0, ',', '.') }}
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-white border border-gray-200 shadow-sm rounded-lg p-5">
                    <p class="text-sm text-gray-500">Sedang Diproses</p>
                    <p class="mt-2 text-3xl font-bold" style="color: #4f46e5;">
                        {{ $ongoingServiceOrders }}
                    </p>
                </div>

                <div class="bg-white border border-gray-200 shadow-sm rounded-lg p-5">
                    <p class="text-sm text-gray-500">Menunggu Persetujuan</p>
                    <p class="mt-2 text-3xl font-bold" style="color: #d97706;">
                        {{ $waitingApproval }}
                    </p>
                </div>

                <div class="bg-white border border-gray-200 shadow-sm rounded-lg p-5">
                    <p class="text-sm text-gray-500">Siap Diambil</p>
                    <p class="mt-2 text-3xl font-bold" style="color: #0891b2;">
                        {{ $readyToPickup }}
                    </p>
                </div>

                <div class="bg-white border border-gray-200 shadow-sm rounded-lg p-5">
                    <p class="text-sm text-gray-500">Selesai</p>
                    <p class="mt-2 text-3xl font-bold" style="color: #16a34a;">
                        {{ $completedServiceOrders }}
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div class="lg:col-span-2 bg-white border border-gray-200 shadow-sm rounded-lg overflow-hidden">
                    <div class="px-5 py-4 border-b border-gray-200 flex items-center justify-between">
                        <div>
                            <h3 class="font-bold text-gray-900">
                                Layanan Terbaru
                            </h3>
                            <p class="text-sm text-gray-500">
                                Lima data layanan perbaikan terakhir.
                            </p>
                        </div>

                        <a href="{{ route('service-orders.index') }}"
                           style="background-color: #111827; color: white;"
                           class="px-4 py-2 rounded-md text-sm font-semibold">
                            Lihat Semua
                        </a>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-5 py-3 text-left text-xs font-bold text-gray-500 uppercase">
                                        Resi
                                    </th>
                                    <th class="px-5 py-3 text-left text-xs font-bold text-gray-500 uppercase">
                                        Pelanggan
                                    </th>
                                    <th class="px-5 py-3 text-left text-xs font-bold text-gray-500 uppercase">
                                        Perangkat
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
                                @forelse ($recentServiceOrders as $order)
                                    <tr>
                                        <td class="px-5 py-4 text-sm font-semibold text-gray-900">
                                            {{ $order->receipt_code }}
                                            <div class="text-xs text-gray-500">
                                                {{ $order->created_at->format('d/m/Y H:i') }}
                                            </div>
                                        </td>

                                        <td class="px-5 py-4 text-sm text-gray-700">
                                            {{ $order->customer?->name ?? '-' }}
                                        </td>

                                        <td class="px-5 py-4 text-sm text-gray-700">
                                            {{ ucfirst($order->device?->device_type ?? '-') }}
                                            <div class="text-xs text-gray-500">
                                                {{ $order->device?->brand ?? '-' }}
                                                {{ $order->device?->model ? ' / ' . $order->device?->model : '' }}
                                            </div>
                                        </td>

                                        <td class="px-5 py-4 text-sm">
                                            <span class="inline-flex px-3 py-1 rounded-full text-xs font-bold"
                                                  style="background-color: {{ $statusColors[$order->status] ?? '#6b7280' }}; color: white;">
                                                {{ $statusLabels[$order->status] ?? $order->status }}
                                            </span>
                                        </td>

                                        <td class="px-5 py-4 text-sm text-right">
                                            <a href="{{ route('service-orders.show', $order) }}"
                                               class="font-semibold"
                                               style="color: #4f46e5;">
                                                Detail
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-5 py-8 text-center text-sm text-gray-500">
                                            Belum ada data layanan perbaikan.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="bg-white border border-gray-200 shadow-sm rounded-lg p-5">
                    <h3 class="font-bold text-gray-900">
                        Akses Cepat
                    </h3>
                    <p class="text-sm text-gray-500 mt-1 mb-4">
                        Menu utama aplikasi.
                    </p>

                    <div class="space-y-3">
                        <a href="{{ route('customers.index') }}"
                           style="background-color: #4f46e5; color: white;"
                           class="block w-full text-center px-4 py-3 rounded-md text-sm font-semibold">
                            Data Pelanggan
                        </a>

                        <a href="{{ route('service-orders.index') }}"
                           style="background-color: #111827; color: white;"
                           class="block w-full text-center px-4 py-3 rounded-md text-sm font-semibold">
                            Layanan Perbaikan
                        </a>

                        @if ($canAccessReports)
                            <a href="{{ route('reports.service-orders') }}"
                               style="background-color: #047857; color: white;"
                               class="block w-full text-center px-4 py-3 rounded-md text-sm font-semibold">
                                Laporan Layanan
                            </a>
                        @endif

                        <a href="{{ route('tracking.index') }}"
                           style="background-color: #0891b2; color: white;"
                           class="block w-full text-center px-4 py-3 rounded-md text-sm font-semibold">
                            Halaman Tracking
                        </a>
                    </div>

                    <div class="mt-6 rounded-md bg-gray-50 border border-gray-200 p-4">
                        <p class="text-sm font-semibold text-gray-800">
                            Catatan Sistem
                        </p>
                        <p class="text-sm text-gray-600 mt-1">
                            Dashboard ini menampilkan ringkasan data pelanggan, perangkat, layanan, status perbaikan, pendapatan yang sudah diterima dari pembayaran Lunas, serta akses cepat menuju laporan layanan.
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>