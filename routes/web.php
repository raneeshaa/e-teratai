<?php

use Illuminate\Support\Facades\Route;

// Import Controller Tenant
use App\Http\Controllers\Tenant\TicketController;
use App\Http\Controllers\Tenant\LandController;
use App\Http\Controllers\Tenant\RentalController;
use App\Http\Controllers\Tenant\PaymentController;
use App\Http\Controllers\Tenant\ETicketController;
use App\Http\Controllers\Tenant\ProfileController;

// Halaman utama
Route::get('/', function () {
    return view('welcome');
});

// ROUTE TENANT
Route::middleware(['auth', 'role:tenant'])
    ->prefix('tenant')
    ->name('tenant.')
    ->group(function () {

        // Ticket / Pengaduan
        Route::resource('tickets', TicketController::class)
            ->only(['index', 'create', 'store', 'show']);

        // Informasi Lahan
        Route::resource('lands', LandController::class)
            ->only(['index', 'show']);

        // Penyewaan
        Route::resource('rentals', RentalController::class)
            ->only(['index', 'create', 'store', 'show']);

        // Pembayaran
        Route::resource('payments', PaymentController::class)
            ->only(['index', 'create', 'store', 'show']);

        // E-Ticket
        Route::resource('etickets', ETicketController::class)
            ->only(['index', 'show']);

        // Profil
        Route::get('/profile', [ProfileController::class, 'index'])
            ->name('profile.index');

        Route::get('/profile/edit', [ProfileController::class, 'edit'])
            ->name('profile.edit');

        Route::put('/profile', [ProfileController::class, 'update'])
            ->name('profile.update');

        Route::put('/profile/password', [ProfileController::class, 'updatePassword'])
            ->name('profile.password');
    });
