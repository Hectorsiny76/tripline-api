<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegistrationController;
use App\Http\Controllers\DestinationController;
use App\Http\Controllers\PackageController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


Route::get('/health', function(){
   return response()->json([
          'message' => 'Todo Bien (Manita de Like)',
   ]);
});

Route::get('/', function () {
    return response()->json(['mensaje' => 'API desarrollada para el proyecto de tripline, una agencia de viajes extremos, encuentra su url aqui: https://trip-line-lemon.vercel.app/']);
});

Route::get('/destinations', [DestinationController::class, 'index']);

Route::get('/packages', [PackageController::class, 'index']);

Route::post('/register', [RegistrationController::class, 'register']);

Route::post('/login', [LoginController::class, 'login']);

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
