<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AuthorityDashboardController;
use App\Http\Controllers\PublicPortalController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\TrackingController;
use Illuminate\Support\Facades\Route;

// Public Transparency Portal, Live Threat Checker & Open Threat Feed API
Route::get('/', [PublicPortalController::class, 'index'])->name('home');
Route::get('/edukasi', [PublicPortalController::class, 'education'])->name('education');
Route::get('/api/check', [PublicPortalController::class, 'check'])
    ->middleware('throttle:threat-checker')
    ->name('checker.search');
Route::get('/api/v1/public-threats', [PublicPortalController::class, 'publicThreatFeed'])
    ->middleware('throttle:threat-checker')
    ->name('api.public-threats');

// Anonymous 3-Step Crowdsourced Reporting Wizard
Route::get('/lapor', [ReportController::class, 'create'])->name('reports.create');
Route::post('/api/evidence/inspect', [ReportController::class, 'inspectEvidence'])
    ->middleware('throttle:threat-checker')
    ->name('reports.inspect-evidence');
Route::post('/lapor', [ReportController::class, 'store'])
    ->middleware('throttle:report-submissions')
    ->name('reports.store');
Route::get('/lapor/sukses/{token}', [ReportController::class, 'success'])->name('reports.success');

// Anonymous Case Tracking & Official Public Resolution Document Download
Route::get('/lacak', [TrackingController::class, 'index'])->name('tracking.index');
Route::get('/lacak/surat-keterangan/{token}', [TrackingController::class, 'resolutionCertificate'])
    ->name('tracking.certificate');
Route::get('/lacak/dokumen/{document}/unduh', [TrackingController::class, 'downloadPublicDocument'])
    ->name('tracking.documents.download');

// Verifier & Authority Officer Authentication (Standard, 1-Click Evaluation & Social SSO Demo)
Route::get('/petugas/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/petugas/login', [AuthController::class, 'login'])->name('login.store');
Route::post('/petugas/akses-cepat', [AuthController::class, 'quickLogin'])->name('login.quick');
Route::match(['get', 'post'], '/petugas/auth/{provider}/redirect', [AuthController::class, 'socialRedirect'])
    ->whereIn('provider', ['google', 'apple'])
    ->name('login.social.redirect');
Route::get('/petugas/auth/{provider}/callback', [AuthController::class, 'socialCallback'])
    ->whereIn('provider', ['google', 'apple'])
    ->name('login.social.callback');
Route::post('/petugas/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Protected Verifier & Law Enforcement / Authority Dashboard + Document Vault
Route::middleware(['auth', 'authority'])
    ->prefix('petugas')
    ->name('authority.')
    ->group(function (): void {
        Route::get('/dashboard', [AuthorityDashboardController::class, 'index'])->name('dashboard');
        Route::post('/ganti-peran', [AuthController::class, 'switchRole'])->name('switch-role');
        Route::get('/laporan/{report}', [AuthorityDashboardController::class, 'show'])->name('reports.show');
        Route::patch('/laporan/{report}/status', [AuthorityDashboardController::class, 'updateStatus'])
            ->name('reports.update-status');
        Route::post('/laporan/{report}/dokumen', [AuthorityDashboardController::class, 'storeDocument'])
            ->name('documents.store');
        Route::get('/dokumen/{document}/preview', [AuthorityDashboardController::class, 'previewDocument'])
            ->name('documents.preview');
        Route::get('/dokumen/{document}/download', [AuthorityDashboardController::class, 'downloadDocument'])
            ->name('documents.download');
        Route::get('/bukti/{evidence}', [AuthorityDashboardController::class, 'showEvidence'])
            ->name('evidences.show');
        Route::get('/dossier', [AuthorityDashboardController::class, 'dossierPdf'])->name('dossier.pdf');
        Route::get('/dossier/csv', [AuthorityDashboardController::class, 'dossierCsv'])->name('dossier.csv');
    });
