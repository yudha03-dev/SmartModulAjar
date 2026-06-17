<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PengawasController;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
});

require __DIR__.'/auth.php';

use App\Http\Controllers\EvaluasiController;

Route::get('/evaluasi', [EvaluasiController::class, 'index']);
Route::post('/evaluasi', [EvaluasiController::class, 'store']);

Route::get('/evaluasi/pdf/{id}', [EvaluasiController::class, 'exportPdf']);

Route::get('/riwayat', [EvaluasiController::class, 'riwayat']);
Route::delete('/riwayat/{id}', [EvaluasiController::class, 'destroy']);

// upload guru
Route::get('/upload-modul', [PengawasController::class, 'upload'])
    ->middleware('auth');

Route::post('/upload-modul', [PengawasController::class, 'store'])
    ->middleware('auth');

// halaman pengawas
Route::get('/pengawas', [PengawasController::class, 'index'])
    ->middleware('auth');

    Route::post('/pengawas/update/{id}',
    [PengawasController::class, 'updateStatus']);

use App\Http\Controllers\ModulController;

Route::get('/modul-saya',
    [ModulController::class, 'index']);

Route::get('/modul/edit/{id}',
    [ModulController::class, 'edit']);

Route::post('/modul/update/{id}',
    [ModulController::class, 'update']);

Route::delete('/modul/delete/{id}',
    [ModulController::class, 'destroy']);