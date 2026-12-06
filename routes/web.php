<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/booking', [BookingController::class, 'create'])->name('booking.create');
Route::post('/booking', [BookingController::class, 'store'])->name('booking.store');
Route::get('/booking/tiket/{kode}', [BookingController::class, 'tiket'])->name('booking.tiket');
// Alamat lama tetap berfungsi supaya tautan struk yang sudah dibagikan tidak mati
Route::get('/booking/struk/{kode}', [BookingController::class, 'tiket'])->name('booking.struk');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.proses');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/admin', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/admin/pending', [AdminController::class, 'pending'])->name('admin.pending');
    Route::get('/admin/disetujui', [AdminController::class, 'disetujui'])->name('admin.disetujui');
    Route::get('/admin/ditolak', [AdminController::class, 'ditolak'])->name('admin.ditolak');
    Route::get('/admin/booking/{booking}', [AdminController::class, 'detail'])->name('admin.detail');
    Route::get('/admin/booking/{booking}/surat', [AdminController::class, 'surat'])->name('admin.surat');
    Route::post('/admin/booking/{booking}/setujui', [AdminController::class, 'setujui'])->name('admin.setujui');
    Route::post('/admin/booking/{booking}/tolak', [AdminController::class, 'tolak'])->name('admin.tolak');
});