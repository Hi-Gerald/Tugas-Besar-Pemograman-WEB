<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SseController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check() ? redirect('/dashboard') : redirect('/login');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/room/{id}', [DashboardController::class, 'showRoom'])->name('room.show');
    Route::post('/room/{id}/update', [DashboardController::class, 'updateRoom'])->name('room.update');
    
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Simple SSE stream to signal data updates (optional)
    Route::get('/sse/consumption', [SseController::class, 'stream'])->name('sse.consumption');
});

require __DIR__.'/auth.php';
