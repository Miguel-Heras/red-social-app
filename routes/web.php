<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PostController; // 1. Importamos el controlador de publicaciones
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// 2. Modificamos el dashboard para que apunte al PostController
Route::get('/dashboard', [PostController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
