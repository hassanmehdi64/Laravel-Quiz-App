<?php

use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;




Route::view('admin-login', 'admin-login');
Route::post('admin-login', [AdminController::class, 'login'])->name('login');
Route::get('dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
