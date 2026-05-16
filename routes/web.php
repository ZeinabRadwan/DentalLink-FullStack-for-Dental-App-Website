<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use Illuminate\Support\Facades\Route;

// Auth (shared: store + admin redirect by role)
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

// Public store (e-commerce front-end)
Route::middleware('web')->group(base_path('routes/store.php'));

/*
|--------------------------------------------------------------------------
| Admin Dashboard (DentalLink) - Blade, session auth
|--------------------------------------------------------------------------
*/
Route::middleware(['web', 'auth'])
    ->prefix('admin')
    ->name('admin.')
    ->group(base_path('routes/admin.php'));
