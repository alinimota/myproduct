<?php

use App\Http\Controllers\Api\LoginController as ApiLoginController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\LoginController as ControllersLoginController;
use App\Http\Controllers\LogoutController;
use App\Http\Controllers\productcontroller;
use App\Http\Controllers\RegisteredUserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/login', [LoginController::class, 'store']);
Route::post('/Registered', [RegisteredUserController::class, 'store']);
Route::post('/logout', [LogoutController::class, 'destroy'])->middleware('auth:sanctum');

Route::get('/products', [Productcontroller::class, 'index'])->middleware('auth:sanctum');
Route::get('/products/{id}', [Productcontroller::class, 'show'])->middleware('auth:sanctum');
Route::post('/products', [Productcontroller::class, 'store'])->middleware('auth:sanctum');
Route::put('/products/{id}', [Productcontroller::class, 'update'])->middleware('auth:sanctum');
Route::delete('/products/{id}', [Productcontroller::class, 'destroy'])->middleware('auth:sanctum');
