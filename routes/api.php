<?php

use App\Http\Controllers\Auth\RegistrationController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


Route::get('/health', function(){
   return response()->json([
          'message' => 'Todo Bien (Manita de Like)',
   ]);
});

Route::post('/register', [RegistrationController::class, 'register']);


Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
