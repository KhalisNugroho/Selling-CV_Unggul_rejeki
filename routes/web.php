<?php
use App\Http\Controllers\GuestController;

Route::get('/', [GuestController::class, 'beranda']);
Route::get('/login', [GuestController::class, 'login']);
Route::get('/daftar', [GuestController::class, 'daftar']);