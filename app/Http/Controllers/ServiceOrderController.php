<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;

use App\Http\Requests\StoreServiceOrderRequest;
use App\Http\Requests\UpdateServiceOrderPaymentRequest;
use App\Http\Requests\UpdateServiceOrderRequest;
use App\Http\Requests\UpdateServiceOrderStatusRequest;
use App\Models\Customer;
use App\Models\Device;
use App\Models\ServiceLog;
use App\Models\ServiceOrder;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ServiceOrderController extends Controller
{
    /**
     * Menampilkan daftar layanan perbaikan.
     */
    public function index(Request $request): View
    {
        $search = $request->input('search');
        $status = $request->input('status');
        $trashed = $request->boolean('trashed') && $request->user()->hasRole('super_admin');

        $serviceOrders = ServiceOrder::query()
            ->when($trashed, fn ($query) => $query->onlyTrashed())
            ->with(['customer', 'device', 'serviceAdvisor', 'technician'])
            ->when($status, function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->when($search, function ($query) use ($search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('receipt_code', 'like', "%{$search}%")
                        ->orWhereHas('customer', function ($customerQuery) use ($search) {
                            $customerQuery->where('name', 'like', "%{$search}%")
                                ->orWhere('phone', 'like', "%{$search}%")
                                ->orWhere('institution_name', 'like', "%{$search}%");
                        })
                        ->orWhereHas('device', function ($deviceQuery) use ($search) {
                            $deviceQuery->where('brand', 'like', "%{$search}%")
                                ->orWhere('model', 'like', "%{$search}%")
                                ->orWhere('serial_number', 'like', "%{$search}%");
                        });
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('service_orders.index', [
            'serviceOrders' => $serviceOrders,
            'search' => $search,
            'status' => $status,
            'statusOptions' => $this->statusOptions(),
            'trashed' => $trashed,
        ]);
    }

    /**
     * Menampilkan form tambah layanan perbaikan.
     */
    public function customerOptions(Request $request): JsonResponse
    {
        $q = trim((string) $request->input('q'));
        $selectedId = $request->integer('selected_id') ?: null;
        $customers = Customer::query()
            ->when($q !== '', fn ($query) => $query->where(fn ($sub) => $sub
                ->where('name', 'like', "%{$q}%")
                ->orWhere('phone', 'like', "%{$q}%")))
            ->orderByRaw('CASE WHEN id = ? THEN 0 ELSE 1 END', [$selectedId ?? 0])
            ->orderBy('name')->limit(5)->get(['id','name','phone']);
        if ($selectedId && ! $customers->contains('id', $selectedId)) {
            $selected = Customer::find($selectedId, ['id','name','phone']);
            if ($selected) $customers = collect([$selected])->concat($customers->take(4));
        }
        return response()->json($customers->map(fn ($c) => [
            'id' => $c->id, 'label' => $c->name . ' - ' . $c->phone,
        ])->values());
    }

    public function deviceOptions(Request $request): JsonResponse
    {
        $customerId = $request->integer('customer_id') ?: null;
        $selectedId = $request->integer('selected_id') ?: null;
        if (! $customerId) return response()->json([]);
        $devices = Device::query()->with('customer')
            ->where('customer_id', $customerId)
            ->orderByRaw('CASE WHEN id = ? THEN 0 ELSE 1 END', [$selectedId ?? 0])
            ->latest()->limit(5)->get();
        return response()->json($devices->map(fn ($d) => [
            'id' => $d->id,
            'label' => ($d->customer?->name ?? '-') . ' - ' . ($d->displayName() ?: 'Perangkat'),
        ])->values());
    }
    public function create(Request $request): View
    {
        $customers = Customer::query()
            ->with('devices')
            ->orderBy('name')
            ->limit(5)->get();

        $devices = Device::query()
            ->with('customer')
            ->latest()
            ->limit(5)->get();

        $technicians = User::query()
            ->where('is_active', true)
            ->whereHas('role', function ($query) {
                $query->where('name', 'teknisi');
            })
            ->orderBy('name')
            ->get();

        return view('service_orders.create', [
            'customers' => $customers,
            'devices' => $devices,
            'technicians' => $technicians,
            'selectedCustomerId' => $request->input('customer_id'),
            'selectedDeviceId' => $request->input('device_id'),
            'serviceTypes' => $this->serviceTypes(),
            'serviceLocations' => $this->serviceLocations(),
        ]);
    }

    /**
     * Menyimpan layanan perbaikan baru.
     */
    public function store(StoreServiceOrderRequest $request): RedirectResponse
    {
        $serviceOrder = DB::transaction(function () use ($request) {
            $data = $request->validated();

            $customer = Customer::findOrFail($data['customer_id']);

            $device = Device::query()
                ->where('customer_id', $customer->id)
                ->findOrFail($data['device_id']);

            $serviceFee = (float) ($data['service_fee'] ?? 0);
            $sparepartCost = (float) ($data['sparepart_cost'] ?? 0);

            $serviceOrder = ServiceOrder::create([
                'receipt_code' => $this->generateReceiptCode($device),
                'customer_id' => $customer->id,
                'device_id' => $device->id,
                'service_advisor_id' => $request->user()->id,
                'technician_id' => $data['technician_id'] ?? null,

                'service_type' => $data['service_type'],
                'service_location' => $data['service_location'],
                'complaint' => $data['complaint'],

                'accessories_snapshot' => $device->accessories,
                'initial_condition_snapshot' => $device->initial_condition,

                'status' => ServiceOrder::STATUS_PEMERIKSAAN,
                'approval_status' => 'belum_perlu',

                'estimated_cost' => $data['estimated_cost'] ?? null,
                'service_fee' => $serviceFee,
                'sparepart_cost' => $sparepartCost,
                'total_cost' => $serviceFee + $sparepartCost,

                'diagnosis_notes' => $data['diagnosis_notes'] ?? null,
                'work_notes' => $data['work_notes'] ?? null,
                'customer_confirmation_notes' => $data['customer_confirmation_notes'] ?? null,
                'internal_notes' => $data['internal_notes'] ?? null,

                'received_at' => now(),
            ]);

            ServiceLog::create([
                'service_order_id' => $serviceOrder->id,
                'user_id' => $request->user()->id,
                'actor_type' => 'internal',
                'old_status' => null,
                'new_status' => ServiceOrder::STATUS_PEMERIKSAAN,
                'title' => 'Layanan diterima',
                'description' => 'Data layanan perbaikan berhasil dibuat dan perangkat masuk tahap pemeriksaan.',
                'is_customer_visible' => true,
            ]);

            return $serviceOrder;
        });

        return redirect()
            ->route('service-orders.show', $serviceOrder)
            ->with('success', 'Layanan perbaikan berhasil dibuat.');
    }

    /**
     * Menampilkan detail layanan perbaikan.
     */
    public function show(ServiceOrder $serviceOrder): View
    {
        $serviceOrder->load([
            'customer',
            'device',
            'serviceAdvisor',
            'technician',
            'logs.user',
        ]);

        return view('service_orders.show', [
            'serviceOrder' => $serviceOrder,
            'statusOptions' => array_filter(
                $this->statusOptions(),
                fn ($label, $value) => $serviceOrder->canTransitionTo($value)
                    || (
                        $value === ServiceOrder::STATUS_SIAP_DIAMBIL
                        && $this->canCorrectCompletedStatus(auth()->user(), $serviceOrder)
                    ),
                ARRAY_FILTER_USE_BOTH
            ),
            'approvalOptions' => $this->approvalOptions(),
            'paymentStatusOptions' => $this->paymentStatusOptions(),
            'paymentMethodOptions' => $this->paymentMethodOptions(),
        ]);
    }

    /**
     * Menampilkan form edit layanan perbaikan.
     */
    public function edit(ServiceOrder $serviceOrder): View
    {
        $serviceOrder->load(['customer', 'device']);

        $customers = Customer::query()
            ->with('devices')
            ->orderBy('name')
            ->limit(5)->get();

        $devices = Device::query()
            ->with('customer')
            ->latest()
            ->limit(5)->get();

        $technicians = User::query()
            ->where('is_active', true)
            ->whereHas('role', function ($query) {
                $query->where('name', 'teknisi');
            })
            ->orderBy('name')
            ->get();

        return view('service_orders.edit', [
            'serviceOrder' => $serviceOrder,
            'customers' => $customers,
            'devices' => $devices,
            'technicians' => $technicians,
            'serviceTypes' => $this->serviceTypes(),
            'serviceLocations' => $this->serviceLocations(),
        ]);
    }

    /**
     * Memperbarui data layanan perbaikan.
     */
    public function update(UpdateServiceOrderRequest $request, ServiceOrder $serviceOrder): RedirectResponse
    {
        if ($request->filled('expected_updated_at') && (int) $request->input('expected_updated_at') !== $serviceOrder->updated_at->timestamp) {
            return redirect()->back()->withInput()->with('error', 'Data sudah diubah petugas lain. Muat ulang halaman lalu periksa kembali.');
        }
        DB::transaction(function () use ($request, $serviceOrder) {
            $data = $request->validated();

            $customer = Customer::findOrFail($data['customer_id']);

            $device = Device::query()
                ->where('customer_id', $customer->id)
                ->findOrFail($data['device_id']);

            $serviceFee = (float) ($data['service_fee'] ?? 0);
            $sparepartCost = (float) ($data['sparepart_cost'] ?? 0);

            $serviceOrder->update([
                'customer_id' => $customer->id,
                'device_id' => $device->id,
                'technician_id' => $data['technician_id'] ?? null,

                'service_type' => $data['service_type'],
                'service_location' => $data['service_location'],
                'complaint' => $data['complaint'],

                'accessories_snapshot' => $device->accessories,
                'initial_condition_snapshot' => $device->initial_condition,

                'estimated_cost' => $data['estimated_cost'] ?? null,
                'service_fee' => $serviceFee,
                'sparepart_cost' => $sparepartCost,
                'total_cost' => $serviceFee + $sparepartCost,

                'diagnosis_notes' => $data['diagnosis_notes'] ?? null,
                'work_notes' => $data['work_notes'] ?? null,
                'customer_confirmation_notes' => $data['customer_confirmation_notes'] ?? null,
                'internal_notes' => $data['internal_notes'] ?? null,
            ]);
        });

        ActivityLog::record('updated', $serviceOrder, $serviceOrder->receipt_code, 'Teknisi ID: '.($serviceOrder->technician_id ?? '-').'; Total: '.$serviceOrder->total_cost);
        return redirect()
            ->route('service-orders.show', $serviceOrder)
            ->with('success', 'Data layanan perbaikan berhasil diperbarui.');
    }

    /**
     * Memperbarui status layanan perbaikan.
     */
    public function updateStatus(UpdateServiceOrderStatusRequest $request, ServiceOrder $serviceOrder): RedirectResponse
    {
        $data = $request->validated();

        $isCompletedCorrection = $serviceOrder->status === ServiceOrder::STATUS_SELESAI
            && $data['status'] === ServiceOrder::STATUS_SIAP_DIAMBIL;

        if ($isCompletedCorrection && ! $this->canCorrectCompletedStatus($request->user(), $serviceOrder)) {
            return back()->withErrors([
                'status' => 'Koreksi status Selesai hanya dapat dilakukan Super Admin atau Kepala Toko.',
            ])->withInput();
        }

        if ($isCompletedCorrection && blank($data['log_description'] ?? null)) {
            return back()->withErrors([
                'log_description' => 'Alasan koreksi status Selesai wajib diisi.',
            ])->withInput();
        }

        if (! $isCompletedCorrection && ! $serviceOrder->canTransitionTo($data['status'])) {
            return back()->withErrors([
                'status' => 'Perpindahan status tidak diperbolehkan dari status saat ini.',
            ])->withInput();
        }

        DB::transaction(function () use ($request, $serviceOrder, $data, $isCompletedCorrection) {
            $oldStatus = $serviceOrder->status;
            $newStatus = $data['status'];

            $serviceFee = array_key_exists('service_fee', $data)
                ? (float) ($data['service_fee'] ?? 0)
                : (float) $serviceOrder->service_fee;

            $sparepartCost = array_key_exists('sparepart_cost', $data)
                ? (float) ($data['sparepart_cost'] ?? 0)
                : (float) $serviceOrder->sparepart_cost;

            $updateData = [
                'status' => $newStatus,

                'estimated_cost' => $data['estimated_cost'] ?? $serviceOrder->estimated_cost,
                'service_fee' => $serviceFee,
                'sparepart_cost' => $sparepartCost,
                'total_cost' => $serviceFee + $sparepartCost,

                'diagnosis_notes' => $data['diagnosis_notes'] ?? $serviceOrder->diagnosis_notes,
                'work_notes' => $data['work_notes'] ?? $serviceOrder->work_notes,
                'customer_confirmation_notes' => $data['customer_confirmation_notes'] ?? $serviceOrder->customer_confirmation_notes,
                'internal_notes' => $data['internal_notes'] ?? $serviceOrder->internal_notes,
            ];

            if ($newStatus === ServiceOrder::STATUS_DISETUJUI && !$serviceOrder->approved_at) {
                $updateData['approved_at'] = now();
            }

            if ($newStatus === ServiceOrder::STATUS_SIAP_DIAMBIL && !$serviceOrder->completed_at) {
                $updateData['completed_at'] = now();
            }

            if ($newStatus === ServiceOrder::STATUS_SELESAI) {
                if (!$serviceOrder->completed_at) {
                    $updateData['completed_at'] = now();
                }

                if (!$serviceOrder->picked_up_at) {
                    $updateData['picked_up_at'] = now();
                }
            }

            if ($isCompletedCorrection) {
                $updateData['picked_up_at'] = null;
            }

            $serviceOrder->update($updateData);

            ServiceLog::create([
                'service_order_id' => $serviceOrder->id,
                'user_id' => $request->user()->id,
                'actor_type' => 'internal',
                'old_status' => $oldStatus,
                'new_status' => $newStatus,
                'title' => $data['log_title'],
                'description' => $data['log_description'] ?? null,
                'is_customer_visible' => ! $isCompletedCorrection && $request->boolean('is_customer_visible'),
            ]);
        });

        return redirect()
            ->route('service-orders.show', $serviceOrder)
            ->with('success', 'Status layanan berhasil diperbarui.');
    }

    /**
     * Mencatat pembayaran layanan perbaikan.
     */
    public function updatePayment(UpdateServiceOrderPaymentRequest $request, ServiceOrder $serviceOrder): RedirectResponse
    {
        $data = $request->validated();

        DB::transaction(function () use ($request, $serviceOrder, $data) {
            $isPaid = $data['payment_status'] === ServiceOrder::PAYMENT_LUNAS;

            $serviceOrder->update([
                'payment_status' => $data['payment_status'],
                'payment_method' => $isPaid ? $data['payment_method'] : null,
                'amount_paid' => $isPaid ? (float) $data['amount_paid'] : 0,
                'paid_at' => $isPaid
                    ? ($data['paid_at'] ?? $serviceOrder->paid_at ?? now())
                    : null,
            ]);

            ServiceLog::create([
                'service_order_id' => $serviceOrder->id,
                'user_id' => $request->user()->id,
                'actor_type' => 'internal',
                'old_status' => $serviceOrder->status,
                'new_status' => $serviceOrder->status,
                'title' => $isPaid ? 'Pembayaran dicatat' : 'Pembayaran belum lunas',
                'description' => $isPaid
                    ? 'Pembayaran sebesar Rp'.number_format((float) $data['amount_paid'], 0, ',', '.').' melalui '.($data['payment_method'] === 'transfer' ? 'transfer' : 'tunai').' telah dicatat.'
                    : 'Status pembayaran diubah menjadi belum bayar.',
                'is_customer_visible' => false,
            ]);
        });

        return redirect()
            ->route('service-orders.show', $serviceOrder)
            ->with('success', 'Data pembayaran berhasil diperbarui.');
    }

    /**
     * Menghapus layanan perbaikan menggunakan soft delete.
     */
    public function destroy(ServiceOrder $serviceOrder): RedirectResponse
    {
        if (! auth()->user()->hasRole(['super_admin', 'kepala_toko'])) {
            return redirect()->route('service-orders.index')->with('error', 'Hanya Super Admin atau Kepala Toko yang dapat menghapus layanan.');
        }

        if (! in_array($serviceOrder->status, [ServiceOrder::STATUS_PEMERIKSAAN, ServiceOrder::STATUS_BATAL, ServiceOrder::STATUS_TIDAK_DAPAT_DIPERBAIKI], true) || $serviceOrder->payment_status === 'lunas') {
            return redirect()->route('service-orders.index')->with('error', 'Layanan yang sedang berjalan, selesai, atau sudah lunas tidak dapat dihapus.');
        }

        ActivityLog::record('deleted', $serviceOrder, $serviceOrder->receipt_code);
        $serviceOrder->delete();

        return redirect()
            ->route('service-orders.index')
            ->with('success', 'Data layanan perbaikan berhasil dihapus.');
    }

    public function restore(int $id): RedirectResponse
    {
        abort_unless(auth()->user()->hasRole('super_admin'), 403);
        $serviceOrder = ServiceOrder::onlyTrashed()->findOrFail($id);
        $serviceOrder->restore();
        ActivityLog::record('restored', $serviceOrder, $serviceOrder->receipt_code);
        return redirect()->route('service-orders.index')->with('success', 'Data layanan berhasil dipulihkan.');
    }

    /**
     * Menampilkan halaman cetak resi / tanda terima layanan.
     */
    public function receipt(ServiceOrder $serviceOrder): View
    {
        $serviceOrder->load([
            'customer',
            'device',
            'serviceAdvisor',
            'technician',
        ]);

        return view('service_orders.receipt', [
            'serviceOrder' => $serviceOrder,
        ]);
    }

    /**
     * Membuat kode resi otomatis.
     */
    private function generateReceiptCode(Device $device): string
    {
        $devicePrefix = match ($device->device_type) {
            'laptop' => 'LTP',
            'pc' => 'PC',
            'printer' => 'PRN',
            default => 'OTH',
        };

        $baseCode = 'MC-' . $devicePrefix . '-' . now()->format('m-Y') . '-';

        $number = ServiceOrder::withTrashed()
            ->where('receipt_code', 'like', $baseCode . '%')
            ->count() + 1;

        do {
            $receiptCode = $baseCode . str_pad((string) $number, 3, '0', STR_PAD_LEFT);
            $number++;
        } while (ServiceOrder::withTrashed()->where('receipt_code', $receiptCode)->exists());

        return $receiptCode;
    }

    /**
     * Pilihan jenis layanan.
     */
    private function serviceTypes(): array
    {
        return [
            'pemeriksaan' => 'Pemeriksaan',
            'service' => 'Service',
            'perbaikan' => 'Perbaikan',
            'instalasi' => 'Instalasi',
        ];
    }

    /**
     * Pilihan lokasi layanan.
     */
    private function serviceLocations(): array
    {
        return [
            'toko' => 'Layanan di Toko',
            'onsite' => 'Kunjungan / On-site',
        ];
    }

    /**
     * Koreksi status Selesai hanya untuk Super Admin dan Kepala Toko.
     */
    private function canCorrectCompletedStatus($user, ServiceOrder $serviceOrder): bool
    {
        return $serviceOrder->status === ServiceOrder::STATUS_SELESAI
            && $user
            && ($user->hasRole('super_admin') || $user->hasRole('kepala_toko'));
    }

    /**
     * Pilihan status layanan.
     */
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

    /**
     * Pilihan status persetujuan customer.
     */
    private function approvalOptions(): array
    {
        return [
            'belum_perlu' => 'Belum Perlu',
            'menunggu' => 'Menunggu',
            'disetujui' => 'Disetujui',
            'ditolak' => 'Ditolak',
        ];
    }

    /**
     * Pilihan status pembayaran.
     */
    private function paymentStatusOptions(): array
    {
        return [
            ServiceOrder::PAYMENT_BELUM_BAYAR => 'Belum Bayar',
            ServiceOrder::PAYMENT_LUNAS => 'Lunas',
        ];
    }

    /**
     * Pilihan metode pembayaran.
     */
    private function paymentMethodOptions(): array
    {
        return [
            'tunai' => 'Tunai',
            'transfer' => 'Transfer',
        ];
    }
}
