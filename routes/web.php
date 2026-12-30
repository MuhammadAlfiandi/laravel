<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PracticeSiteController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');

// Auth (Admin)
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.attempt');
});

Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth')->name('logout');

// Admin
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Lahan Praktik (CRUD)
    Route::get('/practice-sites/create', [PracticeSiteController::class, 'create'])->name('practice-sites.create');
    Route::post('/practice-sites', [PracticeSiteController::class, 'store'])->name('practice-sites.store');
    Route::get('/practice-sites/{practiceSite}/edit', [PracticeSiteController::class, 'edit'])->name('practice-sites.edit');
    Route::put('/practice-sites/{practiceSite}', [PracticeSiteController::class, 'update'])->name('practice-sites.update');
    Route::delete('/practice-sites/{practiceSite}', [PracticeSiteController::class, 'destroy'])->name('practice-sites.destroy');
});
