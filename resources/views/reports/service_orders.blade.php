<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Laporan Layanan Perbaikan
            </h2>

            <div class="no-print flex gap-2">
                <button type="button"
                        onclick="window.print()"
                        style="background-color: #111827; color: white;"
                        class="inline-flex items-center px-4 py-2 rounded-md text-xs font-semibold uppercase tracking-widest">
                    Cetak / PDF
                </button>

                <a href="{{ route('reports.service-orders.export-csv', request()->query()) }}"
                   style="background-color: #047857; color: white;"
                   class="inline-flex items-center px-4 py-2 rounded-md text-xs font-semibold uppercase tracking-widest">
                    Export Excel
                </a>
            </div>
        </div>
    </x-slot>

    <style>
        @media print {
            .no-print {
                display: none !important;
            }

            nav,
            header {
                display: none !important;
            }

            body {
                background: white !important;
            }

            .print-area {
                box-shadow: none !important;
                border: none !important;
            }

            table {
                font-size: 11px !important;
            }
        }
    </style>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Filter --}}
            <div class="no-print bg-white shadow sm:rounded-lg p-6">
                @if ($errors->any())
                    <div class="mb-4 rounded-md bg-red-50 p-4 text-sm text-red-700">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif
                <form method="GET" action="{{ route('reports.service-orders') }}" class="space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label for="date_from" class="block text-sm font-medium text-gray-700">
                                Dari Tanggal
                            </label>
                            <input type="date"
                                   id="date_from"
                                   name="date_from"
                                   value="{{ $filters['date_from'] ?? '' }}"
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        </div>

                        <div>
                            <label for="date_to" class="block text-sm font-medium text-gray-700">
                                Sampai Tanggal
                            </label>
                            <input type="date"
                                   id="date_to"
                                   name="date_to"
                                   value="{{ $filters['date_to'] ?? '' }}"
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        </div>

                        <div>
                            <label for="status" class="block text-sm font-medium text-gray-700">
                                Status
                            </label>
                            <select id="status"
                                    name="status"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                <option value="">Semua Status</option>
                                @foreach ($statusOptions as $value => $label)
                                    <option value="{{ $value }}" @selected(($filters['status'] ?? '') === $value)>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="service_type" class="block text-sm font-medium text-gray-700">
                                Jenis Layanan
                            </label>
                            <select id="service_type"
                                    name="service_type"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                <option value="">Semua Jenis</option>
                                @foreach ($serviceTypes as $value => $label)
                                    <option value="{{ $value }}" @selected(($filters['service_type'] ?? '') === $value)>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="service_location" class="block text-sm font-medium text-gray-700">
                                Lokasi Layanan
                            </label>
                            <select id="service_location"
                                    name="service_location"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                <option value="">Semua Lokasi</option>
                                @foreach ($serviceLocations as $value => $label)
                                    <option value="{{ $value }}" @selected(($filters['service_location'] ?? '') === $value)>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="technician_id" class="block text-sm font-medium text-gray-700">
                                Teknisi
                            </label>
                            <select id="technician_id"
                                    name="technician_id"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                <option value="">Semua Teknisi</option>
                                @foreach ($technicians as $technician)
                                    <option value="{{ $technician->id }}" @selected((string) ($filters['technician_id'] ?? '') === (string) $technician->id)>
                                        {{ $technician->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="payment_status" class="block text-sm font-medium text-gray-700">Status Pembayaran</label>
                            <select id="payment_status" name="payment_status" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                <option value="">Semua Pembayaran</option>
                                <option value="belum_bayar" @selected(($filters['payment_status'] ?? '') === 'belum_bayar')>Belum Bayar</option>
                                <option value="lunas" @selected(($filters['payment_status'] ?? '') === 'lunas')>Lunas</option>
                            </select>
                        </div>                    </div>

                    <div class="flex flex-wrap gap-2">
                        <button type="submit"
                                style="background-color: #111827; color: white;"
                                class="inline-flex items-center px-4 py-2 rounded-md text-xs font-semibold uppercase tracking-widest">
                            Tampilkan
                        </button>

                        <a href="{{ route('reports.service-orders') }}"
                           style="background-color: #e5e7eb; color: #111827;"
                           class="inline-flex items-center px-4 py-2 rounded-md text-xs font-semibold uppercase tracking-widest">
                            Reset Filter
                        </a>
                    </div>
                </form>
            </div>

            {{-- Area Cetak --}}
            <div class="print-area bg-white shadow sm:rounded-lg p-6 space-y-6">

                {{-- Header Laporan --}}
                <div class="text-center border-b pb-4">
                    <h1 class="text-xl font-bold text-gray-900">
                        MASAGI COMPUTER
                    </h1>
                    <p class="text-sm text-gray-600">
                        Laporan Layanan Perbaikan Perangkat Digital
                    </p>
                    <p class="text-xs text-gray-500 mt-1">
                        Dicetak pada: {{ now()->format('d/m/Y H:i') }}
                    </p>
                </div>

                {{-- Ringkasan --}}
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="border rounded-lg p-4">
                        <p class="text-xs text-gray-500 uppercase">Total Layanan</p>
                        <p class="text-2xl font-bold text-gray-900">
                            {{ $summary['total_orders'] }}
                        </p>
                    </div>

                    <div class="border rounded-lg p-4">
                        <p class="text-xs text-gray-500 uppercase">Sedang Berjalan</p>
                        <p class="text-2xl font-bold text-gray-900">
                            {{ $summary['ongoing_orders'] }}
                        </p>
                    </div>

                    <div class="border rounded-lg p-4">
                        <p class="text-xs text-gray-500 uppercase">Selesai</p>
                        <p class="text-2xl font-bold text-gray-900">
                            {{ $summary['completed_orders'] }}
                        </p>
                    </div>

                    <div class="border rounded-lg p-4">
                        <p class="text-xs text-gray-500 uppercase">Total Tagihan Selesai</p>
                        <p class="text-2xl font-bold text-gray-900">
                            Rp {{ number_format((float) ($summary['total_billed_completed'] ?? 0), 0, ',', '.') }}
                        </p>
                    </div>

                    <div class="border rounded-lg p-4">
                        <p class="text-xs text-gray-500 uppercase">Pendapatan Diterima</p>
                        <p class="text-2xl font-bold text-gray-900">
                            Rp {{ number_format((float) $summary['total_revenue'], 0, ',', '.') }}
                        </p>
                    </div>

                    <div class="border rounded-lg p-4">
                        <p class="text-xs text-gray-500 uppercase">Sisa Belum Bayar Selesai</p>
                        <p class="text-2xl font-bold text-gray-900">
                            Rp {{ number_format((float) ($summary['unpaid_completed_amount'] ?? 0), 0, ',', '.') }}
                        </p>
                    </div>
                </div>

                {{-- Info Filter --}}
                <div class="text-sm text-gray-700 border rounded-lg p-4">
                    <p class="font-semibold mb-2">Filter Laporan</p>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-2">
                        <p>
                            Tanggal:
                            {{ $filters['date_from'] ?? '-' }}
                            s.d.
                            {{ $filters['date_to'] ?? '-' }}
                        </p>
                        <p>
                            Status:
                            {{ !empty($filters['status']) ? ($statusOptions[$filters['status']] ?? $filters['status']) : 'Semua' }}
                        </p>
                        <p>
                            Jenis:
                            {{ !empty($filters['service_type']) ? ($serviceTypes[$filters['service_type']] ?? $filters['service_type']) : 'Semua' }}
                        </p>
                        <p>
                            Lokasi:
                            {{ !empty($filters['service_location']) ? ($serviceLocations[$filters['service_location']] ?? $filters['service_location']) : 'Semua' }}
                        </p>
                        <p>
                            Teknisi:
                            @php
                                $selectedTechnician = $technicians->firstWhere('id', (int) ($filters['technician_id'] ?? 0));
                            @endphp
                            {{ $selectedTechnician?->name ?? 'Semua' }}
                        </p>
                    </div>
                </div>

                {{-- Tabel Laporan --}}
                <div class="overflow-x-auto">
                    <table class="min-w-full border border-gray-200 divide-y divide-gray-200">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="px-3 py-2 text-left text-xs font-semibold text-gray-700 border">No</th>
                                <th class="px-3 py-2 text-left text-xs font-semibold text-gray-700 border">Tanggal</th>
                                <th class="px-3 py-2 text-left text-xs font-semibold text-gray-700 border">Kode Resi</th>
                                <th class="px-3 py-2 text-left text-xs font-semibold text-gray-700 border">Customer</th>
                                <th class="px-3 py-2 text-left text-xs font-semibold text-gray-700 border">Perangkat</th>
                                <th class="px-3 py-2 text-left text-xs font-semibold text-gray-700 border">Layanan</th>
                                <th class="px-3 py-2 text-left text-xs font-semibold text-gray-700 border">Teknisi</th>
                                <th class="px-3 py-2 text-left text-xs font-semibold text-gray-700 border">Status</th>
                                <th class="px-3 py-2 text-right text-xs font-semibold text-gray-700 border">Total Biaya</th>
                                <th class="px-3 py-2 text-left text-xs font-semibold text-gray-700 border">Status Pembayaran</th>
                                <th class="px-3 py-2 text-right text-xs font-semibold text-gray-700 border">Jumlah Dibayar</th>
                                <th class="px-3 py-2 text-right text-xs font-semibold text-gray-700 border">Sisa Belum Bayar</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse ($serviceOrders as $order)
                                @php
                                    $dateValue = $order->received_at ?? $order->created_at;
                                    $deviceName = '-';

                                    if ($order->device) {
                                        $deviceName = method_exists($order->device, 'displayName')
                                            ? $order->device->displayName()
                                            : trim(($order->device->brand ?? '') . ' ' . ($order->device->model ?? ''));
                                    }
                                @endphp

                                <tr>
                                    <td class="px-3 py-2 text-xs text-gray-700 border">
                                        {{ $serviceOrders->firstItem() + $loop->index }}
                                    </td>

                                    <td class="px-3 py-2 text-xs text-gray-700 border">
                                        {{ $dateValue ? \Illuminate\Support\Carbon::parse($dateValue)->format('d/m/Y H:i') : '-' }}
                                    </td>

                                    <td class="px-3 py-2 text-xs text-gray-700 border font-semibold">
                                        {{ $order->receipt_code ?? '-' }}
                                    </td>

                                    <td class="px-3 py-2 text-xs text-gray-700 border">
                                        <div class="font-semibold">
                                            {{ $order->customer?->name ?? '-' }}
                                        </div>
                                        <div class="text-gray-500">
                                            {{ $order->customer?->phone ?? '-' }}
                                        </div>
                                    </td>

                                    <td class="px-3 py-2 text-xs text-gray-700 border">
                                        {{ $deviceName ?: '-' }}
                                    </td>

                                    <td class="px-3 py-2 text-xs text-gray-700 border">
                                        <div>
                                            {{ $serviceTypes[$order->service_type] ?? $order->service_type ?? '-' }}
                                        </div>
                                        <div class="text-gray-500">
                                            {{ $serviceLocations[$order->service_location] ?? $order->service_location ?? '-' }}
                                        </div>
                                    </td>

                                    <td class="px-3 py-2 text-xs text-gray-700 border">
                                        {{ $order->technician?->name ?? '-' }}
                                    </td>

                                    <td class="px-3 py-2 text-xs text-gray-700 border">
                                        {{ $statusOptions[$order->status] ?? $order->status ?? '-' }}
                                    </td>

                                    <td class="px-3 py-2 text-xs text-gray-700 border text-right">
                                        Rp {{ number_format((float) ($order->total_cost ?? 0), 0, ',', '.') }}
                                    </td>

                                    <td class="px-3 py-2 text-xs text-gray-700 border">
                                        <div class="font-semibold">
                                            {{ $order->paymentStatusLabel() }}
                                        </div>
                                        <div class="text-gray-500">
                                            {{ $order->paymentMethodLabel() }}
                                        </div>
                                    </td>

                                    <td class="px-3 py-2 text-xs text-gray-700 border text-right">
                                        Rp {{ number_format((float) ($order->amount_paid ?? 0), 0, ',', '.') }}
                                    </td>

                                    <td class="px-3 py-2 text-xs text-gray-700 border text-right">
                                        Rp {{ number_format(max((float) ($order->total_cost ?? 0) - (float) ($order->amount_paid ?? 0), 0), 0, ',', '.') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="12" class="px-3 py-6 text-center text-sm text-gray-500 border">
                                        Data laporan tidak ditemukan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                        @if ($serviceOrders->count() > 0)
                            <tfoot class="bg-gray-100">
                                <tr>
                                    <td colspan="8" class="px-3 py-2 text-right text-xs font-bold text-gray-700 border">
                                        Total Tagihan Selesai
                                    </td>
                                    <td class="px-3 py-2 text-right text-xs font-bold text-gray-900 border">
                                        Rp {{ number_format((float) ($summary['total_billed_completed'] ?? 0), 0, ',', '.') }}
                                    </td>
                                    <td colspan="3" class="px-3 py-2 border"></td>
                                </tr>
                                <tr>
                                    <td colspan="10" class="px-3 py-2 text-right text-xs font-bold text-gray-700 border">
                                        Total Pendapatan Diterima
                                    </td>
                                    <td class="px-3 py-2 text-right text-xs font-bold text-gray-900 border">
                                        Rp {{ number_format((float) $summary['total_revenue'], 0, ',', '.') }}
                                    </td>
                                    <td class="px-3 py-2 border"></td>
                                </tr>
                                <tr>
                                    <td colspan="11" class="px-3 py-2 text-right text-xs font-bold text-gray-700 border">
                                        Sisa Belum Bayar Selesai
                                    </td>
                                    <td class="px-3 py-2 text-right text-xs font-bold text-gray-900 border">
                                        Rp {{ number_format((float) ($summary['unpaid_completed_amount'] ?? 0), 0, ',', '.') }}
                                    </td>
                                </tr>
                            </tfoot>
                        @endif
                    </table>
                    <div class="no-print mt-4">{{ $serviceOrders->links() }}</div>
                </div>

                {{-- Tanda Tangan --}}
                <div class="pt-8 grid grid-cols-2 gap-8 text-sm text-gray-700">
                    <div></div>

                    <div class="text-center">
                        <p>Sukabumi, {{ now()->format('d/m/Y') }}</p>
                        <p class="mt-1">Kepala Toko</p>

                        <div class="h-20"></div>

                        <p class="font-semibold underline">
                            Bapak Rahmat
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>