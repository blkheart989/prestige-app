<?php

use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\DepositController as AdminDepositController;
use App\Http\Controllers\Admin\ForexController as AdminForexController;
use App\Http\Controllers\Admin\PlanController as AdminPlanController;
use App\Http\Controllers\Admin\RoiController as AdminRoiController;
use App\Http\Controllers\Admin\SettingsController as AdminSettingsController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\WithdrawalController as AdminWithdrawalController;
use Illuminate\Support\Facades\Route;

// Guest
Route::get('/login',  [AdminAuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AdminAuthController::class, 'login'])->name('login.post');

// Auth admin
Route::middleware('admin.auth')->group(function () {
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::get('/roi',         [AdminRoiController::class, 'index'])->name('roi.index');
    Route::post('/roi/credit', [AdminRoiController::class, 'credit'])->name('roi.credit');

    Route::get('/deposits',                  [AdminDepositController::class, 'index'])->name('deposits.index');
    Route::post('/deposits/{id}/approve',    [AdminDepositController::class, 'approve'])->name('deposits.approve');
    Route::post('/deposits/{id}/reject',     [AdminDepositController::class, 'reject'])->name('deposits.reject');

    Route::get('/withdrawals',                 [AdminWithdrawalController::class, 'index'])->name('withdrawals.index');
    Route::post('/withdrawals/{id}/approve',   [AdminWithdrawalController::class, 'approve'])->name('withdrawals.approve');
    Route::post('/withdrawals/{id}/reject',    [AdminWithdrawalController::class, 'reject'])->name('withdrawals.reject');

    Route::get('/plans',        [AdminPlanController::class, 'index'])->name('plans.index');
    Route::post('/plans/{id}',  [AdminPlanController::class, 'update'])->name('plans.update');

    Route::get('/settings',  [AdminSettingsController::class, 'index'])->name('settings.index');
    Route::post('/settings', [AdminSettingsController::class, 'update'])->name('settings.update');

    Route::get('/users',               [AdminUserController::class, 'index'])->name('users.index');
    Route::get('/users/{id}',          [AdminUserController::class, 'show'])->name('users.show');
    Route::post('/users/{id}/balance', [AdminUserController::class, 'adjustBalance'])->name('users.balance');
    Route::post('/users/{id}/status',  [AdminUserController::class, 'setStatus'])->name('users.status');

    Route::get('/forex',              [AdminForexController::class, 'index'])->name('forex.index');
    Route::post('/forex',             [AdminForexController::class, 'store'])->name('forex.store');
    Route::post('/forex/{id}/delete', [AdminForexController::class, 'destroy'])->name('forex.delete');
});