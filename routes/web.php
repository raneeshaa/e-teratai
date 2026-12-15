<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;

// Admin Controllers
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\TransactionController;
use App\Http\Controllers\Admin\FinanceController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\ProfileController as AdminProfileController;

// Tenant Controllers
use App\Http\Controllers\Tenant\DashboardController as TenantDashboardController;
use App\Http\Controllers\Tenant\TicketController;
use App\Http\Controllers\Tenant\TicketBookingController;
use App\Http\Controllers\Tenant\LandController;
use App\Http\Controllers\Tenant\RentalController;
use App\Http\Controllers\Tenant\PaymentController;
use App\Http\Controllers\Tenant\ETicketController;
use App\Http\Controllers\Tenant\ProfileController as TenantProfileController;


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


// =====================================================
// LOGOUT
// =====================================================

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

        Route::get('/transactions', [TransactionController::class, 'index'])
            ->name('transactions.index');

        Route::get('/transactions/{id}', [TransactionController::class, 'show'])
            ->name('transactions.show');


        // =================================================
        // MANAJEMEN KEUANGAN
        // =================================================

        Route::get('/finance', [FinanceController::class, 'index'])
            ->name('finance.index');

        Route::get('/finance/transactions', [FinanceController::class, 'transactions'])
            ->name('finance.transactions');

        Route::get('/finance/recap', [FinanceController::class, 'recap'])
            ->name('finance.recap');

        Route::get('/finance/{id}', [FinanceController::class, 'show'])
            ->name('finance.show');

        Route::patch('/finance/{id}/verify', [FinanceController::class, 'verify'])
            ->name('finance.verify');

        Route::patch('/finance/{id}/reject', [FinanceController::class, 'reject'])
            ->name('finance.reject');


        // =================================================
        // MANAJEMEN LAPORAN
        // =================================================

        Route::get('/reports', [ReportController::class, 'index'])
            ->name('reports.index');

        Route::get('/reports/export', [ReportController::class, 'export'])
            ->name('reports.export');


        // =================================================
        // ADMIN PROFILE
        // =================================================

        Route::get('/profile', [AdminProfileController::class, 'index'])
            ->name('profile.index');

        Route::get('/profile/edit', [AdminProfileController::class, 'edit'])
            ->name('profile.edit');

        Route::put('/profile', [AdminProfileController::class, 'update'])
            ->name('profile.update');

        Route::put('/profile/password', [AdminProfileController::class, 'updatePassword'])
            ->name('profile.password');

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


        // =================================================
        // TICKET / PENGADUAN
        // =================================================

        Route::resource('tickets', TicketController::class)
            ->only(['index', 'create', 'store', 'show']);


        // =================================================
        // TICKET BOOKING
        // =================================================

        Route::get('/ticket-bookings', [TicketBookingController::class, 'index'])
            ->name('ticket-bookings.index');

        Route::get('/ticket-bookings/create/{session}', [TicketBookingController::class, 'create'])
            ->name('ticket-bookings.create');

        Route::post('/ticket-bookings', [TicketBookingController::class, 'store'])
            ->name('ticket-bookings.store');

        Route::get('/ticket-bookings/{booking}', [TicketBookingController::class, 'show'])
            ->name('ticket-bookings.show');

        Route::get('/ticket-bookings/history', [TicketBookingController::class, 'history'])
            ->name('ticket-bookings.history');


        // =================================================
        // INFORMASI LAHAN
        // =================================================

        Route::resource('lands', LandController::class)
            ->only(['index', 'show']);


        // =================================================
        // PENYEWAAN
        // =================================================

        Route::resource('rentals', RentalController::class)
            ->only(['index', 'create', 'store', 'show']);


        // =================================================
        // PEMBAYARAN
        // =================================================

        Route::resource('payments', PaymentController::class)
            ->only(['index', 'create', 'store', 'show']);


        // =================================================
        // E-TICKET
        // =================================================

        Route::resource('etickets', ETicketController::class)
            ->only(['index', 'show']);


        // =================================================
        // TENANT PROFILE
        // =================================================

        Route::get('/profile', [TenantProfileController::class, 'index'])
            ->name('profile.index');

        Route::get('/profile/edit', [TenantProfileController::class, 'edit'])
            ->name('profile.edit');

        Route::put('/profile', [TenantProfileController::class, 'update'])
            ->name('profile.update');

        Route::put('/profile/password', [TenantProfileController::class, 'updatePassword'])
            ->name('profile.password');

    });