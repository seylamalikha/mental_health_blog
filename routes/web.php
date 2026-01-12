<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ArticleController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Halaman Depan (Publik) - Semua orang bisa akses
Route::get('/', [ArticleController::class, 'index'])->name('home');

// Grup Rute untuk Admin / User yang sudah Login
Route::middleware('auth')->group(function () {

    // 1. Dashboard Admin
    Route::get('/dashboard', [ArticleController::class, 'dashboard'])->name('dashboard');

    // 2. CRUD Artikel
    Route::resource('articles', ArticleController::class)->except(['index', 'show']);

    // 3. Rute Profil (Bawaan Laravel Breeze - INI YANG HILANG SEBELUMNYA)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
