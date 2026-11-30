<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MidtransWebhookController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\QrisSimulationController;
use App\Http\Controllers\SchoolPackageController;
use App\Http\Controllers\SchoolRequestController;
use App\Http\Controllers\TicketController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Halaman Publik
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/tickets', [TicketController::class, 'index'])->name('tickets.index');
Route::get('/tickets/{ticket}', [TicketController::class, 'show'])->name('tickets.show');

Route::get('/school-packages/{schoolPackage}', [SchoolPackageController::class, 'show'])->name('school-packages.show');

// Webhook Notifikasi Pembayaran Midtrans (Exempt from CSRF)
Route::post('/midtrans/notification', [MidtransWebhookController::class, 'handle'])->name('midtrans.notification');

// Status & Pembayaran QRIS Interaktif (Scan HP / Sandbox)
Route::get('/orders/{order}/status', [QrisSimulationController::class, 'status'])->name('orders.status');
Route::get('/orders/{order}/qris-pay', [QrisSimulationController::class, 'show'])->name('orders.qris-pay');
Route::post('/orders/{order}/qris-pay', [QrisSimulationController::class, 'pay'])->name('orders.qris-pay.submit');

/*
|--------------------------------------------------------------------------
| Pengalihan Dashboard Otomatis Berdasarkan Peran
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', function () {
    return auth()->user()->canAccessAdmin()
        ? redirect()->route('admin.dashboard')
        : redirect('/');
})->middleware('auth')->name('dashboard');

/*
|--------------------------------------------------------------------------
| Rute Pelanggan (Orders & School Requests)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:customer'])->group(function () {
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/create', [OrderController::class, 'create'])->name('orders.create');
    Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::get('/orders/{order}/checkout', [OrderController::class, 'checkout'])->name('orders.checkout');
    Route::get('/orders/{order}/payment-finish', [OrderController::class, 'paymentFinish'])->name('orders.payment-finish');
    Route::post('/orders/{order}/simulate-payment', [OrderController::class, 'simulatePayment'])->name('orders.simulate-payment');
    Route::get('/orders/{order}/ticket', [OrderController::class, 'ticket'])->name('orders.ticket');
    Route::get('/orders/{order}/ticket/print', [OrderController::class, 'ticketPrint'])->name('orders.ticket.print');
    Route::get('/orders/{order}/ticket/pdf', [OrderController::class, 'ticketPdf'])->name('orders.ticket.pdf');

    // Pengajuan Rombongan Sekolah Pelanggan
    Route::get('/school-requests', [SchoolRequestController::class, 'index'])->name('school-requests.index');
    Route::get('/school-requests/template', [SchoolRequestController::class, 'template'])->name('school-requests.template');
    Route::post('/school-requests/preview', [SchoolRequestController::class, 'preview'])->name('school-requests.preview');
    Route::get('/school-requests/create', [SchoolRequestController::class, 'create'])->name('school-requests.create');
    Route::post('/school-requests', [SchoolRequestController::class, 'store'])->name('school-requests.store');
    Route::get('/school-requests/{schoolRequest}', [SchoolRequestController::class, 'show'])->name('school-requests.show');
    Route::get('/school-requests/{schoolRequest}/edit', [SchoolRequestController::class, 'edit'])->name('school-requests.edit');
    Route::match(['put', 'patch'], '/school-requests/{schoolRequest}', [SchoolRequestController::class, 'update'])->name('school-requests.update');
    Route::delete('/school-requests/{schoolRequest}', [SchoolRequestController::class, 'destroy'])->name('school-requests.destroy');
});

// Unduh Dokumen Surat Resmi (Hanya Pemilik atau Staf/Admin)
Route::get('/school-requests/{schoolRequest}/letter', [SchoolRequestController::class, 'letter'])
    ->middleware('auth')
    ->name('school-requests.letter');

/*
|--------------------------------------------------------------------------
| Profil Akun Pelanggan & Staf
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| Rute Panel Pengelola (Admin & Staf)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin,staff'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');

    // Operasional Tiket & Diskon (Admin + Staff)
    Route::resource('tickets', Admin\TicketController::class);
    Route::resource('discounts', Admin\DiscountController::class);

    // Pemindai QR Gerbang Masuk (Admin + Staff)
    Route::prefix('gate')->name('gate.')->group(function () {
        Route::get('/', [Admin\GateController::class, 'index'])->name('index');
        Route::get('/entries', [Admin\GateController::class, 'entries'])->name('entries');

        Route::middleware('throttle:60,1')->group(function () {
            Route::post('/check', [Admin\GateController::class, 'check'])->name('check');
            Route::post('/confirm', [Admin\GateController::class, 'confirm'])->name('confirm');
        });

        Route::post('/entries/{order}/cancel', [Admin\GateController::class, 'cancel'])
            ->middleware('role:admin')
            ->name('entries.cancel');
    });

    // Operasional Pesanan & Validasi Tiket Gerbang
    Route::get('orders', [Admin\OrderController::class, 'index'])->name('orders.index');
    Route::post('orders/quick-scan', [Admin\OrderController::class, 'quickScan'])->name('orders.quick-scan');
    Route::get('orders/{order}', [Admin\OrderController::class, 'show'])->name('orders.show');
    Route::patch('orders/{order}/mark-used', [Admin\OrderController::class, 'markUsed'])->name('orders.mark-used');
    Route::get('orders/{order}/export-manifest', [Admin\OrderController::class, 'exportManifest'])->name('orders.export-manifest');

    // Tinjauan Pengajuan Rombongan Sekolah (Admin & Staff)
    Route::get('school-requests', [Admin\SchoolRequestController::class, 'index'])->name('school-requests.index');
    Route::get('school-requests/{schoolRequest}', [Admin\SchoolRequestController::class, 'show'])->name('school-requests.show');
    Route::post('school-requests/{schoolRequest}/approve', [Admin\SchoolRequestController::class, 'approve'])->name('school-requests.approve');
    Route::post('school-requests/{schoolRequest}/reject', [Admin\SchoolRequestController::class, 'reject'])->name('school-requests.reject');
    Route::get('school-requests/{schoolRequest}/export-participants', [Admin\SchoolRequestController::class, 'exportParticipants'])->name('school-requests.export-participants');

    // Khusus Admin
    Route::middleware('role:admin')->group(function () {
        Route::resource('school-packages', Admin\SchoolPackageController::class);
        Route::resource('facilities', Admin\FacilityController::class);

        // Manajemen Akun Staf
        Route::resource('users', Admin\UserController::class);

        // Laporan Keuangan
        Route::get('reports', [Admin\ReportController::class, 'index'])->name('reports.index');
        Route::get('reports/export', [Admin\ReportController::class, 'export'])->name('reports.export');
    });
});

require __DIR__.'/auth.php';
