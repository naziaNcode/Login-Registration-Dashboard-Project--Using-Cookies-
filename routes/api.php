<?php
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/users', [AuthController::class, 'users']);

Route::middleware('auth.custom')->get('/dashboard', function () {
    return response()->json(['message' => 'Welcome to dashboard']);
});
