<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Device;
use App\Models\ServiceOrder;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View|RedirectResponse
    {
        /*
        |--------------------------------------------------------------------------
        | Redirect Dashboard Teknisi
        |--------------------------------------------------------------------------
        | Teknisi tidak perlu melihat ringkasan data bisnis seperti total customer,
        | pendapatan, dan seluruh layanan terbaru. Jika teknisi membuka dashboard,
        | sistem langsung mengarahkannya ke halaman "Layanan Saya".
        */

        if (auth()->user()->hasRole('teknisi')) {
            return redirect()->route('technician.service-orders.index');
        }

        /*
        |--------------------------------------------------------------------------
        | Data Ringkasan Dashboard Internal
        |--------------------------------------------------------------------------
        | Data berikut hanya ditampilkan untuk super admin, kepala toko,
        | dan service advisor sesuai hak akses yang diatur pada route.
        */

        $closedStatuses = [
            ServiceOrder::STATUS_SELESAI,
            ServiceOrder::STATUS_BATAL,
            ServiceOrder::STATUS_TIDAK_DAPAT_DIPERBAIKI,
        ];

        $totalCustomers = Customer::count();
        $totalDevices = Device::count();
        $totalServiceOrders = ServiceOrder::count();

        $ongoingServiceOrders = ServiceOrder::whereNotIn('status', $closedStatuses)
            ->count();

        $waitingApproval = ServiceOrder::where('status', ServiceOrder::STATUS_MENUNGGU_PERSETUJUAN)
            ->count();

        $readyToPickup = ServiceOrder::where('status', ServiceOrder::STATUS_SIAP_DIAMBIL)
            ->count();

        $completedServiceOrders = ServiceOrder::where('status', ServiceOrder::STATUS_SELESAI)
            ->count();

        $canceledServiceOrders = ServiceOrder::whereIn('status', [
            ServiceOrder::STATUS_BATAL,
            ServiceOrder::STATUS_TIDAK_DAPAT_DIPERBAIKI,
        ])->count();

        $totalRevenue = ServiceOrder::where('payment_status', ServiceOrder::PAYMENT_LUNAS)
            ->whereNotIn('status', [
                ServiceOrder::STATUS_BATAL,
                ServiceOrder::STATUS_TIDAK_DAPAT_DIPERBAIKI,
            ])
            ->sum('amount_paid');

        $completedBilledAmount = ServiceOrder::where('status', ServiceOrder::STATUS_SELESAI)
            ->sum('total_cost');

        $unpaidCompletedAmount = ServiceOrder::where('status', ServiceOrder::STATUS_SELESAI)
            ->where('payment_status', ServiceOrder::PAYMENT_BELUM_BAYAR)
            ->sum('total_cost');

        $recentServiceOrders = ServiceOrder::with(['customer', 'device', 'technician'])
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', [
            'totalCustomers' => $totalCustomers,
            'totalDevices' => $totalDevices,
            'totalServiceOrders' => $totalServiceOrders,
            'ongoingServiceOrders' => $ongoingServiceOrders,
            'waitingApproval' => $waitingApproval,
            'readyToPickup' => $readyToPickup,
            'completedServiceOrders' => $completedServiceOrders,
            'canceledServiceOrders' => $canceledServiceOrders,
            'totalRevenue' => $totalRevenue,
            'completedBilledAmount' => $completedBilledAmount,
            'unpaidCompletedAmount' => $unpaidCompletedAmount,
            'recentServiceOrders' => $recentServiceOrders,
        ]);
    }
}