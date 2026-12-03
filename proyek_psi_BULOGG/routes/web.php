<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin;
use App\Http\Controllers\Agent;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Rice Distribution Traceability Information System - Perum BULOG Parepare
| Developed with Laravel MVC Architecture and Role-Based Access Control.
|
*/

// Root URL redirects to login or active role dashboard
Route::get('/', function () {
    if (auth()->check()) {
        return auth()->user()->isAdmin() 
            ? redirect()->route('admin.dashboard')
            : redirect()->route('agent.dashboard');
    }
    return redirect()->route('login');
});

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.attempt');
});
Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

/*
|--------------------------------------------------------------------------
| Admin / Petugas BULOG Routes
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [Admin\DashboardController::class, 'index'])->name('dashboard');

    // Data Agen / Toko Resmi
    Route::resource('agents', Admin\AgentController::class);

    // Data Beras / Batch
    Route::resource('batches', Admin\RiceBatchController::class);

    // Pengajuan Kebutuhan Beras
    Route::get('/applications', [Admin\RiceApplicationController::class, 'index'])->name('applications.index');
    Route::get('/applications/{id}', [Admin\RiceApplicationController::class, 'show'])->name('applications.show');
    Route::post('/applications/{id}/verify', [Admin\RiceApplicationController::class, 'verify'])->name('applications.verify');
    Route::post('/applications/{id}/reject', [Admin\RiceApplicationController::class, 'reject'])->name('applications.reject');

    // SPK: ROC Prioritas Agen & MOORA Rekomendasi Kuota
    Route::get('/spk/roc', [Admin\RocMooraController::class, 'roc'])->name('spk.roc');
    Route::get('/spk/moora', [Admin\RocMooraController::class, 'moora'])->name('spk.moora');
    Route::post('/spk/calculate', [Admin\RocMooraController::class, 'calculate'])->name('spk.calculate');
    Route::post('/spk/criteria/rank', [Admin\RocMooraController::class, 'updateCriteriaOrder'])->name('spk.criteria.rank');
    Route::post('/spk/quota/approve', [Admin\RocMooraController::class, 'approveQuota'])->name('spk.quota.approve');

    // Realisasi Distribusi Beras
    Route::resource('distributions', Admin\DistributionController::class);
    Route::post('/distributions/{id}/status', [Admin\DistributionController::class, 'updateStatus'])->name('distributions.status');

    // Traceability Beras & Verifikasi Integritas HMAC
    Route::get('/traceability', [Admin\TraceabilityController::class, 'index'])->name('traceability.index');
    Route::get('/traceability/{code}', [Admin\TraceabilityController::class, 'track'])->name('traceability.track');

    // Evaluasi CSAT
    Route::get('/csat', [Admin\CsatController::class, 'index'])->name('csat.index');
    Route::get('/csat/{id}', [Admin\CsatController::class, 'show'])->name('csat.show');

    // Pengaturan Akun & Manajemen User
    Route::get('/settings', [Admin\AccountSettingController::class, 'index'])->name('settings.index');
    Route::post('/settings', [Admin\AccountSettingController::class, 'update'])->name('settings.update');
    Route::post('/settings/users', [Admin\AccountSettingController::class, 'storeUser'])->name('settings.users.store');
    Route::post('/settings/users/{id}/toggle-status', [Admin\AccountSettingController::class, 'toggleStatus'])->name('settings.users.toggle');
    Route::post('/settings/users/{id}/reset-password', [Admin\AccountSettingController::class, 'resetPassword'])->name('settings.users.reset');
});

/*
|--------------------------------------------------------------------------
| Agen / Toko Resmi Routes
|--------------------------------------------------------------------------
*/
Route::prefix('agent')->name('agent.')->middleware(['auth', 'role:agent'])->group(function () {
    // Dashboard Agen
    Route::get('/dashboard', [Agent\DashboardController::class, 'index'])->name('dashboard');

    // Pengajuan Kebutuhan Beras
    Route::get('/applications', [Agent\ApplicationController::class, 'index'])->name('applications.index');
    Route::get('/applications/create', [Agent\ApplicationController::class, 'create'])->name('applications.create');
    Route::post('/applications', [Agent\ApplicationController::class, 'store'])->name('applications.store');
    Route::get('/applications/{id}', [Agent\ApplicationController::class, 'show'])->name('applications.show');

    // Kuota & Distribusi Beras
    Route::get('/distribution', [Agent\QuotaDistributionController::class, 'index'])->name('distribution.index');

    // Konfirmasi Penerimaan Beras
    Route::get('/receipts', [Agent\ReceiptController::class, 'index'])->name('receipts.index');
    Route::get('/receipts/{id}', [Agent\ReceiptController::class, 'show'])->name('receipts.show');
    Route::post('/receipts/{id}/confirm', [Agent\ReceiptController::class, 'confirm'])->name('receipts.confirm');

    // Traceability Distribusi Beras (Data Agen Sendiri)
    Route::get('/traceability', [Agent\TraceabilityController::class, 'index'])->name('traceability.index');
    Route::get('/traceability/{code}', [Agent\TraceabilityController::class, 'track'])->name('traceability.track');

    // Evaluasi CSAT Layanan
    Route::get('/csat/create', [Agent\CsatController::class, 'create'])->name('csat.create');
    Route::post('/csat', [Agent\CsatController::class, 'store'])->name('csat.store');
});
