<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AlatMedisController;
use App\Http\Controllers\AuthController;

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth.token')->group(function () {
    Route::get('/alat-medis', [AlatMedisController::class, 'index']);
    Route::get('/alat-medis/{id}', [AlatMedisController::class, 'show']);
    Route::put('/alat-medis/{id}', [AlatMedisController::class, 'update']);
    Route::delete('/alat-medis/{id}', [AlatMedisController::class, 'destroy']);
});

// Untuk testing, POST tanpa auth
Route::post('/alat-medis', [AlatMedisController::class, 'store']);
