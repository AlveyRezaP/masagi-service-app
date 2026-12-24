<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;

use App\Http\Requests\StoreDeviceRequest;
use App\Http\Requests\UpdateDeviceRequest;
use App\Models\Customer;
use App\Models\Device;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DeviceController extends Controller
{
    /**
     * Menampilkan form tambah perangkat untuk customer tertentu.
     */
    public function create(Customer $customer): View
    {
        return view('devices.create', compact('customer'));
    }

    /**
     * Menyimpan data perangkat baru.
     */
    public function store(StoreDeviceRequest $request): RedirectResponse
    {
        $device = Device::create($request->validated());
        ActivityLog::record('created', $device, $device->displayName() ?: 'Perangkat');

        return redirect()
            ->route('customers.show', $device->customer_id)
            ->with('success', 'Data perangkat berhasil ditambahkan.');
    }

    /**
     * Menampilkan form edit perangkat.
     */
    public function edit(Device $device): View
    {
        $device->load('customer');

        return view('devices.edit', compact('device'));
    }

    /**
     * Memperbarui data perangkat.
     */
    public function update(UpdateDeviceRequest $request, Device $device): RedirectResponse
    {
        $device->update($request->validated());
        ActivityLog::record('updated', $device, $device->displayName() ?: 'Perangkat');

        return redirect()
            ->route('customers.show', $device->customer_id)
            ->with('success', 'Data perangkat berhasil diperbarui.');
    }

    /**
     * Menghapus data perangkat menggunakan soft delete.
     */
    public function destroy(Device $device): RedirectResponse
    {
        if ($device->serviceOrders()->exists()) {
            return redirect()
                ->route('customers.show', $device->customer_id)
                ->with('error', 'Perangkat tidak dapat dihapus karena sudah memiliki data layanan.');
        }

        $customerId = $device->customer_id;

        ActivityLog::record('deleted', $device, $device->displayName() ?: 'Perangkat');
        $device->delete();

        return redirect()
            ->route('customers.show', $customerId)
            ->with('success', 'Data perangkat berhasil dihapus.');
    }
}