<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AlatMedisController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    $alatMedis = \App\Models\AlatMedis::all();
    return view('dashboard', compact('alatMedis'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware('auth')->group(function () {
    Route::get('/alat-medis', [AlatMedisController::class, 'webIndex'])->name('alat-medis.index');
    Route::get('/alat-medis/create', [AlatMedisController::class, 'webCreate'])->name('alat-medis.create');
    Route::post('/alat-medis', [AlatMedisController::class, 'webStore'])->name('alat-medis.store');
    Route::get('/alat-medis/{id}/edit', [AlatMedisController::class, 'webEdit'])->name('alat-medis.edit');
    Route::put('/alat-medis/{id}', [AlatMedisController::class, 'webUpdate'])->name('alat-medis.update');
    Route::delete('/alat-medis/{id}', [AlatMedisController::class, 'webDestroy'])->name('alat-medis.destroy');
});

require __DIR__.'/auth.php';
