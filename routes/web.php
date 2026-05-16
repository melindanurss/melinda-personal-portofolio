<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PortofolioController;

Route::get('/', [PortofolioController::class, 'index'])->name('home');
Route::get('/download-cv', [PortofolioController::class, 'downloadCV'])->name('download.cv');

// Fallback route
Route::fallback(function () {
    return redirect('/');
});