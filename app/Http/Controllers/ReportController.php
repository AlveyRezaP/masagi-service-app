<?php

namespace App\Http\Controllers;

use App\Models\ServiceOrder;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Http\Response;
use Illuminate\View\View;

class ReportController extends Controller
{
    /**
     * Menampilkan laporan layanan perbaikan.
     */
    public function serviceOrders(Request $request): View
    {
        $this->validateFilters($request);
        $query = $this->filteredServiceOrderQuery($request);

        $serviceOrders = (clone $query)
            ->latest('received_at')
            ->latest('created_at')
            ->paginate(10)->withQueryString();

        $summaryQuery = clone $query;

        $summary = [
            'total_orders' => (clone $summaryQuery)->count(),
            'completed_orders' => (clone $summaryQuery)
                ->where('status', ServiceOrder::STATUS_SELESAI)
                ->count(),
            'ongoing_orders' => (clone $summaryQuery)
                ->whereNotIn('status', [
                    ServiceOrder::STATUS_SELESAI,
                    ServiceOrder::STATUS_BATAL,
                    ServiceOrder::STATUS_TIDAK_DAPAT_DIPERBAIKI,
                ])
                ->count(),
            'total_billed_completed' => (clone $summaryQuery)
                ->where('status', ServiceOrder::STATUS_SELESAI)
                ->sum('total_cost'),
            'total_revenue' => (clone $summaryQuery)
                ->where('payment_status', ServiceOrder::PAYMENT_LUNAS)
                ->whereNotIn('status', [
                    ServiceOrder::STATUS_BATAL,
                    ServiceOrder::STATUS_TIDAK_DAPAT_DIPERBAIKI,
                ])
                ->sum('amount_paid'),
            'unpaid_completed_amount' => (clone $summaryQuery)
                ->where('status', ServiceOrder::STATUS_SELESAI)
                ->where('payment_status', ServiceOrder::PAYMENT_BELUM_BAYAR)
                ->sum('total_cost'),
        ];

        $technicians = User::query()
            ->where('is_active', true)
            ->whereHas('role', function ($query) {
                $query->where('name', 'teknisi');
            })
            ->orderBy('name')
            ->get();

        return view('reports.service_orders', [
            'serviceOrders' => $serviceOrders,
            'summary' => $summary,
            'statusOptions' => $this->statusOptions(),
            'serviceTypes' => $this->serviceTypes(),
            'serviceLocations' => $this->serviceLocations(),
            'technicians' => $technicians,
            'filters' => $request->only([
                'date_from',
                'date_to',
                'status',
                'service_type',
                'service_location',
                'technician_id',
            'payment_status',
            ]),
        ]);
    }

    /**
     * Export laporan layanan dalam format Excel (.xls).
     *
     * Nama method tetap exportServiceOrdersCsv agar route lama tidak perlu diubah.
     * File yang dihasilkan sekarang .xls supaya lebih rapi di Microsoft Excel.
     */
    public function exportServiceOrdersCsv(Request $request): Response
    {
        $this->validateFilters($request);
        $serviceOrders = $this->filteredServiceOrderQuery($request)
            ->latest('received_at')
            ->latest('created_at')
            ->get();

        $fileName = 'laporan-layanan-masagi-' . now()->format('Y-m-d-His') . '.xls';

        $html = $this->buildExcelHtml($serviceOrders, $request);

        return response($html, 200, [
            'Content-Type' => 'application/vnd.ms-excel; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
            'Cache-Control' => 'max-age=0, no-cache, no-store, must-revalidate',
            'Pragma' => 'no-cache',
            'Expires' => '0',
        ]);
    }

    /**
     * Query laporan layanan berdasarkan filter.
     */
    private function validateFilters(Request $request): void
    {
        $request->validate([
            'date_from' => ['nullable', 'date_format:Y-m-d'],
            'date_to' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:date_from'],
            'status' => ['nullable', Rule::in(array_keys($this->statusOptions()))],
            'service_type' => ['nullable', Rule::in(array_keys($this->serviceTypes()))],
            'service_location' => ['nullable', Rule::in(array_keys($this->serviceLocations()))],
            'technician_id' => ['nullable', 'integer', 'exists:users,id'],
            'payment_status' => ['nullable', Rule::in(['belum_bayar', 'lunas'])],
        ], [
            'date_to.after_or_equal' => 'Tanggal sampai tidak boleh sebelum tanggal dari.',
        ]);
    }
    private function filteredServiceOrderQuery(Request $request)
    {
        return ServiceOrder::query()
            ->with(['customer', 'device', 'technician', 'serviceAdvisor'])
            ->when($request->filled('date_from'), function ($query) use ($request) {
                $query->whereDate('received_at', '>=', $request->date_from);
            })
            ->when($request->filled('date_to'), function ($query) use ($request) {
                $query->whereDate('received_at', '<=', $request->date_to);
            })
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('status', $request->status);
            })
            ->when($request->filled('service_type'), function ($query) use ($request) {
                $query->where('service_type', $request->service_type);
            })
            ->when($request->filled('service_location'), function ($query) use ($request) {
                $query->where('service_location', $request->service_location);
            })
            ->when($request->filled('technician_id'), function ($query) use ($request) {
                $query->where('technician_id', $request->technician_id);
            })
            ->when($request->filled('payment_status'), function ($query) use ($request) {
                $query->where('payment_status', $request->payment_status);
            });
    }

    private function buildExcelHtml($serviceOrders, Request $request): string
    {
        $periodText = $this->reportPeriodText($request);
        $generatedAt = now()->format('d/m/Y H:i') . ' WIB';

        $rows = '';

        foreach ($serviceOrders as $index => $order) {
            $rows .= '<tr>';
            $rows .= $this->td($index + 1, 'center');
            $rows .= $this->td($this->formatDateTimeForExcel($order->received_at ?? $order->created_at), 'text');
            $rows .= $this->td($order->receipt_code, 'text');
            $rows .= $this->td($order->customer?->name ?? '-', 'text');
            $rows .= $this->td($this->formatPhoneForExcel($order->customer?->phone), 'text');
            $rows .= $this->td($order->device?->displayName() ?? '-', 'text');
            $rows .= $this->td($this->serviceTypes()[$order->service_type] ?? $order->service_type, 'text');
            $rows .= $this->td($this->serviceLocations()[$order->service_location] ?? $order->service_location, 'text');
            $rows .= $this->td($order->technician?->name ?? '-', 'text');
            $rows .= $this->td($this->statusOptions()[$order->status] ?? $order->status, 'text');
            $rows .= $this->td($this->formatRupiahForExcel($order->service_fee), 'money');
            $rows .= $this->td($this->formatRupiahForExcel($order->sparepart_cost), 'money');
            $rows .= $this->td($this->formatRupiahForExcel($order->total_cost), 'money');
            $rows .= $this->td($order->paymentStatusLabel(), 'text');
            $rows .= $this->td($order->paymentMethodLabel(), 'text');
            $rows .= $this->td($this->formatRupiahForExcel($order->amount_paid), 'money');
            $rows .= $this->td($this->formatDateTimeForExcel($order->paid_at), 'text');
            $rows .= $this->td($this->formatRupiahForExcel(max((float) $order->total_cost - (float) $order->amount_paid, 0)), 'money');
            $rows .= '</tr>';
        }

        if ($serviceOrders->isEmpty()) {
            $rows .= '<tr>';
            $rows .= '<td colspan="18" class="empty">Tidak ada data laporan.</td>';
            $rows .= '</tr>';
        }

        $totalBilledCompleted = $serviceOrders
            ->where('status', ServiceOrder::STATUS_SELESAI)
            ->sum('total_cost');

        $totalRevenue = $serviceOrders
            ->where('payment_status', ServiceOrder::PAYMENT_LUNAS)
            ->whereNotIn('status', [
                ServiceOrder::STATUS_BATAL,
                ServiceOrder::STATUS_TIDAK_DAPAT_DIPERBAIKI,
            ])
            ->sum('amount_paid');

        $unpaidCompletedAmount = $serviceOrders
            ->where('status', ServiceOrder::STATUS_SELESAI)
            ->where('payment_status', ServiceOrder::PAYMENT_BELUM_BAYAR)
            ->sum('total_cost');

        $summaryRows = '';
        $summaryRows .= '<tr><td colspan="15" class="summary-label">Total Tagihan Selesai</td>';
        $summaryRows .= $this->td($this->formatRupiahForExcel($totalBilledCompleted), 'summary-money');
        $summaryRows .= '<td colspan="2"></td></tr>';
        $summaryRows .= '<tr><td colspan="15" class="summary-label">Total Pendapatan Diterima</td>';
        $summaryRows .= $this->td($this->formatRupiahForExcel($totalRevenue), 'summary-money');
        $summaryRows .= '<td colspan="2"></td></tr>';
        $summaryRows .= '<tr><td colspan="15" class="summary-label">Sisa Belum Bayar Selesai</td>';
        $summaryRows .= $this->td($this->formatRupiahForExcel($unpaidCompletedAmount), 'summary-money');
        $summaryRows .= '<td colspan="2"></td></tr>';

        return '
            <!DOCTYPE html>
            <html>
            <head>
                <meta charset="UTF-8">
                <style>
                    body {
                        font-family: Calibri, Arial, sans-serif;
                        font-size: 11pt;
                    }

                    table {
                        border-collapse: collapse;
                        width: 100%;
                    }

                    .title {
                        font-size: 16pt;
                        font-weight: bold;
                        text-align: center;
                        background-color: #ffffff;
                        border: none;
                    }

                    .subtitle {
                        font-size: 10pt;
                        text-align: center;
                        color: #555555;
                        background-color: #ffffff;
                        border: none;
                    }

                    th {
                        background-color: #1f4e78;
                        color: #ffffff;
                        font-weight: bold;
                        text-align: center;
                        border: 1px solid #9ca3af;
                        padding: 8px;
                        white-space: nowrap;
                    }

                    td {
                        border: 1px solid #d1d5db;
                        padding: 7px;
                        vertical-align: middle;
                    }

                    .center {
                        text-align: center;
                        mso-number-format:"\\@";
                    }

                    .text {
                        text-align: left;
                        mso-number-format:"\\@";
                    }

                    .money {
                        text-align: left;
                        mso-number-format:"\\@";
                        white-space: nowrap;
                    }

                    .summary-label {
                        text-align: right;
                        font-weight: bold;
                        background-color: #e5e7eb;
                    }

                    .summary-money {
                        text-align: left;
                        font-weight: bold;
                        background-color: #e5e7eb;
                        mso-number-format:"\\@";
                        white-space: nowrap;
                    }

                    .empty {
                        text-align: center;
                        color: #666666;
                        padding: 14px;
                    }
                </style>
            </head>
            <body>
                <table>
                    <tr>
                        <td colspan="18" class="title">LAPORAN LAYANAN PERBAIKAN MASAGI COMPUTER</td>
                    </tr>
                    <tr>
                        <td colspan="18" class="subtitle">' . $this->e($periodText) . '</td>
                    </tr>
                    <tr>
                        <td colspan="18" class="subtitle">Dibuat pada: ' . $this->e($generatedAt) . '</td>
                    </tr>
                    <tr>
                        <td colspan="18" style="border:none;height:10px;"></td>
                    </tr>
                    <tr>
                        <th style="width:50px;">No</th>
                        <th style="width:160px;">Tanggal Terima</th>
                        <th style="width:200px;">Kode Resi</th>
                        <th style="width:220px;">Nama Customer</th>
                        <th style="width:160px;">No HP</th>
                        <th style="width:240px;">Perangkat</th>
                        <th style="width:150px;">Jenis Layanan</th>
                        <th style="width:180px;">Lokasi Layanan</th>
                        <th style="width:170px;">Teknisi</th>
                        <th style="width:160px;">Status</th>
                        <th style="width:150px;">Biaya Jasa</th>
                        <th style="width:150px;">Biaya Sparepart</th>
                        <th style="width:150px;">Total Biaya</th>
                        <th style="width:170px;">Status Pembayaran</th>
                        <th style="width:170px;">Metode Pembayaran</th>
                        <th style="width:160px;">Jumlah Dibayar</th>
                        <th style="width:160px;">Waktu Bayar</th>
                        <th style="width:160px;">Sisa Belum Bayar</th>
                    </tr>
                    ' . $rows . $summaryRows . '
                </table>
            </body>
            </html>
        ';
    }

    private function td($value, string $class = 'text'): string
    {
        return '<td class="' . $class . '">' . $this->e((string) $value) . '</td>';
    }

    private function e(?string $value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }

    private function reportPeriodText(Request $request): string
    {
        $dateFrom = $request->date_from ? $this->formatDateForReport($request->date_from) : null;
        $dateTo = $request->date_to ? $this->formatDateForReport($request->date_to) : null;

        if ($dateFrom && $dateTo) {
            return 'Periode: ' . $dateFrom . ' sampai ' . $dateTo;
        }

        if ($dateFrom) {
            return 'Periode: mulai ' . $dateFrom;
        }

        if ($dateTo) {
            return 'Periode: sampai ' . $dateTo;
        }

        return 'Periode: Semua Data';
    }

    private function formatDateForReport(?string $date): string
    {
        if (! $date) {
            return '-';
        }

        return date('d/m/Y', strtotime($date));
    }

    private function formatDateTimeForExcel($value): string
    {
        if (! $value) {
            return '-';
        }

        return $value->format('d/m/Y H:i');
    }

    private function formatPhoneForExcel(?string $value): string
    {
        $value = trim((string) $value);

        if ($value === '') {
            return '-';
        }

        return $value;
    }

    private function formatRupiahForExcel($value): string
        {
        return 'Rp ' . number_format((float) $value, 0, ',', '.');
    }

    private function statusOptions(): array
    {
        return [
            ServiceOrder::STATUS_PEMERIKSAAN => 'Pemeriksaan',
            ServiceOrder::STATUS_MENUNGGU_PERSETUJUAN => 'Menunggu Persetujuan',
            ServiceOrder::STATUS_DISETUJUI => 'Disetujui',
            ServiceOrder::STATUS_PERBAIKAN_SERVIS => 'Perbaikan / Servis',
            ServiceOrder::STATUS_SIAP_DIAMBIL => 'Siap Diambil',
            ServiceOrder::STATUS_SELESAI => 'Selesai',
            ServiceOrder::STATUS_BATAL => 'Batal',
            ServiceOrder::STATUS_TIDAK_DAPAT_DIPERBAIKI => 'Tidak Dapat Diperbaiki',
        ];
    }

    private function serviceTypes(): array
    {
        return [
            'pemeriksaan' => 'Pemeriksaan',
            'service' => 'Service',
            'perbaikan' => 'Perbaikan',
            'instalasi' => 'Instalasi',
        ];
    }

    private function serviceLocations(): array
    {
        return [
            'toko' => 'Layanan di Toko',
            'onsite' => 'Kunjungan / On-site',
        ];
    }
}