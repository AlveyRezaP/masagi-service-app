<x-app-layout>
    <x-slot name="header">
        <div class="no-print">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Cetak Resi / Tanda Terima
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                Tanda terima layanan perbaikan perangkat digital Masagi Computer.
            </p>
        </div>
    </x-slot>

    <style>
        @media print {
            body {
                background: white !important;
            }

            nav,
            header,
            .no-print {
                display: none !important;
            }

            .print-wrapper {
                padding: 0 !important;
                margin: 0 !important;
            }

            .receipt-card {
                box-shadow: none !important;
                border: 1px solid #111827 !important;
                margin: 0 !important;
                width: 100% !important;
                max-width: 100% !important;
            }

            @page {
                size: A4;
                margin: 12mm;
            }
        }

        .receipt-table {
            width: 100%;
            border-collapse: collapse;
        }

        .receipt-table td,
        .receipt-table th {
            border: 1px solid #111827;
            padding: 6px 8px;
            vertical-align: top;
            font-size: 12px;
        }

        .receipt-table th {
            background: #f3f4f6;
            text-align: left;
            font-weight: 700;
        }
    </style>

    <div class="py-8 print-wrapper">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            <div class="no-print mb-4 flex flex-wrap justify-end gap-2">
                <a href="{{ route('service-orders.show', $serviceOrder) }}"
                   class="px-4 py-2 bg-gray-100 text-gray-700 rounded-md text-sm font-semibold hover:bg-gray-200">
                    Kembali ke Detail
                </a>

                <button onclick="window.print()"
                        class="px-4 py-2 bg-gray-900 text-white rounded-md text-sm font-semibold hover:bg-gray-700">
                    Cetak / Print
                </button>
            </div>

            <div class="receipt-card bg-white shadow-sm sm:rounded-lg border border-gray-200 overflow-hidden">
                <div class="p-6">

                    <div class="border-b-2 border-gray-900 pb-4 mb-4">
                        <div class="flex justify-between gap-4">
                            <div>
                                <h1 class="text-2xl font-bold text-gray-900">
                                    MASAGI COMPUTER
                                </h1>
                                <p class="text-sm text-gray-700">
                                    Office & Store: Jl. Perpustakaan No. 06 Kota Sukabumi
                                </p>
                                <p class="text-sm text-gray-700">
                                    Telp. 0266-231299 / 085862818211
                                </p>
                                <p class="text-sm text-gray-700">
                                    Email: suwanda.rachmat@gmail.com
                                </p>
                            </div>

                            <div class="text-right">
                                <h2 class="text-xl font-bold text-gray-900">
                                    TANDA TERIMA
                                </h2>
                                <p class="text-sm text-gray-600">
                                    Layanan Perbaikan Perangkat Digital
                                </p>
                                <p class="mt-2 text-sm text-gray-700">
                                    No. Resi:
                                </p>
                                <p class="text-lg font-bold text-gray-900">
                                    {{ $serviceOrder->receipt_code }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <table class="receipt-table mb-4">
                        <tr>
                            <th colspan="4">Data Penerimaan Layanan</th>
                        </tr>
                        <tr>
                            <td style="width: 20%;">Tanggal Terima</td>
                            <td style="width: 30%;">
                                {{ $serviceOrder->received_at ? $serviceOrder->received_at->format('d/m/Y H:i') : '-' }}
                            </td>
                            <td style="width: 20%;">Service Advisor</td>
                            <td style="width: 30%;">
                                {{ $serviceOrder->serviceAdvisor?->name ?? '-' }}
                            </td>
                        </tr>
                        <tr>
                            <td>Jenis Layanan</td>
                            <td>
                                {{ ucfirst($serviceOrder->service_type) }}
                            </td>
                            <td>Lokasi Layanan</td>
                            <td>
                                {{ $serviceOrder->service_location === 'onsite' ? 'Kunjungan / On-site' : 'Layanan di Toko' }}
                            </td>
                        </tr>
                    </table>

                    <table class="receipt-table mb-4">
                        <tr>
                            <th colspan="4">Data Pelanggan</th>
                        </tr>
                        <tr>
                            <td style="width: 20%;">Nama</td>
                            <td style="width: 30%;">
                                {{ $serviceOrder->customer?->name ?? '-' }}
                            </td>
                            <td style="width: 20%;">No. Telepon</td>
                            <td style="width: 30%;">
                                {{ $serviceOrder->customer?->phone ?? '-' }}
                            </td>
                        </tr>
                        <tr>
                            <td>Email</td>
                            <td>
                                {{ $serviceOrder->customer?->email ?? '-' }}
                            </td>
                            <td>Jenis Pelanggan</td>
                            <td>
                                {{ $serviceOrder->customer?->customer_type === 'instansi' ? 'Instansi' : 'Pelanggan Biasa' }}
                            </td>
                        </tr>
                        <tr>
                            <td>Alamat</td>
                            <td colspan="3">
                                {{ $serviceOrder->customer?->address ?? '-' }}
                            </td>
                        </tr>

                        @if ($serviceOrder->customer?->customer_type === 'instansi')
                            <tr>
                                <td>Nama Instansi</td>
                                <td>
                                    {{ $serviceOrder->customer?->institution_name ?? '-' }}
                                </td>
                                <td>Kontak Instansi</td>
                                <td>
                                    {{ $serviceOrder->customer?->institution_contact_person ?? '-' }}
                                </td>
                            </tr>
                        @endif
                    </table>

                    <table class="receipt-table mb-4">
                        <tr>
                            <th colspan="4">Data Perangkat</th>
                        </tr>
                        <tr>
                            <td style="width: 20%;">Jenis Perangkat</td>
                            <td style="width: 30%;">
                                {{ ucfirst($serviceOrder->device?->device_type ?? '-') }}
                            </td>
                            <td style="width: 20%;">Brand / Model</td>
                            <td style="width: 30%;">
                                {{ $serviceOrder->device?->brand ?? '-' }}
                                {{ $serviceOrder->device?->model ? ' / ' . $serviceOrder->device?->model : '' }}
                            </td>
                        </tr>
                        <tr>
                            <td>Serial Number</td>
                            <td>
                                {{ $serviceOrder->device?->serial_number ?? '-' }}
                            </td>
                            <td>Teknisi</td>
                            <td>
                                {{ $serviceOrder->technician?->name ?? 'Belum ditugaskan' }}
                            </td>
                        </tr>
                        <tr>
                            <td>Kelengkapan</td>
                            <td colspan="3">
                                {{ $serviceOrder->accessories_snapshot ?: '-' }}
                            </td>
                        </tr>
                        <tr>
                            <td>Kondisi Awal</td>
                            <td colspan="3">
                                {{ $serviceOrder->initial_condition_snapshot ?: '-' }}
                            </td>
                        </tr>
                    </table>

                    <table class="receipt-table mb-4">
                        <tr>
                            <th>Keluhan Pelanggan</th>
                        </tr>
                        <tr>
                            <td style="height: 70px;">
                                {{ $serviceOrder->complaint }}
                            </td>
                        </tr>
                    </table>

                    <table class="receipt-table mb-4">
                        <tr>
                            <th colspan="4">Estimasi Biaya</th>
                        </tr>
                        <tr>
                            <td style="width: 25%;">Estimasi Biaya</td>
                            <td style="width: 25%;">
                                Rp {{ number_format($serviceOrder->estimated_cost ?? 0, 0, ',', '.') }}
                            </td>
                            <td style="width: 25%;">Biaya Jasa</td>
                            <td style="width: 25%;">
                                Rp {{ number_format($serviceOrder->service_fee ?? 0, 0, ',', '.') }}
                            </td>
                        </tr>
                        <tr>
                            <td>Biaya Suku Cadang</td>
                            <td>
                                Rp {{ number_format($serviceOrder->sparepart_cost ?? 0, 0, ',', '.') }}
                            </td>
                            <td>Total Sementara</td>
                            <td>
                                <strong>
                                    Rp {{ number_format($serviceOrder->total_cost ?? 0, 0, ',', '.') }}
                                </strong>
                            </td>
                        </tr>
                    </table>

                    <div class="text-xs text-gray-700 border border-gray-900 p-3 mb-6">
                        <p class="font-bold mb-1">Catatan:</p>
                        <ol class="list-decimal list-inside space-y-1">
                            <li>Tanda terima ini digunakan sebagai bukti penyerahan perangkat kepada Masagi Computer.</li>
                            <li>Customer dapat menggunakan kode resi untuk melakukan pengecekan status perbaikan.</li>
                            <li>Biaya akhir dapat berubah sesuai hasil pemeriksaan dan persetujuan pelanggan.</li>
                            <li>Pengambilan perangkat wajib membawa tanda terima atau menunjukkan kode resi.</li>
                        </ol>
                    </div>

                    <div class="grid grid-cols-3 gap-6 text-center text-sm text-gray-900 mt-8">
                        <div>
                            <p>Customer</p>
                            <div class="h-20"></div>
                            <p class="border-t border-gray-900 pt-1">
                                {{ $serviceOrder->customer?->name ?? '........................' }}
                            </p>
                        </div>

                        <div>
                            <p>Service Advisor</p>
                            <div class="h-20"></div>
                            <p class="border-t border-gray-900 pt-1">
                                {{ $serviceOrder->serviceAdvisor?->name ?? '........................' }}
                            </p>
                        </div>

                        <div>
                            <p>Manager / Kepala Toko</p>
                            <div class="h-20"></div>
                            <p class="border-t border-gray-900 pt-1">
                                ........................
                            </p>
                        </div>
                    </div>

                    <div class="mt-6 text-center text-xs text-gray-500">
                        Dicetak pada {{ now()->format('d/m/Y H:i') }}
                    </div>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>