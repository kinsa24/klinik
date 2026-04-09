<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ObatController;

// Halaman utama redirect ke dashboard
Route::get('/', fn() => redirect()->route('dashboard'));

// Dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::post('/dashboard/tandai/{obat}', [DashboardController::class, 'tandaiMinum'])->name('dashboard.tandai');
Route::get('/dashboard/riwayat', [DashboardController::class, 'riwayat'])->name('dashboard.riwayat');

// CRUD Obat
Route::resource('obat', ObatController::class)->except(['show']);
