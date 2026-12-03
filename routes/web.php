<?php

use App\Http\Controllers\Admin\ArticleController;
use App\Http\Controllers\Admin\CompanyProfileController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\ProgramController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\PageController;
use App\Http\Middleware\RoleMiddleware;
use Illuminate\Support\Facades\Route;

// ===== HALAMAN PUBLIK =====
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/profil', [PageController::class, 'profil'])->name('profil');
Route::get('/program', [PageController::class, 'program'])->name('program');
Route::get('/berita', [PageController::class, 'berita'])->name('berita');
Route::get('/berita/{article}', [PageController::class, 'beritaShow'])->name('berita.show');
Route::get('/galeri', [PageController::class, 'galeri'])->name('galeri');

// ===== LOGIN / LOGOUT (manual, session) =====
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLogin'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('login.attempt');
});

Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// ===== ADMIN (wajib login) =====
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {

    // Admin + Editor
    Route::middleware(RoleMiddleware::class . ':admin,editor')->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('/profil', [CompanyProfileController::class, 'edit'])->name('profil.edit');
        Route::put('/profil', [CompanyProfileController::class, 'update'])->name('profil.update');

        Route::get('/articles/pdf', [ArticleController::class, 'pdf'])->name('articles.pdf');

        Route::resource('programs', ProgramController::class)->except(['show', 'destroy']);
        Route::resource('articles', ArticleController::class)->except(['show', 'destroy']);
        Route::resource('galleries', GalleryController::class)->except(['show', 'destroy']);
    });

    // Khusus Admin: hapus data + kelola user
    Route::middleware(RoleMiddleware::class . ':admin')->group(function () {
        Route::delete('/programs/{program}', [ProgramController::class, 'destroy'])->name('programs.destroy');
        Route::delete('/articles/{article}', [ArticleController::class, 'destroy'])->name('articles.destroy');
        Route::delete('/galleries/{gallery}', [GalleryController::class, 'destroy'])->name('galleries.destroy');

        Route::resource('users', UserController::class)->except(['show']);
    });
});
