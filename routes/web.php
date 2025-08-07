<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\AdminController;

Route::get('/', function () {
    return view('index');
});

Route::get('/detail-kelas', function () {
    return view('detail-kelas');
});

Route::get('/pembayaran', function () {
    return view('pembayaran');
});
// Rute untuk menampilkan form checkout
Route::get('/checkout', [CheckoutController::class, 'show'])->name('checkout.show');

// Rute untuk memproses data dari form
Route::post('/checkout', [CheckoutController::class, 'process'])->name('checkout.process');

// Rute untuk menampilkan halaman instruksi pembayaran
Route::get('/transaction/{transaction:order_id}/instruction', [CheckoutController::class, 'instruction'])->name('checkout.instruction');

// (Nanti) Rute untuk admin melihat dan konfirmasi pembayaran
Route::prefix('admin')->group(function () {
    Route::get('/transactions', [AdminController::class, 'index'])->name('admin.transactions.index');
    Route::post('/transactions/{transaction}/confirm', [AdminController::class, 'confirm'])->name('admin.transactions.confirm');
});