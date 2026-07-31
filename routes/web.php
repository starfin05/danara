<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\LandingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\InstallmentController;
use App\Http\Controllers\PaymentHistoryController;
use App\Http\Controllers\PaymentSubmissionController;
use App\Http\Controllers\CollectorController;

/*
|--------------------------------------------------------------------------
| Landing
|--------------------------------------------------------------------------
*/

Route::get('/', [LandingController::class, 'index'])
    ->name('landing');

/*
|--------------------------------------------------------------------------
| Authentication
|--------------------------------------------------------------------------
*/

require __DIR__ . '/auth.php';

/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Dashboard
    |--------------------------------------------------------------------------
    */

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | NASABAH
    |--------------------------------------------------------------------------
    */

    Route::get('/loan', [LoanController::class, 'index'])
        ->name('loan.index');

    Route::post('/loan', [LoanController::class, 'store'])
        ->name('loan.store');

    Route::get('/loan/{loan}', [LoanController::class, 'show'])
        ->name('loan.show');

    /*
    |--------------------------------------------------------------------------
    | CICILAN
    |--------------------------------------------------------------------------
    */

    Route::get('/installments', [InstallmentController::class, 'index'])
        ->name('installments.index');

    
    /*
    |--------------------------------------------------------------------------
    | UPLOAD BUKTI PEMBAYARAN
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/payments/{installment}/create',
        [PaymentSubmissionController::class, 'create']
    )->name('payments.create');

    Route::post(
        '/payments/{installment}',
        [PaymentSubmissionController::class, 'store']
    )->name('payments.store');

    /*
    |--------------------------------------------------------------------------
    | RIWAYAT PEMBAYARAN
    |--------------------------------------------------------------------------
    */

    Route::get('/payments', [PaymentHistoryController::class, 'index'])
        ->name('payments.index');

        Route::get(
    '/payments/{payment}',
    [PaymentHistoryController::class, 'show']
)->name('payments.show');

    /*
    |--------------------------------------------------------------------------
    | ADMIN DASHBOARD
    |--------------------------------------------------------------------------
    */

    Route::get('/admin', [AdminController::class, 'index'])
        ->name('admin.dashboard');

    /*
    |--------------------------------------------------------------------------
    | ADMIN - PENGAJUAN PINJAMAN
    |--------------------------------------------------------------------------
    */

    Route::get('/admin/loan/{loan}', [AdminController::class, 'show'])
        ->name('admin.loan.show');

    Route::patch('/admin/loan/{loan}/approve', [AdminController::class, 'approve'])
        ->name('admin.loan.approve');

    Route::patch('/admin/loan/{loan}/reject', [AdminController::class, 'reject'])
        ->name('admin.loan.reject');

    /*
    |--------------------------------------------------------------------------
    | ADMIN - NASABAH
    |--------------------------------------------------------------------------
    */

    Route::get('/admin/users', [AdminController::class, 'users'])
        ->name('admin.users');

    Route::get('/admin/users/{user}', [AdminController::class, 'userDetail'])
        ->name('admin.user.detail');

    /*
    |--------------------------------------------------------------------------
    | ADMIN - COLLECTOR
    |--------------------------------------------------------------------------
    */

    Route::get('/admin/collectors', [AdminController::class, 'collectors'])
        ->name('admin.collectors');

    Route::get('/admin/collectors/create', [AdminController::class, 'createCollector'])
        ->name('admin.collectors.create');

    Route::post('/admin/collectors', [AdminController::class, 'storeCollector'])
        ->name('admin.collectors.store');

    Route::get('/admin/collectors/{collector}/edit', [AdminController::class, 'editCollector'])
        ->name('admin.collectors.edit');

    Route::put('/admin/collectors/{collector}', [AdminController::class, 'updateCollector'])
        ->name('admin.collectors.update');

    /*
/*
|--------------------------------------------------------------------------
| COLLECTOR
|--------------------------------------------------------------------------
*/

/*
|--------------------------------------------------------------------------
| COLLECTOR
|--------------------------------------------------------------------------
*/

Route::prefix('collector')
    ->middleware(['auth', 'role:collector'])
    ->group(function () {

        /*
        |--------------------------------------------------------------------------
        | Dashboard
        |--------------------------------------------------------------------------
        */

        Route::get('/', [CollectorController::class, 'index'])
            ->name('collector.dashboard');

        /*
        |--------------------------------------------------------------------------
        | Nasabah Saya
        |--------------------------------------------------------------------------
        */

        Route::get('/customers', [CollectorController::class, 'customers'])
            ->name('collector.customers');

        /*
        |--------------------------------------------------------------------------
        | Penagihan Hari Ini
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/collection/today',
            [CollectorController::class, 'todayCollections']
        )->name('collector.collection.today');

        /*
        |--------------------------------------------------------------------------
        | Riwayat Penagihan
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/collection/history',
            [CollectorController::class, 'collectionHistory']
        )->name('collector.collection.history');

        /*
        |--------------------------------------------------------------------------
        | Detail Pinjaman
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/loan/{loan}',
            [CollectorController::class, 'showLoan']
        )->name('collector.loan.show');

        /*
        |--------------------------------------------------------------------------
        | Tandai Sudah Ditagih
        |--------------------------------------------------------------------------
        */

        Route::patch(
            '/installments/{installment}/visited',
            [CollectorController::class, 'markVisited']
        )->name('collector.installment.visited');

        /*
        |--------------------------------------------------------------------------
        | Pembayaran Masuk
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/payments',
            [CollectorController::class, 'payments']
        )->name('collector.payments');

        Route::get(
            '/payments/{payment}',
            [CollectorController::class, 'paymentDetail']
        )->name('collector.payment.detail');

        Route::patch(
            '/payments/{payment}/verify',
            [CollectorController::class, 'verifyPayment']
        )->name('collector.payment.verify');

        Route::patch(
            '/payments/{payment}/reject',
            [CollectorController::class, 'rejectPayment']
        )->name('collector.payment.reject');

    });
   /*
|--------------------------------------------------------------------------
| PROFILE
|--------------------------------------------------------------------------
*/

Route::get('/profile', function () {

    $role = auth()->user()->role;

    if ($role === 'admin') {

        return view('admin.profile');

    }

    if ($role === 'collector') {

        return view('collector.profile');

    }

    return view('dashboard.profile');

})->name('profile.edit');

    /*
|--------------------------------------------------------------------------
| ADMIN - JADWAL PENAGIHAN
|--------------------------------------------------------------------------
*/

Route::get(
    '/admin/collection-schedule',
    [AdminController::class, 'collectionSchedule']
)->name('admin.collection.schedule');

/*
|--------------------------------------------------------------------------
| ADMIN - LAPORAN
|--------------------------------------------------------------------------
*/

Route::get(
    '/admin/reports',
    [AdminController::class, 'reports']
)->name('admin.reports');

    /*
/*
|--------------------------------------------------------------------------
| ADMIN - PEMBAYARAN
|--------------------------------------------------------------------------
*/

Route::get(
    '/admin/payments',
    [AdminController::class, 'payments']
)->name('admin.payments');

Route::get(
    '/admin/payments/{payment}',
    [AdminController::class, 'paymentDetail']
)->name('admin.payments.detail');

Route::patch(
    '/admin/payments/{payment}/verify',
    [AdminController::class, 'verifyPayment']
)->name('admin.payments.verify');

Route::patch(
    '/admin/payments/{payment}/reject',
    [AdminController::class, 'rejectPayment']
)->name('admin.payments.reject');


});