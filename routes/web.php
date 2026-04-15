<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ScholarFormController;

Route::get('/', [ScholarFormController::class, 'index'])->name('scholar.form');
Route::post('/submit', [ScholarFormController::class, 'store'])->name('scholar.submit');
Route::get('/success/{id}', [ScholarFormController::class, 'success'])->name('scholar.success');
Route::get('/preview/{application}', [ScholarFormController::class, 'preview'])->name('scholar.preview');
Route::get('/preview/{application}/pdf', [ScholarFormController::class, 'downloadPdf'])->name('scholar.preview.pdf');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
    Route::get('/auth/google/redirect', [AuthController::class, 'redirectToGoogle'])->name('auth.google.redirect');
    Route::get('/auth/google/callback', [AuthController::class, 'handleGoogleCallback'])->name('auth.google.callback');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/super-admin/dashboard', [DashboardController::class, 'superAdmin'])
        ->middleware('role:super_admin')
        ->name('super-admin.dashboard');
    Route::get('/super-admin/logins', [DashboardController::class, 'superAdminLogins'])
        ->middleware('role:super_admin')
        ->name('super-admin.logins');
    Route::patch('/super-admin/users/{user}', [DashboardController::class, 'updateUser'])
        ->middleware('role:super_admin')
        ->name('super-admin.users.update');
    Route::get('/admin/dashboard', [DashboardController::class, 'admin'])
        ->middleware('role:admin')
        ->name('admin.dashboard');
    Route::patch('/admin/applications/{application}', [DashboardController::class, 'updateApplication'])
        ->middleware('role:admin')
        ->name('admin.applications.update');
});
