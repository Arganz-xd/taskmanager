<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

// ─── Redirect root ke login ───────────────────────────────────────────────
Route::get('/', function () {
    return redirect()->route('login');
});

// ─── Auth Routes (hanya untuk guest / belum login) ────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisterController::class, 'showForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);

    Route::get('/login', [LoginController::class, 'showForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
});

// ─── Logout ───────────────────────────────────────────────────────────────
Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// ─── Task Routes (hanya untuk yang sudah login) ───────────────────────────
Route::middleware('auth')->group(function () {
    Route::resource('tasks', TaskController::class)->except(['show']);
});
