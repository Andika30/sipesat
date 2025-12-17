<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LaporanController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', [AuthController::class, 'index'])->middleware('guest')->name('login');
Route::post('/auth-login', [AuthController::class, 'authLogin'])->middleware('guest')->name('auth.login');

Route::prefix('admin')->middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::prefix('dashboard')->controller(DashboardController::class)->group(function () {
        Route::get('/', 'index')->name('dashboard');
    });
    Route::prefix('Laporan')->controller(LaporanController::class)->group(function () {
        Route::get('/', 'index')->name('laporan');
        Route::get('/{id}/status/{status}', [LaporanController::class, 'updateStatus'])
            ->name('laporan.updateStatus');
    });
});
