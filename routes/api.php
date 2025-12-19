<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\FormulirController;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\ValidasiDataDiriController;
use App\Http\Controllers\ValidasiFormulirController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\LoginKaryawanController;

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/profile', [ProfileController::class, 'getProfileApi']);
    Route::post('/formulir', [FormulirController::class, 'storeApi']);
    Route::get('/faqs', [FaqController::class, 'index']);

    Route::get('/news', [BeritaController::class, 'index']);
    Route::post('/news', [BeritaController::class, 'store']);
    Route::delete('/news/{id}', [BeritaController::class, 'destroy']);

    Route::get('/faqs', [FaqController::class, 'index']);
    Route::post('/faqs', [FaqController::class, 'store']);
    Route::delete('/faqs/{id}', [FaqController::class, 'destroy']);

    Route::get('/users', [ValidasiDataDiriController::class, 'index']);
    Route::delete('/users/{id}', [ValidasiDataDiriController::class, 'destroy']);

    Route::get('/formulirs', [ValidasiFormulirController::class, 'index']);
    Route::delete('/formulirs/{id}', [ValidasiFormulirController::class, 'destroy']);

    Route::post('/logout', [LoginController::class, 'logout']);
    Route::post('/logout/employee', [LoginKaryawanController::class, 'logout']);
});

// Auth Routes
Route::post('/login', [RegisterController::class, 'register']);
Route::post('/login/employee', [LoginKaryawanController::class, 'login']); 