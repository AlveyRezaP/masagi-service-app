<?php

namespace App\Http\Controllers;

use App\Models\ServiceLog;
use App\Models\ServiceOrder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class TrackingController extends Controller
{
    public function index(): View
    {
        return view('tracking.index');
    }

    public function search(Request $request): View|RedirectResponse
    {
        $data = $request->validate([
            'receipt_code' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'max:30'],
        ], [
            'receipt_code.required' => 'Kode resi wajib diisi.',
            'phone.required' => 'Nomor HP wajib diisi.',
        ]);

        $receiptCode = trim($data['receipt_code']);
        $phone = trim($data['phone']);

        $serviceOrder = ServiceOrder::query()
            ->where('receipt_code', $receiptCode)
            ->first();

        if (! $serviceOrder || ! $this->trackingAccessIsValid($serviceOrder, $receiptCode, $phone)) {
            return back()
                ->withInput()
                ->withErrors([
                    'receipt_code' => 'Kode resi atau nomor HP tidak ditemukan.',
                ]);
        }

        return $this->renderTrackingResult($serviceOrder, $phone);
    }

    public function approve(Request $request, ServiceOrder $serviceOrder): View|RedirectResponse
    {
        return $this->handleCustomerDecision($request, $serviceOrder, 'approve');
    }

    public function reject(Request $request, ServiceOrder $serviceOrder): View|RedirectResponse
    {
        return $this->handleCustomerDecision($request, $serviceOrder, 'reject');
    }

    private function handleCustomerDecision(Request $request, ServiceOrder $serviceOrder, string $decision): View|RedirectResponse
    {
        $data = $request->validate([
            'receipt_code' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'max:30'],
        ], [
            'receipt_code.required' => 'Kode resi wajib diisi.',
            'phone.required' => 'Nomor HP wajib diisi.',
        ]);

        $receiptCode = trim($data['receipt_code']);
        $phone = trim($data['phone']);

        if (! $this->trackingAccessIsValid($serviceOrder, $receiptCode, $phone)) {
            return redirect()
                ->route('tracking.index')
                ->withErrors([
                    'receipt_code' => 'Kode resi atau nomor HP tidak ditemukan.',
                ]);
        }

        if ($serviceOrder->status !== ServiceOrder::STATUS_MENUNGGU_PERSETUJUAN) {
            return $this->renderTrackingResult(
                $serviceOrder,
                $phone,
                'Status layanan sudah berubah, sehingga persetujuan tidak dapat diproses ulang.'
            );
        }

        DB::transaction(function () use ($serviceOrder, $decision) {
            $oldStatus = $serviceOrder->status;

            if ($decision === 'approve') {
                $serviceOrder->update([
                    'status' => ServiceOrder::STATUS_DISETUJUI,
                    'approval_status' => 'disetujui',
                    'approved_at' => $serviceOrder->approved_at ?? now(),
                    'customer_confirmation_notes' => $this->mergeNote(
                        $serviceOrder->customer_confirmation_notes,
                        'Customer menyetujui estimasi biaya perbaikan melalui halaman tracking.'
                    ),
                ]);

                ServiceLog::create([
                    'service_order_id' => $serviceOrder->id,
                    'user_id' => null,
                    'actor_type' => 'customer',
                    'old_status' => $oldStatus,
                    'new_status' => ServiceOrder::STATUS_DISETUJUI,
                    'title' => 'Persetujuan customer diterima',
                    'description' => 'Customer menyetujui estimasi biaya perbaikan sebesar Rp ' . number_format((float) ($serviceOrder->total_cost ?? $serviceOrder->estimated_cost ?? 0), 0, ',', '.') . '.',
                    'is_customer_visible' => true,
                ]);
            }

            if ($decision === 'reject') {
                $serviceOrder->update([
                    'status' => ServiceOrder::STATUS_BATAL,
                    'approval_status' => 'ditolak',
                    'customer_confirmation_notes' => $this->mergeNote(
                        $serviceOrder->customer_confirmation_notes,
                        'Customer tidak menyetujui estimasi biaya perbaikan melalui halaman tracking.'
                    ),
                ]);

                ServiceLog::create([
                    'service_order_id' => $serviceOrder->id,
                    'user_id' => null,
                    'actor_type' => 'customer',
                    'old_status' => $oldStatus,
                    'new_status' => ServiceOrder::STATUS_BATAL,
                    'title' => 'Perbaikan tidak dilanjutkan',
                    'description' => 'Customer tidak menyetujui estimasi biaya perbaikan, sehingga layanan tidak dilanjutkan.',
                    'is_customer_visible' => true,
                ]);
            }
        });

        $serviceOrder->refresh();

        $message = $decision === 'approve'
            ? 'Persetujuan berhasil dikirim. Layanan akan dilanjutkan ke tahap perbaikan.'
            : 'Konfirmasi berhasil dikirim. Layanan tidak dilanjutkan.';

        return $this->renderTrackingResult($serviceOrder, $phone, $message);
    }

    private function renderTrackingResult(ServiceOrder $serviceOrder, string $trackingPhone, ?string $successMessage = null): View
    {
        $serviceOrder->load([
            'customer',
            'device',
            'technician',
            'logs' => function ($query) {
                $query->where('is_customer_visible', true)
                    ->oldest();
            },
        ]);

        return view('tracking.result', [
            'serviceOrder' => $serviceOrder,
            'statusOptions' => $this->statusOptions(),
            'trackingPhone' => $trackingPhone,
            'successMessage' => $successMessage,
        ]);
    }

    private function trackingAccessIsValid(ServiceOrder $serviceOrder, string $receiptCode, string $phone): bool
    {
        $serviceOrder->loadMissing('customer');

        return trim($serviceOrder->receipt_code) === trim($receiptCode)
            && $serviceOrder->customer
            && $this->phoneMatches($serviceOrder->customer->phone, $phone);
    }

    private function phoneMatches(?string $storedPhone, string $inputPhone): bool
    {
        $stored = $this->normalizePhone($storedPhone);
        $input = $this->normalizePhone($inputPhone);

        return $stored !== '' && $input !== '' && $stored === $input;
    }

    private function normalizePhone(?string $phone): string
    {
        $digits = preg_replace('/\D+/', '', (string) $phone);

        if (str_starts_with($digits, '62')) {
            $digits = '0' . substr($digits, 2);
        }

        return $digits;
    }

    private function mergeNote(?string $oldNote, string $newNote): string
    {
        $oldNote = trim((string) $oldNote);

        if ($oldNote === '') {
            return $newNote;
        }

        return $oldNote . "\n" . $newNote;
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
}