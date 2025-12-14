<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MashrutController;

// Guest foydalanuvchilar uchun
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login.form');
    Route::post('/login', [AuthController::class, 'login'])->name('login');

    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register.form');
    Route::post('/register', [AuthController::class, 'register'])->name('register');
});

// Auth foydalanuvchilar uchun
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

// Admin dashboard va mashrutlar
Route::middleware(['auth','CheckRole:admin'])->group(function () {
    Route::get('/admin/dashboard', [MashrutController::class,'index'])->name('admin.dashboard');
    Route::get('/admin/mashrutlar/create', [MashrutController::class,'create'])->name('mashrutlar.create');
    Route::post('/admin/mashrutlar', [MashrutController::class,'store'])->name('mashrutlar.store');
    Route::delete('/admin/mashrutlar/{id}', [MashrutController::class,'destroy'])->name('mashrutlar.destroy');
});

// Bosh sahifa: admin bo‘lsa dashboard, aks holda welcome
Route::get('/', [MashrutController::class, 'index'])->name('home');
