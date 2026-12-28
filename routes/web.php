<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SnackController;
use App\Http\Controllers\SugarLogController;
use App\Http\Controllers\Admin\AdminSnackController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminUserController;
use Illuminate\Support\Facades\Route;

// Redirect root to dashboard or login
Route::get('/', function () {
    return auth()->check() ? redirect()->route('dashboard') : redirect()->route('login');
});

// Auth routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Authenticated user routes
Route::middleware('auth')->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile & Setup
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/setup', [ProfileController::class, 'setup'])->name('profile.setup');
    Route::post('/setup', [ProfileController::class, 'saveSetup'])->name('profile.setup.save');

    // Snack Search
    Route::get('/snacks', [SnackController::class, 'index'])->name('snacks.index');
    Route::get('/snacks/search', [SnackController::class, 'search'])->name('snacks.search');
    Route::get('/snacks/{snack}', [SnackController::class, 'show'])->name('snacks.show');

    // Sugar Log
    Route::get('/logs', [SugarLogController::class, 'index'])->name('logs.index');
    Route::post('/logs', [SugarLogController::class, 'store'])->name('logs.store');
    Route::delete('/logs/{log}', [SugarLogController::class, 'destroy'])->name('logs.destroy');
    Route::get('/logs/history', [SugarLogController::class, 'history'])->name('logs.history');
    Route::get('/logs/analytics', [SugarLogController::class, 'analytics'])->name('logs.analytics');
    Route::get('/logs/api/weekly', [SugarLogController::class, 'weeklyData'])->name('logs.weekly');

    // Admin routes
    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::resource('snacks', AdminSnackController::class);
        Route::post('snacks/import', [AdminSnackController::class, 'import'])->name('snacks.import');
        Route::resource('users', AdminUserController::class)->except(['show']);
    });
});
