<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateServiceOrderStatusRequest;
use App\Models\ServiceLog;
use App\Models\ServiceOrder;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TechnicianServiceOrderController extends Controller
{
    public function index(): View
    {
        $serviceOrders = ServiceOrder::with(['customer', 'device'])
            ->where('technician_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('technician.service_orders.index', [
            'serviceOrders' => $serviceOrders,
            'statusOptions' => $this->statusOptions(),
        ]);
    }

    public function show(ServiceOrder $serviceOrder): View
    {
        $this->ensureAssignedTechnician($serviceOrder);

        $serviceOrder->load([
            'customer',
            'device',
            'serviceAdvisor',
            'technician',
            'logs.user',
        ]);

        return view('technician.service_orders.show', [
            'serviceOrder' => $serviceOrder,
            'statusOptions' => array_filter(
                $this->statusOptions(),
                fn ($label, $value) => $serviceOrder->canTransitionTo($value),
                ARRAY_FILTER_USE_BOTH
            ),
            'approvalStatusOptions' => $this->approvalStatusOptions(),
        ]);
    }

    public function updateStatus(UpdateServiceOrderStatusRequest $request, ServiceOrder $serviceOrder): RedirectResponse
    {
        $this->ensureAssignedTechnician($serviceOrder);

        $data = $request->validated();

        if (! $serviceOrder->canTransitionTo($data['status'])) {
            return back()->withErrors([
                'status' => 'Perpindahan status tidak diperbolehkan dari status saat ini.',
            ])->withInput();
        }

        $oldStatus = $serviceOrder->status;
        $newStatus = $data['status'];

        $serviceFee = $data['service_fee'] ?? $serviceOrder->service_fee ?? 0;
        $sparepartCost = $data['sparepart_cost'] ?? $serviceOrder->sparepart_cost ?? 0;

        $updateData = [
            'status' => $newStatus,
            'approval_status' => $data['approval_status'] ?? $serviceOrder->approval_status,
            'estimated_cost' => $data['estimated_cost'] ?? $serviceOrder->estimated_cost,
            'service_fee' => $serviceFee,
            'sparepart_cost' => $sparepartCost,
            'total_cost' => (float) $serviceFee + (float) $sparepartCost,
            'diagnosis_notes' => $data['diagnosis_notes'] ?? $serviceOrder->diagnosis_notes,
            'work_notes' => $data['work_notes'] ?? $serviceOrder->work_notes,
            'customer_confirmation_notes' => $data['customer_confirmation_notes'] ?? $serviceOrder->customer_confirmation_notes,
            'internal_notes' => $data['internal_notes'] ?? $serviceOrder->internal_notes,
        ];

        if ($newStatus === ServiceOrder::STATUS_DISETUJUI && ! $serviceOrder->approved_at) {
            $updateData['approved_at'] = now();
        }

        if ($newStatus === ServiceOrder::STATUS_SIAP_DIAMBIL && ! $serviceOrder->completed_at) {
            $updateData['completed_at'] = now();
        }

        if ($newStatus === ServiceOrder::STATUS_SELESAI) {
            if (! $serviceOrder->completed_at) {
                $updateData['completed_at'] = now();
            }

            if (! $serviceOrder->picked_up_at) {
                $updateData['picked_up_at'] = now();
            }
        }

        $serviceOrder->update($updateData);

        ServiceLog::create([
            'service_order_id' => $serviceOrder->id,
            'user_id' => auth()->id(),
            'actor_type' => auth()->user()->role?->name ?? 'teknisi',
            'old_status' => $oldStatus,
            'new_status' => $newStatus,
            'title' => $data['log_title'],
            'description' => $data['log_description'] ?? null,
            'is_customer_visible' => $request->boolean('is_customer_visible'),
        ]);

        return redirect()
            ->route('technician.service-orders.show', $serviceOrder)
            ->with('success', 'Status layanan berhasil diperbarui.');
    }

    private function ensureAssignedTechnician(ServiceOrder $serviceOrder): void
    {
        abort_if($serviceOrder->technician_id !== auth()->id(), 403);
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

    private function approvalStatusOptions(): array
    {
        return [
            'belum_perlu' => 'Belum Perlu',
            'menunggu' => 'Menunggu',
            'disetujui' => 'Disetujui',
            'ditolak' => 'Ditolak',
        ];
    }
}