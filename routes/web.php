<?php

use App\Http\Controllers\TicketController;
use Illuminate\Support\Facades\Route;

Route::get('/', [TicketController::class, 'create'])->name('tickets.create');
Route::post('/tiket', [TicketController::class, 'store'])->name('tickets.store');
Route::get('/tiket/sukses/{nomor}', [TicketController::class, 'success'])->name('tickets.success');
