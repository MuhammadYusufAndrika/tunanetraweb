<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MateriController;
use App\Http\Controllers\AudioController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\MateriUploadController;
use App\Http\Controllers\Admin\AudioUploadController;

// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/search', [HomeController::class, 'search'])->name('search');

// Materi Routes
Route::get('/materi', [MateriController::class, 'index'])->name('materi.index');
Route::get('/materi/{materi}', [MateriController::class, 'show'])->name('materi.show');
Route::get('/materi/{materi}/download', [MateriController::class, 'download'])->name('materi.download');

// Audio Routes
Route::get('/audio', [AudioController::class, 'index'])->name('audio.index');
Route::get('/audio/{audio}', [AudioController::class, 'show'])->name('audio.show');
Route::get('/audio/{audio}/download', [AudioController::class, 'download'])->name('audio.download');
Route::get('/audio/{audio}/stream', [AudioController::class, 'stream'])->name('audio.stream');

// Admin Authentication Routes
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminController::class, 'login'])->name('login');
    Route::post('/login', [AdminController::class, 'authenticate'])->name('authenticate');
    Route::post('/logout', [AdminController::class, 'logout'])->name('logout');

    // Protected Admin Routes
    Route::middleware(['auth:admin'])->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

        // Materi Management
        Route::prefix('materi')->name('materi.')->group(function () {
            Route::get('/', [MateriUploadController::class, 'index'])->name('index');
            Route::get('/create', [MateriUploadController::class, 'create'])->name('create');
            Route::post('/', [MateriUploadController::class, 'store'])->name('store');
            Route::get('/{materi}/edit', [MateriUploadController::class, 'edit'])->name('edit');
            Route::put('/{materi}', [MateriUploadController::class, 'update'])->name('update');
            Route::delete('/{materi}', [MateriUploadController::class, 'destroy'])->name('destroy');
        });

        // Audio Management
        Route::prefix('audio')->name('audio.')->group(function () {
            Route::get('/', [AudioUploadController::class, 'index'])->name('index');
            Route::get('/create', [AudioUploadController::class, 'create'])->name('create');
            Route::post('/', [AudioUploadController::class, 'store'])->name('store');
            Route::get('/{audio}/edit', [AudioUploadController::class, 'edit'])->name('edit');
            Route::put('/{audio}', [AudioUploadController::class, 'update'])->name('update');
            Route::delete('/{audio}', [AudioUploadController::class, 'destroy'])->name('destroy');
            Route::patch('/{audio}/toggle-status', [AudioUploadController::class, 'toggleStatus'])->name('toggle-status');
        });
    });
});
