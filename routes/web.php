<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\ExpenseGroupController;
use App\Http\Controllers\GroupMemberController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SettlementController;

Route::get('/', [DashboardController::class, 'landing'])->name('landing');

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    
    // Registration OTP Verification
    Route::get('/register/verify', [AuthController::class, 'showVerifyOtp'])->name('register.verify');
    Route::post('/register/verify', [AuthController::class, 'verifyOtp']);
    Route::post('/register/resend-otp', [AuthController::class, 'resendRegistrationOtp'])->name('register.resend_otp');

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    // Forgot Password OTP
    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendForgotPasswordOtp'])->name('password.email');
    Route::get('/reset-password', [AuthController::class, 'showResetPassword'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::resource('groups', ExpenseGroupController::class);
    Route::post('/groups/{group}/members', [GroupMemberController::class, 'store'])->name('groups.members.store');
    Route::delete('/groups/{group}/members/{user}', [GroupMemberController::class, 'destroy'])->name('groups.members.destroy');

    Route::resource('groups.expenses', ExpenseController::class)->except(['index', 'show']);
    Route::post('/groups/{group}/settlements', [SettlementController::class, 'store'])->name('groups.settlements.store');
    Route::get('/groups/{group}/settlements/create', [SettlementController::class, 'create'])->name('groups.settlements.create');
    Route::get('/groups/{group}/settlements/pay', [SettlementController::class, 'pay'])->name('groups.settlements.pay');
    Route::get('/groups/{group}/activity', [ActivityLogController::class, 'index'])->name('groups.activity');
});
