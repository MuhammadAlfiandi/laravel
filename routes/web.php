<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');

// Fallback agar route('login') di navbar tidak error saat starter kit auth belum dipasang.
// Hapus/override ini setelah memasang Breeze/Jetstream/Fortify.
Route::get('/login', function () {
    return redirect()->route('home');
})->name('login');
