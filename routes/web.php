
<?php

use Illuminate\Support\Facades\Route;

// Authentication Controller
use App\Http\Controllers\AuthController;

// Admin Controllers
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\TransactionController;
use App\Http\Controllers\Admin\FinanceController;

// Tenant Controllers
use App\Http\Controllers\Tenant\TicketController;
use App\Http\Controllers\Tenant\LandController;
use App\Http\Controllers\Tenant\RentalController;
use App\Http\Controllers\Tenant\PaymentController;
use App\Http\Controllers\Tenant\ETicketController;
use App\Http\Controllers\Tenant\ProfileController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
})->name('home');

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        // Manajemen Transaksi
        Route::get('/transactions', [TransactionController::class, 'index'])
            ->name('transactions.index');

        Route::get('/transactions/{id}', [TransactionController::class, 'show'])
            ->name('transactions.show');

        // Manajemen Keuangan
        Route::get('/finance', [FinanceController::class, 'index'])
            ->name('finance.index');

        Route::get('/finance/{id}', [FinanceController::class, 'show'])
            ->name('finance.show');
    });

/*
|--------------------------------------------------------------------------
| Tenant Routes
|--------------------------------------------------------------------------
*/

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
