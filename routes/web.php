<?php

use App\Http\Controllers\BusinessController;
use App\Http\Controllers\PublicQueueController;
use Illuminate\Support\Facades\Route;

// Auth routes need to be defined first (from auth.php)
require __DIR__ . '/auth.php';

// Protected business routes - put these BEFORE the catch-all
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
    Route::get('/business/create', [BusinessController::class, 'create'])->name('business.create');
    Route::post('/business', [BusinessController::class, 'store'])->name('business.store');
});

// Public queue routes with specific actions
Route::post('/{business:slug}/take', [PublicQueueController::class, 'take'])->name('queue.take');

// Catch-all route - put this LAST
Route::get('/{business:slug}', [PublicQueueController::class, 'show'])->name('queue.public');