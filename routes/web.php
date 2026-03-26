<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\HomeController;
use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Web\CandidateController;
use App\Http\Controllers\Web\AdminController;

// Accueil public
Route::get('/', [HomeController::class, 'index'])->name('home');

// Auth web
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Routes candidat (session)
Route::middleware('auth')->group(function () {
    Route::get('/candidate/dashboard', [CandidateController::class, 'dashboard'])->name('candidate.dashboard');
    Route::get('/candidate/payer-frais', [CandidateController::class, 'showDeclarePaymentForm'])->name('candidate.payer.form');
    Route::post('/candidate/payer-frais', [CandidateController::class, 'storePayment'])->name('candidate.payer.store');
    Route::get('/candidate/completer-enroulement', [CandidateController::class, 'showCompleteEnroulement'])->name('candidate.enroulement.form');
    Route::post('/candidate/completer-enroulement', [CandidateController::class, 'storeCompleteEnroulement'])->name('candidate.enroulement.store');
    Route::get('/candidate/upload-document', [CandidateController::class, 'showUploadForm'])->name('candidate.upload.form');
    Route::post('/candidate/upload-document', [CandidateController::class, 'uploadDocument'])->name('candidate.upload.store');
});

// Admin web
Route::middleware('auth')->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::post('/valider-paiement/{id}', [AdminController::class, 'valider'])->name('admin.valider');
    Route::post('/rejeter-paiement/{id}', [AdminController::class, 'rejeter'])->name('admin.rejeter');
});
