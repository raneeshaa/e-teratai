<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\MidtransWebhookController;

// Admin Controllers
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\TransactionController;
use App\Http\Controllers\Admin\FinanceController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\ProfileController as AdminProfileController;
use App\Http\Controllers\Admin\RentalController as AdminRentalController;
use App\Http\Controllers\Admin\TicketSessionController;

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

Route::post(
    '/midtrans/notification',
    [MidtransWebhookController::class, 'handle']
)->name('midtrans.notification');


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

        // DASHBOARD
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])
            ->name('dashboard');


        // =================================================
        // MANAJEMEN PENYEWAAN
        // =================================================

        Route::get('/rentals', [AdminRentalController::class, 'index'])
            ->name('rentals.index');

        Route::get('/rentals/{rental}', [AdminRentalController::class, 'show'])
            ->name('rentals.show');

        Route::patch('/rentals/{rental}/verify', [AdminRentalController::class, 'verify'])
            ->name('rentals.verify');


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

        // Halaman pilihan ekspor laporan
        Route::get('/reports/export', [ReportController::class, 'exportPage'])
            ->name('reports.export');

        // Proses download laporan
        Route::get('/reports/export/download', [ReportController::class, 'exportDownload'])
            ->name('reports.export.download');


        // =================================================
        // MANAJEMEN JADWAL KUNJUNGAN
        // =================================================

        Route::resource('ticket-sessions', TicketSessionController::class)
            ->except(['show'])
            ->parameters(['ticket-sessions' => 'session']);

        Route::patch(
            '/ticket-sessions/{session}/toggle',
            [TicketSessionController::class, 'toggle']
        )->name('ticket-sessions.toggle');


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

        Route::get('/', function () {
            return redirect()->route('tenant.dashboard');
        })->name('home');


        // DASHBOARD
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

        Route::get('/ticket-bookings/history', [TicketBookingController::class, 'history'])
            ->name('ticket-bookings.history');

        Route::get('/ticket-bookings/{booking}', [TicketBookingController::class, 'show'])
            ->name('ticket-bookings.show');

        Route::post('/ticket-bookings/{booking}/pay', [TicketBookingController::class, 'pay'])
            ->name('ticket-bookings.pay');


        // =================================================
        // INFORMASI LAHAN
        // =================================================

        Route::resource('lands', LandController::class)
            ->only(['index', 'show']);


        // =================================================
        // PENYEWAAN
        // =================================================

        Route::get('/rentals', [RentalController::class, 'index'])
            ->name('rentals.index');

        Route::get('/rentals/create', [RentalController::class, 'create'])
            ->name('rentals.create');

        Route::post('/rentals', [RentalController::class, 'store'])
            ->name('rentals.store');

        Route::get('/rentals/{rental}/documents', [RentalController::class, 'documents'])
            ->name('rentals.documents');

        Route::post('/rentals/{rental}/documents', [RentalController::class, 'storeDocuments'])
            ->name('rentals.documents.store');

        Route::get('/rentals/{rental}/review', [RentalController::class, 'review'])
            ->name('rentals.review');

        Route::get('/rentals/{rental}/confirmation', [RentalController::class, 'confirmation'])
            ->name('rentals.confirmation');

        Route::post('/rentals/{rental}/submit', [RentalController::class, 'submit'])
            ->name('rentals.submit');

        Route::get('/rentals/{rental}/success', [RentalController::class, 'success'])
            ->name('rentals.success');

        Route::get('/rentals/{rental}', [RentalController::class, 'show'])
            ->name('rentals.show');


        // =================================================
        // PEMBAYARAN
        // =================================================

        Route::get('/payments', [PaymentController::class, 'index'])
            ->name('payments.index');

        Route::get('/rentals/{rental}/payment', [PaymentController::class, 'create'])
            ->name('payments.create');

        Route::post('/payments', [PaymentController::class, 'store'])
            ->name('payments.store');

        Route::get('/payments/{payment}', [PaymentController::class, 'show'])
            ->name('payments.show');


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