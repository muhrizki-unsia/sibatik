<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Staff\DashboardController;
use App\Http\Controllers\TicketController;
use Illuminate\Support\Facades\Route;

Route::get('/', [TicketController::class, 'create'])->name('tickets.create');
Route::post('/tiket', [TicketController::class, 'store'])->name('tickets.store');
Route::get('/tiket/sukses/{nomor}', [TicketController::class, 'success'])->name('tickets.success');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/petugas/dashboard', [DashboardController::class, 'index'])->name('staff.dashboard');
});
