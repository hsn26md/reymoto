<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\TransactionController;
use App\Http\Controllers\Admin\UnitController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\ContactController;
use Illuminate\Support\Facades\Route;

// Public Catalog & Booking Flow
Route::get('/', [CatalogController::class, 'index'])->name('home');
Route::get('/motor/{slug}', [CatalogController::class, 'show'])->name('motor.show');

Route::get('/booking/{slug}', [BookingController::class, 'create'])->name('booking.create');
Route::post('/booking/{slug}', [BookingController::class, 'store'])->name('booking.store');

Route::get('/pembayaran/{bookingCode}', [BookingController::class, 'payment'])->name('booking.payment');
Route::post('/pembayaran/{bookingCode}', [BookingController::class, 'confirmPaymentMethod'])->name('booking.payment.confirm');
Route::get('/booking/{bookingCode}/selesai', [BookingController::class, 'success'])->name('booking.success');

Route::get('/hubungi-admin', [ContactController::class, 'index'])->name('contact.index');
Route::post('/hubungi-admin', [ContactController::class, 'store'])->name('contact.store');
Route::get('/hubungi-admin/{ticketCode}', [ContactController::class, 'show'])->name('contact.show');

// Admin Authentication
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/', fn () => redirect()->route('admin.units.index'));

    // Unit & Stok CRUD
    Route::middleware(['admin.active:units'])->group(function () {
        Route::get('/unit', [UnitController::class, 'index'])->name('units.index');
        Route::post('/unit', [UnitController::class, 'store'])->name('units.store');
        Route::put('/unit/{unit}', [UnitController::class, 'update'])->name('units.update');
        Route::delete('/unit/{unit}', [UnitController::class, 'destroy'])->name('units.destroy');
    });

    // Transaksi & Pemesanan
    Route::middleware(['admin.active:transactions'])->group(function () {
        Route::get('/transaksi', [TransactionController::class, 'index'])->name('transactions.index');
        Route::post('/transaksi/{booking}/konfirmasi', [TransactionController::class, 'confirm'])->name('transactions.confirm');
        Route::post('/transaksi/{booking}/batalkan', [TransactionController::class, 'cancel'])->name('transactions.cancel');
        Route::get('/transaksi/ekspor', [TransactionController::class, 'export'])->name('transactions.export');
    });

    // Pengguna (Owner only)
    Route::middleware(['admin.active:owner'])->group(function () {
        Route::get('/pengguna', [UserController::class, 'index'])->name('users.index');
        Route::post('/pengguna', [UserController::class, 'store'])->name('users.store');
        Route::put('/pengguna/{user}', [UserController::class, 'update'])->name('users.update');
        Route::post('/pengguna/{user}/toggle', [UserController::class, 'toggle'])->name('users.toggle');
        Route::delete('/pengguna/{user}', [UserController::class, 'destroy'])->name('users.destroy');
    });

    // Laporan & Keuangan (Owner or can_view_finance)
    Route::middleware(['admin.active:finance'])->group(function () {
        Route::get('/laporan', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/laporan/ekspor', [ReportController::class, 'export'])->name('reports.export');
    });
});
