<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\Auth\AuthController as AC;

Route::get('/', [HomeController::class, 'index'])->name('route_name_home');
Route::get('about', [AboutController::class, 'index'])->name('route_name_about');
Route::get('contact', [ContactController::class, 'index'])->name('route_name_contact');
Route::get('auth/login', [AC::class, 'index'])->name('login');