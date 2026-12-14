<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;

// Admin Controllers
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\TransactionController;
use App\Http\Controllers\Admin\FinanceController;

// Tenant Controllers
use App\Http\Controllers\Tenant\DashboardController as TenantDashboardController;
use App\Http\Controllers\Tenant\TicketController;
use App\Http\Controllers\Tenant\TicketBookingController;
use App\Http\Controllers\Tenant\LandController;
use App\Http\Controllers\Tenant\RentalController;
use App\Http\Controllers\Tenant\PaymentController;
use App\Http\Controllers\Tenant\ETicketController;
use App\Http\Controllers\Tenant\ProfileController;

// =====================================================
// PUBLIC ROUTES
// =====================================================

Route::get('/', function () {
    return view('welcome');
})->name('home');

// =====================================================
// AUTHENTICATION ROUTES
// =====================================================

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.store');
});

// Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// =====================================================
// ADMIN ROUTES
// =====================================================

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])
            ->name('dashboard');

        // =================================================
        // MANAJEMEN TRANSAKSI
        // =================================================

        // Daftar transaksi
        Route::get('/transactions', [TransactionController::class, 'index'])
            ->name('transactions.index');

        // Detail transaksi
        Route::get('/transactions/{id}', [TransactionController::class, 'show'])
            ->name('transactions.show');

        // =================================================
        // MANAJEMEN KEUANGAN
        // =================================================

        // Daftar pembayaran
        Route::get('/finance', [FinanceController::class, 'index'])
            ->name('finance.index');

        // Detail pembayaran
        Route::get('/finance/{id}', [FinanceController::class, 'show'])
            ->name('finance.show');

        // Verifikasi pembayaran
        Route::patch('/finance/{id}/verify', [FinanceController::class, 'verify'])
            ->name('finance.verify');

        // Penolakan pembayaran
        Route::patch('/finance/{id}/reject', [FinanceController::class, 'reject'])
            ->name('finance.reject');
    });

// =====================================================
// TENANT ROUTES
// =====================================================

Route::middleware(['auth', 'role:tenant'])
    ->prefix('tenant')
    ->name('tenant.')
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [TenantDashboardController::class, 'index'])
            ->name('dashboard');

        // Ticket / Pengaduan
        Route::resource('tickets', TicketController::class)
            ->only(['index', 'create', 'store', 'show']);
        
        // Ticket Booking
        Route::get('/ticket-bookings', [TicketBookingController::class, 'index'])
            ->name('ticket-bookings.index');

        Route::get('/ticket-bookings/create/{session}', [TicketBookingController::class, 'create'])
            ->name('ticket-bookings.create');

        Route::post('/ticket-bookings', [TicketBookingController::class, 'store'])
            ->name('ticket-bookings.store');

        Route::get('/ticket-bookings/{booking}', [TicketBookingController::class, 'show'])
            ->name('ticket-bookings.show');

        // Riwayat Pemesanan Tiket
        Route::get('/ticket-bookings/history', [TicketBookingController::class, 'history'])
             ->name('ticket-bookings.history');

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