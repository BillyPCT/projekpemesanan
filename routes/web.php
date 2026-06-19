<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\AdminController;

// ===== PUBLIC ROUTES =====
Route::get('/', [MenuController::class, 'home'])->name('home');
Route::get('/menu', [MenuController::class, 'index'])->name('menu.index');
Route::get('/tentang', [MenuController::class, 'tentang'])->name('tentang');
Route::get('/ulasan', [MenuController::class, 'ulasan'])->name('ulasan');

// Order routes
Route::get('/pesan', [OrderController::class, 'create'])->name('order.create');
Route::post('/pesan', [OrderController::class, 'store'])->name('order.store');
Route::get('/pesan/sukses/{id}', [OrderController::class, 'success'])->name('order.success');

// ===== ADMIN ROUTES =====
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/pesanan', [AdminController::class, 'orders'])->name('orders');
    Route::get('/pesanan/{id}', [AdminController::class, 'orderDetail'])->name('orders.detail');
    Route::patch('/pesanan/{id}/status', [AdminController::class, 'updateStatus'])->name('orders.status');
    Route::get('/menu', [AdminController::class, 'menus'])->name('menus');
    Route::post('/menu', [AdminController::class, 'storeMenu'])->name('menus.store');
    Route::patch('/menu/{id}', [AdminController::class, 'updateMenu'])->name('menus.update');
    Route::delete('/menu/{id}', [AdminController::class, 'destroyMenu'])->name('menus.destroy');
});
