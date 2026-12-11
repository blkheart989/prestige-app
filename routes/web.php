<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepositController;
use App\Http\Controllers\ForexController;
use App\Http\Controllers\InvestmentController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PlanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\WithdrawalController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('dashboard'));

// Guest
Route::get('/login',    [AuthController::class, 'showLogin'])->name('login');
Route::post('/login',   [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register',[AuthController::class, 'register'])->name('register.post');

// Auth user
Route::middleware('user.auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/plans',              [PlanController::class, 'index'])->name('plans.index');
    Route::post('/plans/{id}/buy',    [PlanController::class, 'buy'])->name('plans.buy');

    Route::get('/investments',        [InvestmentController::class, 'index'])->name('investments.index');
    Route::get('/team',               [TeamController::class, 'index'])->name('team.index');
    Route::get('/forex',              [ForexController::class, 'index'])->name('forex.index');

    Route::get('/deposits',           [DepositController::class, 'index'])->name('deposits.index');
    Route::post('/deposits',          [DepositController::class, 'store'])->name('deposits.store');

    Route::get('/withdrawals',        [WithdrawalController::class, 'index'])->name('withdrawals.index');
    Route::post('/withdrawals',       [WithdrawalController::class, 'store'])->name('withdrawals.store');

    Route::get('/profile',            [ProfileController::class, 'index'])->name('profile.index');
    Route::post('/profile/password',  [ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::post('/notifications/read',[NotificationController::class, 'markAllRead'])->name('notifications.read');
});