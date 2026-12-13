<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::post('/dat-hang', [OrderController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('orders.store');
