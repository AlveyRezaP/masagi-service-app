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

        $fileName = 'laporan-layanan-masagi-' . now()->format('Y-m-d-His') . '.csv';

        $csv = $this->buildCsv($serviceOrders, $request);

        return response($csv, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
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

    private function buildCsv($serviceOrders, Request $request): string
    {
        $out = fopen('php://temp', 'r+');
        fwrite($out, "\xEF\xBB\xBFsep=;\n");
        fputcsv($out, ['Laporan Layanan Masagi Computer'], ';');
        fputcsv($out, ['Periode', $this->reportPeriodText($request)], ';');
        fputcsv($out, ['Dibuat', now()->format('d/m/Y H:i') . ' WIB'], ';');
        fputcsv($out, [], ';');
        fputcsv($out, ['No','Tanggal Masuk','Kode Resi','Pelanggan','No HP','Perangkat','Jenis Layanan','Lokasi','Teknisi','Status','Biaya Jasa','Suku Cadang','Total Biaya','Status Pembayaran','Metode','Jumlah Dibayar','Waktu Bayar','Sisa'], ';');
        foreach ($serviceOrders as $i => $o) {
            fputcsv($out, [$i+1, $this->formatDateTimeForExcel($o->received_at ?? $o->created_at), $o->receipt_code, $o->customer?->name ?? '-', $o->customer?->phone ?? '-', $o->device?->displayName() ?? '-', $this->serviceTypes()[$o->service_type] ?? $o->service_type, $this->serviceLocations()[$o->service_location] ?? $o->service_location, $o->technician?->name ?? '-', $this->statusOptions()[$o->status] ?? $o->status, (float)$o->service_fee, (float)$o->sparepart_cost, (float)$o->total_cost, $o->paymentStatusLabel(), $o->paymentMethodLabel(), (float)$o->amount_paid, $this->formatDateTimeForExcel($o->paid_at), max((float)$o->total_cost-(float)$o->amount_paid,0)], ';');
        }
        fputcsv($out, [], ';');
        fputcsv($out, ['Total Tagihan Selesai', (float)$serviceOrders->where('status', ServiceOrder::STATUS_SELESAI)->sum('total_cost')], ';');
        fputcsv($out, ['Pendapatan Diterima', (float)$serviceOrders->where('payment_status', ServiceOrder::PAYMENT_LUNAS)->whereNotIn('status',[ServiceOrder::STATUS_BATAL,ServiceOrder::STATUS_TIDAK_DAPAT_DIPERBAIKI])->sum('amount_paid')], ';');
        fputcsv($out, ['Sisa Belum Bayar Selesai', (float)$serviceOrders->where('status', ServiceOrder::STATUS_SELESAI)->where('payment_status', ServiceOrder::PAYMENT_BELUM_BAYAR)->sum('total_cost')], ';');
        rewind($out);
        return stream_get_contents($out);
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
