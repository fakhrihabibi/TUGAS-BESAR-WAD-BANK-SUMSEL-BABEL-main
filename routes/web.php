<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\FormulirController;
use App\Http\Controllers\LoginKaryawanController;
use App\Http\Controllers\ValidasiDataDiriController;
use App\Http\Controllers\ValidasiFormulirController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\BeritaController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', function () {
        return view('login');
    })->name('login');
    
    Route::post('/login', [LoginController::class, 'login']);

    Route::get('/register', function () {
        return view('register');
    })->name('register');
    
    Route::post('/register', [RegisterController::class, 'register']);

    Route::get('/login/karyawan', [LoginKaryawanController::class, 'showLoginForm'])->name('login.karyawan');
    Route::post('/login/karyawan', [LoginKaryawanController::class, 'login']);
});

Route::get('/logout/karyawan', [App\Http\Controllers\LoginKaryawanController::class, 'logout'])->name('karyawan.logout');

Route::middleware(['auth:employee'])->group(function () {
    Route::get('/validasi-data-diri', [ValidasiDataDiriController::class, 'index'])->name('validasi.data.diri');
    Route::delete('/user/{id}', [ValidasiDataDiriController::class, 'destroy'])->name('user.delete');
    Route::get('/validasi-formulir', [ValidasiFormulirController::class, 'index'])->name('validasi.formulir');
    Route::delete('/formulir/{id}', [ValidasiFormulirController::class, 'destroy'])->name('formulir.delete');

    Route::get('/data-users', [UserController::class, 'index'])->name('users.index');
    Route::delete('/data-users/{id}', [UserController::class, 'destroy'])->name('users.delete');

    Route::get('/data-faq', [FaqController::class, 'index'])->name('faq.index');
    Route::get('/data-faq/create', [FaqController::class, 'create'])->name('faq.create');
    Route::post('/data-faq', [FaqController::class, 'store'])->name('faq.store');
    Route::delete('/data-faq/{id}', [FaqController::class, 'destroy'])->name('faq.delete');

    Route::get('/data-berita', [BeritaController::class, 'index'])->name('berita.index');
    Route::get('/data-berita/create', [BeritaController::class, 'create'])->name('berita.create');
    Route::post('/data-berita', [BeritaController::class, 'store'])->name('berita.store');
    Route::delete('/data-berita/{id}', [BeritaController::class, 'destroy'])->name('berita.delete');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->middleware(['auth', 'verified'])->name('dashboard');

    Route::get('/pilihkartu', function () {
        return view('pilihkartu');
    })->middleware(['auth', 'verified'])->name('pilihkartu');

    Route::get('/formulir', function () {
        return view('formulir');
    })->middleware(['auth', 'verified'])->name('formulir');

    Route::get('/profile', [ProfileController::class, 'profile'])->middleware(['auth', 'verified'])->name('profile');
    Route::post('/profile', [ProfileController::class, 'update'])->middleware(['auth', 'verified'])->name('profile.update');

    Route::get('/cs', function () {
        return view('cs');
    })->name('cs');

    Route::get('/faq', function () {
        return view('faq');
    })->name('faq');

    Route::get('/news', function () {
        return view('news');
    })->name('news');

    Route::post('/formulir', [FormulirController::class, 'store'])->name('formulir.store');
});
