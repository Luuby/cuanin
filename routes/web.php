<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Petugas\PetugasController;
use App\Http\Controllers\User\UserController;
use App\Http\Controllers\Mitra\MitraController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $jenisSampah = \App\Models\JenisSampah::all();
    
    // Stats for Landing Page
    $stats = [
        'total_terdaur' => \App\Models\TransaksiSampah::where('status_konfirmasi', 'Verified')->sum('berat_aktual') / 1000, 
        'total_disalurkan' => \App\Models\PenarikanSaldo::where('status', 'Selesai')->sum('nominal'),
        'total_nasabah' => \App\Models\User::where('role', 'User')->count(),
        'plastik_didaur' => \App\Models\TransaksiSampah::where('status_konfirmasi', 'Verified')
            ->whereHas('jenis_sampah', function($q) {
                $q->where('nama_sampah', 'like', '%plastik%')->orWhere('nama_sampah', 'like', '%pet%');
            })->sum('berat_aktual'),
        'bank_sampah' => \App\Models\User::where('role', 'Mitra')->count(),
    ];
    
    // Impact stats
    $stats['co2_reduced'] = $stats['total_terdaur'] * 2.5; // Example formula: 1 ton = 2.5 ton CO2 reduced
    
    return view('welcome', compact('jenisSampah', 'stats'));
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
        Route::get('/prices/create', [AdminController::class, 'createJenisSampah'])->name('prices.create');
        Route::post('/prices', [AdminController::class, 'storeJenisSampah'])->name('prices.store');
        Route::get('/prices/{id}/edit', [AdminController::class, 'editJenisSampah'])->name('prices.edit');
        Route::put('/prices/{id}', [AdminController::class, 'updateJenisSampah'])->name('prices.update');
        Route::delete('/prices/{id}', [AdminController::class, 'deleteJenisSampah'])->name('prices.delete');

        Route::get('/users', [AdminController::class, 'listUsers'])->name('users.index');
        Route::get('/users/{id}/edit', [AdminController::class, 'editUser'])->name('users.edit');
        Route::put('/users/{id}', [AdminController::class, 'updateUser'])->name('users.update');
        Route::delete('/users/{id}', [AdminController::class, 'deleteUser'])->name('users.delete');
        Route::get('/orders', [AdminController::class, 'listOrders'])->name('orders.index');
        Route::post('/orders/{id}/status', [AdminController::class, 'updateOrderStatus'])->name('orders.update-status');
        Route::get('/ledger', [AdminController::class, 'ledger'])->name('ledger.index');
        Route::get('/withdrawals', [AdminController::class, 'listWithdrawals'])->name('withdrawals.index');
    });

    Route::middleware(['role:Petugas'])->prefix('petugas')->name('petugas.')->group(function () {
        Route::get('/dashboard', [PetugasController::class, 'index'])->name('dashboard');
        Route::get('/manifest', [PetugasController::class, 'manifest'])->name('manifest');
        Route::get('/history', [PetugasController::class, 'history'])->name('history');
        Route::post('/pickup/{id}/process', [PetugasController::class, 'processPickup'])->name('pickup.process');
        Route::post('/pickup/{id}/weight', [PetugasController::class, 'updateWeight'])->name('pickup.weight');
        Route::get('/profile', [PetugasController::class, 'profile'])->name('profile');
        Route::post('/profile/update', [PetugasController::class, 'updateProfile'])->name('profile.update-extra');
    });

    Route::middleware(['role:User'])->prefix('user')->name('user.')->group(function () {
        Route::get('/dashboard', [UserController::class, 'index'])->name('dashboard');
        
        Route::get('/booking', [UserController::class, 'booking'])->name('booking');
        Route::post('/booking', [UserController::class, 'storeBooking'])->name('booking.store');
        
        Route::get('/history', [UserController::class, 'history'])->name('history');
        
        Route::get('/withdrawal', [UserController::class, 'withdrawal'])->name('withdrawal');
        Route::post('/withdrawal', [UserController::class, 'storeWithdrawal'])->name('withdrawal.store');
        
        Route::get('/profile', [UserController::class, 'profile'])->name('profile');
        Route::post('/profile/update', [UserController::class, 'updateProfile'])->name('profile.update-extra');
    });

    Route::middleware(['role:Mitra'])->prefix('mitra')->name('mitra.')->group(function () {
        Route::get('/dashboard', [MitraController::class, 'index'])->name('dashboard');
        Route::get('/catalog', [MitraController::class, 'catalog'])->name('catalog');
        Route::get('/history', [MitraController::class, 'history'])->name('history');
        Route::post('/order', [MitraController::class, 'storeOrder'])->name('order.store');
        Route::get('/profile', [MitraController::class, 'profile'])->name('profile');
        Route::post('/profile/update', [MitraController::class, 'updateProfile'])->name('profile.update-extra');
    });

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
