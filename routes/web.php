<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin;
use App\Http\Controllers\Agent;

/*
|--------------------------------------------------------------------------
| Web Routes - Sistem Informasi Traceability Distribusi Beras
| Perum BULOG Kantor Cabang Parepare
|--------------------------------------------------------------------------
*/

// Halaman Landing Page Utama (Publik)
Route::get('/', function () {
    return view('landing');
})->name('landing');

// Autentikasi
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.attempt');
});
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Panel Admin / Petugas BULOG (Dilindungi RBAC Dinamis berbasis Database)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {
    // Dashboard Admin
    Route::get('/dashboard', [Admin\DashboardController::class, 'index'])
        ->middleware('rbac:admin.dashboard')
        ->name('dashboard');

    // Data Agen / Toko Resmi
    Route::middleware('rbac:admin.agen')->group(function () {
        Route::resource('agents', Admin\AgentController::class);
    });

    // Data Beras / Batch
    Route::middleware('rbac:admin.batch')->group(function () {
        Route::resource('batches', Admin\RiceBatchController::class);
        Route::post('/batches/{id}/restock', [Admin\RiceBatchController::class, 'restock'])->name('batches.restock');
    });

    // Verifikasi Pengajuan Kebutuhan Beras
    Route::middleware('rbac:admin.pengajuan')->group(function () {
        Route::get('/applications', [Admin\RiceApplicationController::class, 'index'])->name('applications.index');
        Route::get('/applications/{id}', [Admin\RiceApplicationController::class, 'show'])->name('applications.show');
        Route::post('/applications/{id}/verify', [Admin\RiceApplicationController::class, 'verify'])->name('applications.verify');
        Route::post('/applications/{id}/reject', [Admin\RiceApplicationController::class, 'reject'])->name('applications.reject');
    });

    // SPK: Peringkat Agen ROC
    Route::get('/spk/roc', [Admin\RocMooraController::class, 'roc'])
        ->middleware('rbac:admin.spk_roc')
        ->name('spk.roc');
    Route::post('/spk/criteria/rank', [Admin\RocMooraController::class, 'updateCriteriaOrder'])
        ->middleware('rbac:admin.spk_roc')
        ->name('spk.criteria.rank');

    // SPK: Rekomendasi Kuota MOORA
    Route::get('/spk/moora', [Admin\RocMooraController::class, 'moora'])
        ->middleware('rbac:admin.spk_moora')
        ->name('spk.moora');
    Route::post('/spk/calculate', [Admin\RocMooraController::class, 'calculate'])
        ->middleware('rbac:admin.spk_roc|admin.spk_moora|admin.spk_detail')
        ->name('spk.calculate');
    Route::post('/spk/quota/approve', [Admin\RocMooraController::class, 'approveQuota'])
        ->middleware('rbac:admin.spk_moora')
        ->name('spk.quota.approve');

    // SPK: Transparansi Detail Rumus & Perhitungan ROC-MOORA
    Route::get('/spk/detail-perhitungan', [Admin\RocMooraController::class, 'detail'])
        ->middleware('rbac:admin.spk_detail')
        ->name('spk.detail');

    // Realisasi Distribusi Beras
    Route::middleware('rbac:admin.distribusi')->group(function () {
        Route::resource('distributions', Admin\DistributionController::class);
        Route::post('/distributions/{id}/status', [Admin\DistributionController::class, 'updateStatus'])->name('distributions.status');
        Route::get('/distributions/{id}/surat-jalan-pdf', [Admin\DistributionController::class, 'suratJalanPdf'])->name('distributions.surat_jalan_pdf');
    });

    // Traceability Beras & Verifikasi Integritas HMAC-SHA256
    Route::middleware('rbac:admin.traceability')->group(function () {
        Route::get('/traceability', [Admin\TraceabilityController::class, 'index'])->name('traceability.index');
        Route::get('/traceability/{code}', [Admin\TraceabilityController::class, 'track'])->name('traceability.track');
    });

    // Evaluasi CSAT, Pemantauan Dokumentasi Penerimaan & Laporan PDF
    Route::middleware('rbac:admin.csat')->group(function () {
        Route::get('/csat', [Admin\CsatController::class, 'index'])->name('csat.index');
        Route::get('/csat/laporan-pdf', [Admin\CsatController::class, 'exportPdf'])->name('csat.pdf');
        Route::get('/csat/{id}', [Admin\CsatController::class, 'show'])->name('csat.show');
    });

    // Pengaturan Akun & Manajemen Pengguna
    Route::middleware('rbac:admin.pengaturan')->group(function () {
        Route::get('/settings', [Admin\AccountSettingController::class, 'index'])->name('settings.index');
        Route::post('/settings', [Admin\AccountSettingController::class, 'update'])->name('settings.update');
        Route::post('/settings/users', [Admin\AccountSettingController::class, 'storeUser'])->name('settings.users.store');
        Route::post('/settings/users/{id}/toggle-status', [Admin\AccountSettingController::class, 'toggleStatus'])->name('settings.users.toggle');
        Route::post('/settings/users/{id}/reset-password', [Admin\AccountSettingController::class, 'resetPassword'])->name('settings.users.reset');
    });

    // Manajemen Role & Hak Akses (RBAC) + Log Audit Keamanan
    Route::middleware('rbac:admin.rbac')->group(function () {
        Route::get('/rbac', [Admin\RbacController::class, 'index'])->name('rbac.index');
        Route::post('/rbac/matriks', [Admin\RbacController::class, 'updateMatrix'])->name('rbac.matrix.update');
        Route::post('/rbac/toggle-izin', [Admin\RbacController::class, 'togglePermission'])->name('rbac.matrix.toggle');
        Route::post('/rbac/peran/{id}/status', [Admin\RbacController::class, 'toggleRoleStatus'])->name('rbac.role.toggle');
    });
});

/*
|--------------------------------------------------------------------------
| Portal Agen / Toko Resmi (Dilindungi RBAC Dinamis berbasis Database)
|--------------------------------------------------------------------------
*/
Route::prefix('agent')->name('agent.')->middleware(['auth'])->group(function () {
    // Dashboard Agen
    Route::get('/dashboard', [Agent\DashboardController::class, 'index'])
        ->middleware('rbac:agen.dashboard')
        ->name('dashboard');

    // Pengajuan Kebutuhan Beras
    Route::middleware('rbac:agen.pengajuan')->group(function () {
        Route::get('/applications', [Agent\ApplicationController::class, 'index'])->name('applications.index');
        Route::get('/applications/create', [Agent\ApplicationController::class, 'create'])->name('applications.create');
        Route::post('/applications', [Agent\ApplicationController::class, 'store'])->name('applications.store');
        Route::get('/applications/{id}', [Agent\ApplicationController::class, 'show'])->name('applications.show');
    });

    // Kuota & Distribusi Beras
    Route::get('/distribution', [Agent\QuotaDistributionController::class, 'index'])
        ->middleware('rbac:agen.distribusi')
        ->name('distribution.index');

    // Konfirmasi Penerimaan + Dokumentasi Pesanan + CSAT Terpadu (Gaya Shopee)
    Route::middleware('rbac:agen.penerimaan')->group(function () {
        Route::get('/receipts', [Agent\ReceiptController::class, 'index'])->name('receipts.index');
        Route::get('/receipts/{id}', [Agent\ReceiptController::class, 'show'])->name('receipts.show');
        Route::post('/receipts/{id}/confirm', [Agent\ReceiptController::class, 'confirm'])->name('receipts.confirm');
    });

    // Traceability Distribusi Beras (Khusus Data Agen Sendiri)
    Route::middleware('rbac:agen.traceability')->group(function () {
        Route::get('/traceability', [Agent\TraceabilityController::class, 'index'])->name('traceability.index');
        Route::get('/traceability/{code}', [Agent\TraceabilityController::class, 'track'])->name('traceability.track');
    });

    // Riwayat Evaluasi CSAT & Dokumentasi Agen
    Route::middleware('rbac:agen.csat')->group(function () {
        Route::get('/csat/create', [Agent\CsatController::class, 'create'])->name('csat.create');
        Route::post('/csat', [Agent\CsatController::class, 'store'])->name('csat.store');
    });
});
