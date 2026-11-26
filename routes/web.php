<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Halaman Publik
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('home.index');
})->name('home');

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

    // Operasional Pesanan & Validasi Tiket Gerbang
    Route::get('orders', [Admin\OrderController::class, 'index'])->name('orders.index');
    Route::get('orders/{order}', [Admin\OrderController::class, 'show'])->name('orders.show');
    Route::patch('orders/{order}/mark-used', [Admin\OrderController::class, 'markUsed'])->name('orders.mark-used');

    // Khusus Admin
    Route::middleware('role:admin')->group(function () {
        Route::resource('school-packages', Admin\SchoolPackageController::class);
        Route::resource('facilities', Admin\FacilityController::class);

        // Pengajuan Sekolah
        Route::get('school-requests', [Admin\SchoolRequestController::class, 'index'])->name('school-requests.index');
        Route::get('school-requests/{schoolRequest}', [Admin\SchoolRequestController::class, 'show'])->name('school-requests.show');
        Route::post('school-requests/{schoolRequest}/approve', [Admin\SchoolRequestController::class, 'approve'])->name('school-requests.approve');
        Route::post('school-requests/{schoolRequest}/reject', [Admin\SchoolRequestController::class, 'reject'])->name('school-requests.reject');

        // Manajemen Akun Staf
        Route::resource('users', Admin\UserController::class);

        // Laporan Keuangan
        Route::get('reports', [Admin\ReportController::class, 'index'])->name('reports.index');
        Route::get('reports/export', [Admin\ReportController::class, 'export'])->name('reports.export');
    });
});

require __DIR__.'/auth.php';
