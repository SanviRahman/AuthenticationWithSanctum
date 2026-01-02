<?php

use App\Http\Controllers\RegisterController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/register', [RegisterController::class, 'register']);
Route::post('/login', [RegisterController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
    Route::post('/logout',[RegisterController::class,'logout']);
});



Route::get('/login', function () {
    return response()->json([
        'success' => false,
        'message' => 'Authentication required',
        'endpoints' => [
            'POST /api/register' => 'Register new user',
            'POST /api/login' => 'Login with email and password'
        ]
    ], 401);
})->name('login'); 