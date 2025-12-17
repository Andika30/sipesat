<?php

use App\Http\Controllers\Api\AuthApiController;
use App\Http\Controllers\Api\LaporanApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/registrasi', [AuthApiController::class, 'registrasi']);
Route::post('/login', [AuthApiController::class, 'login']);

Route::middleware('auth:api')->group(function () {
    Route::post('/logout', [AuthApiController::class, 'logout']);
    ROute::post('/kirim-laporan', [LaporanApiController::class, 'store']);

    ROute::get('/get-dashboard', [LaporanApiController::class, 'getDashboard']);
    ROute::get('/riwayat', [LaporanApiController::class, 'riwayat']);
    ROute::get('/riwayat/detail/{id}', [LaporanApiController::class, 'detail']);
});
