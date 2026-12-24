<?php

use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DeviceController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ServiceOrderController;
use App\Http\Controllers\TechnicianServiceOrderController;
use App\Http\Controllers\TrackingController;
use App\Http\Controllers\UserManagementController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
| Route publik yang dapat diakses tanpa login.
| Halaman utama diarahkan ke tracking agar customer dapat langsung
| mengecek status perbaikan menggunakan kode resi dan nomor HP.
*/

Route::get('/', function () {
    return redirect()->route('tracking.index');
});

Route::get('/tracking', [TrackingController::class, 'index'])
    ->name('tracking.index');

/*
| Route pencarian tracking diberi throttle untuk membatasi percobaan input.
| Tujuannya agar halaman tracking tidak mudah disalahgunakan untuk menebak
| kode resi secara berulang.
|
| throttle:10,1 berarti maksimal 10 percobaan per 1 menit dari sumber yang sama.
*/

Route::post('/tracking', [TrackingController::class, 'search'])
    ->middleware('throttle:10,1')
    ->name('tracking.search');

/*
| Route persetujuan customer melalui halaman tracking.
| Route ini digunakan ketika status layanan berada pada tahap menunggu
| persetujuan customer. Customer dapat menyetujui atau tidak melanjutkan
| proses perbaikan berdasarkan kode resi dan nomor HP yang valid.
*/

Route::post('/tracking/{serviceOrder}/approve', [TrackingController::class, 'approve'])
    ->middleware('throttle:5,1')
    ->name('tracking.approve');

Route::post('/tracking/{serviceOrder}/reject', [TrackingController::class, 'reject'])
    ->middleware('throttle:5,1')
    ->name('tracking.reject');

/*
|--------------------------------------------------------------------------
| Dashboard Routes
|--------------------------------------------------------------------------
| Route dashboard untuk user internal yang sudah login dan aktif.
| Isi dashboard akan disesuaikan lagi berdasarkan role user pada controller,
| misalnya teknisi diarahkan ke halaman layanan yang ditugaskan.
*/

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'active', 'role:super_admin,kepala_toko,service_advisor,teknisi'])
    ->name('dashboard');

/*
|--------------------------------------------------------------------------
| Profile Routes
|--------------------------------------------------------------------------
| Route untuk mengelola profil user yang sedang login.
| Fitur hapus akun sendiri dinonaktifkan karena akun internal dikelola
| oleh Super Admin melalui halaman Manajemen User.
*/

Route::middleware(['auth', 'active'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');
});

/*
|--------------------------------------------------------------------------
| User Management Routes
|--------------------------------------------------------------------------
| Route untuk mengelola user internal aplikasi.
| Demi keamanan, fitur ini hanya dapat diakses oleh super admin.
| Kepala toko, service advisor, dan teknisi tidak diberi akses untuk membuat,
| mengubah role, atau menonaktifkan user lain.
*/

Route::middleware(['auth', 'active', 'role:super_admin'])->group(function () {
    Route::resource('users', UserManagementController::class)
        ->except(['show', 'destroy']);

    Route::patch('/users/{user}/toggle-active', [UserManagementController::class, 'toggleActive'])
        ->name('users.toggle-active');
});

/*
|--------------------------------------------------------------------------
| Customer & Device Routes
|--------------------------------------------------------------------------
| Route untuk mengelola data customer dan perangkat customer.
| Akses diberikan kepada super admin, kepala toko, dan service advisor.
| Teknisi tidak diberi akses ke data customer umum karena teknisi hanya perlu
| melihat data layanan yang ditugaskan kepadanya.
*/

Route::middleware(['auth', 'active', 'role:super_admin,kepala_toko,service_advisor'])->group(function () {
    Route::resource('customers', CustomerController::class);

    Route::get('/customers/{customer}/devices/create', [DeviceController::class, 'create'])
        ->name('customers.devices.create');

    Route::post('/devices', [DeviceController::class, 'store'])
        ->name('devices.store');

    Route::get('/devices/{device}/edit', [DeviceController::class, 'edit'])
        ->name('devices.edit');

    Route::put('/devices/{device}', [DeviceController::class, 'update'])
        ->name('devices.update');

    Route::delete('/devices/{device}', [DeviceController::class, 'destroy'])->name('devices.destroy');
});

/*
|--------------------------------------------------------------------------
| Service Order Routes
|--------------------------------------------------------------------------
| Route untuk mengelola layanan perbaikan perangkat digital.
| Route ini digunakan oleh service advisor, kepala toko, dan super admin
| untuk membuat layanan, memperbarui data layanan, mencetak resi, dan
| memantau progress perbaikan.
*/

Route::middleware(['auth', 'active', 'role:super_admin,kepala_toko,service_advisor'])->group(function () {
    Route::get('/service-orders/options/customers', [ServiceOrderController::class, 'customerOptions'])
        ->name('service-orders.options.customers');
    Route::get('/service-orders/options/devices', [ServiceOrderController::class, 'deviceOptions'])
        ->name('service-orders.options.devices');
    Route::post('/service-orders/{id}/restore', [ServiceOrderController::class, 'restore'])->name('service-orders.restore');
    Route::resource('service-orders', ServiceOrderController::class);

    Route::patch('/service-orders/{serviceOrder}/status', [ServiceOrderController::class, 'updateStatus'])
        ->name('service-orders.update-status');

    Route::patch('/service-orders/{serviceOrder}/payment', [ServiceOrderController::class, 'updatePayment'])
        ->name('service-orders.update-payment');

    Route::get('/service-orders/{serviceOrder}/receipt', [ServiceOrderController::class, 'receipt'])
        ->name('service-orders.receipt');
});

/*
|--------------------------------------------------------------------------
| Report Routes
|--------------------------------------------------------------------------
| Route laporan layanan perbaikan perangkat digital.
| Akses diberikan kepada super admin, kepala toko, dan service advisor.
| Teknisi tidak diberi akses ke laporan umum karena teknisi hanya fokus
| pada layanan yang ditugaskan kepadanya.
*/

Route::middleware(['auth', 'active', 'role:super_admin,kepala_toko,service_advisor'])->group(function () {
    Route::get('/reports/service-orders', [ReportController::class, 'serviceOrders'])
        ->name('reports.service-orders');

    Route::get('/reports/service-orders/export-csv', [ReportController::class, 'exportServiceOrdersCsv'])
        ->name('reports.service-orders.export-csv');
});

/*
|--------------------------------------------------------------------------
| Technician Routes
|--------------------------------------------------------------------------
| Route khusus teknisi untuk melihat dan memperbarui layanan yang ditugaskan
| kepada dirinya. Teknisi tidak dapat membuka layanan teknisi lain karena
| validasi kepemilikan layanan dilakukan pada TechnicianServiceOrderController.
*/

Route::middleware(['auth', 'active', 'role:teknisi'])
    ->prefix('technician')
    ->name('technician.')
    ->group(function () {
        Route::get('/service-orders', [TechnicianServiceOrderController::class, 'index'])
            ->name('service-orders.index');

        Route::get('/service-orders/{serviceOrder}', [TechnicianServiceOrderController::class, 'show'])
            ->name('service-orders.show');

        Route::patch('/service-orders/{serviceOrder}/status', [TechnicianServiceOrderController::class, 'updateStatus'])
            ->name('service-orders.update-status');
    });

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
| Route autentikasi untuk user internal, seperti login, logout,
| konfirmasi password, dan ubah password.
*/

require __DIR__ . '/auth.php';

/*
|--------------------------------------------------------------------------
| Fallback Route
|--------------------------------------------------------------------------
| Jika URL diubah secara asal, sistem tidak menampilkan halaman error teknis.
| User diarahkan kembali ke halaman valid terakhir yang tersimpan di session.
| Jika belum ada halaman valid terakhir, user diarahkan ke halaman aman
| berdasarkan status login dan role.
*/

Route::fallback(function (Request $request) {
    $lastValidUrl = session('masagi_last_valid_url');
    $currentUrl = $request->fullUrl();
    $currentHost = $request->getSchemeAndHttpHost();

    if (
        is_string($lastValidUrl) &&
        $lastValidUrl !== $currentUrl &&
        str_starts_with($lastValidUrl, $currentHost)
    ) {
        return redirect()->to($lastValidUrl);
    }

    if (! auth()->check()) {
        return redirect()->route('tracking.index');
    }

    if (auth()->user()->hasRole('teknisi')) {
        return redirect()->route('technician.service-orders.index');
    }

    return redirect()->route('dashboard');
});