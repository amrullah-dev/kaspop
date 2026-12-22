<?php

declare(strict_types=1);

use App\Http\Controllers\BudgetController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RecapController;
use App\Http\Controllers\RecapDownloadController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

Route::get('/', DashboardController::class)->name('dashboard');
Route::get('/recap', RecapController::class)->name('recap');
Route::get('/recap/download', RecapDownloadController::class)->name('recap.download');
Route::resource('transactions', TransactionController::class)->only(['store', 'update', 'destroy']);
Route::get('/settings', SettingsController::class)->name('settings');
Route::resource('categories', CategoryController::class)->only(['store', 'update', 'destroy']);
Route::put('/categories/{category}/restore', [CategoryController::class, 'restore'])->name('categories.restore');
Route::put('/budget', BudgetController::class)->name('budget.update');
