<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Petugas\PetugasController;
use App\Http\Controllers\User\UserController;
use App\Http\Controllers\Mitra\MitraController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        $role = auth()->user()->role;
        return redirect()->route(strtolower($role) . '.dashboard');
    })->name('dashboard');

    Route::middleware(['role:Admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');
        Route::post('/transaction/{id}/verify', [AdminController::class, 'verifyTransaction'])->name('transaction.verify');
        Route::post('/withdrawal/{id}/confirm', [AdminController::class, 'confirmWithdrawal'])->name('withdrawal.confirm');
        Route::post('/withdrawal/{id}/reject', [AdminController::class, 'rejectWithdrawal'])->name('withdrawal.reject');
        
        Route::get('/prices', [AdminController::class, 'listJenisSampah'])->name('prices.index');
        Route::post('/prices', [AdminController::class, 'storeJenisSampah'])->name('prices.store');
        Route::put('/prices/{id}', [AdminController::class, 'updateJenisSampah'])->name('prices.update');
        Route::delete('/prices/{id}', [AdminController::class, 'deleteJenisSampah'])->name('prices.delete');

        Route::get('/users', [AdminController::class, 'listUsers'])->name('users.index');
        Route::get('/orders', [AdminController::class, 'listOrders'])->name('orders.index');
        Route::post('/orders/{id}/status', [AdminController::class, 'updateOrderStatus'])->name('orders.update-status');
        Route::get('/ledger', [AdminController::class, 'ledger'])->name('ledger.index');
    });

    Route::middleware(['role:Petugas'])->prefix('petugas')->name('petugas.')->group(function () {
        Route::get('/dashboard', [PetugasController::class, 'index'])->name('dashboard');
        Route::post('/pickup/{id}/process', [PetugasController::class, 'processPickup'])->name('pickup.process');
        Route::post('/pickup/{id}/weight', [PetugasController::class, 'updateWeight'])->name('pickup.weight');
    });

    Route::middleware(['role:User'])->prefix('user')->name('user.')->group(function () {
        Route::get('/dashboard', [UserController::class, 'index'])->name('dashboard');
        Route::post('/booking', [UserController::class, 'storeBooking'])->name('booking.store');
        Route::post('/withdrawal', [UserController::class, 'storeWithdrawal'])->name('withdrawal.store');
        Route::post('/profile/update', [UserController::class, 'updateProfile'])->name('profile.update-extra');
    });

    Route::middleware(['role:Mitra'])->prefix('mitra')->name('mitra.')->group(function () {
        Route::get('/dashboard', [MitraController::class, 'index'])->name('dashboard');
        Route::post('/order', [MitraController::class, 'storeOrder'])->name('order.store');
    });

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
