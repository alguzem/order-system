<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    return view('home');
});

Route::get('/search', [OrderController::class, 'search']);


Route::resource('orders', OrderController::class);
Route::resource('users', UserController::class);

Route::post('/orders/{order}/status', [OrderController::class, 'updateStatus']);
Route::post('/orders/{order}/evidence', [OrderController::class, 'uploadEvidence']);
Route::get('/orders/archived', [OrderController::class, 'archived']);
Route::post('/orders/{order}/restore', [OrderController::class, 'restore']);