<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;

// 1. HALAMAN PUBLIK UNTUK PELANGGAN
Route::get('/', [MenuController::class, 'katalogPelanggan'])
    ->name('katalog');

Route::get('/pesan/{menu}', [OrderController::class, 'create'])
    ->name('order.create');

Route::post('/pesan', [OrderController::class, 'store'])
    ->name('order.store');

Route::get('/pesanan/{order}', [OrderController::class, 'show'])
    ->name('order.show');

Route::get('/pesanan/{order}/status', [OrderController::class, 'cekStatusPelanggan'])
    ->name('order.status');
Route::post('/pesanan/{order}/subscribe-push', [OrderController::class, 'subscribePush'])
    ->name('order.subscribePush');


// 2. HALAMAN ADMIN (WAJIB LOGIN DAN VERIFIED)
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        return redirect()->route('menu.index');
    })->name('dashboard');

    Route::resource('menu', MenuController::class);

    Route::get('/admin/pesanan', [OrderController::class, 'adminIndex'])
        ->name('admin.orders.index');

    Route::patch('/admin/pesanan/{order}/status', [OrderController::class, 'updateStatus'])
        ->name('admin.orders.updateStatus');

    Route::get('/admin/pesanan/cek-baru', [OrderController::class, 'cekPesananBaru'])
        ->name('admin.orders.checkNew');
});

// 3. PENGATURAN PROFIL ADMIN
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

// 4. ROUTE AUTENTIKASI LARAVEL BREEZE
require __DIR__.'/auth.php';
