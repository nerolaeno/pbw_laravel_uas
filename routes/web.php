<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\BeritaController;

Route::get('/', [BeritaController::class, 'home'])->name('home');
Route::get('/berita', [BeritaController::class, 'publicIndex'])->name('berita.public');
Route::get('/berita/{berita}', [BeritaController::class, 'show'])->name('berita.show');

Route::get('/admin/login', [AdminAuthController::class, 'create'])->name('login');

Route::middleware('guest')->group(function () {
    Route::post('/admin/login', [AdminAuthController::class, 'store'])->name('admin.login.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/admin/logout', [AdminAuthController::class, 'destroy'])->name('admin.logout');

    Route::get('/admin', function () {
        return redirect()->route('berita.index');
    })->name('admin.home');

    Route::get('/admin/berita', [BeritaController::class, 'index'])->name('berita.index');
    Route::get('/admin/berita/create', [BeritaController::class, 'create'])->name('berita.create');
    Route::post('/admin/berita', [BeritaController::class, 'store'])->name('berita.store');
    Route::get('/admin/berita/{berita}/edit', [BeritaController::class, 'edit'])->name('berita.edit');
    Route::put('/admin/berita/{berita}', [BeritaController::class, 'update'])->name('berita.update');
    Route::delete('/admin/berita/{berita}', [BeritaController::class, 'destroy'])->name('berita.destroy');
});
