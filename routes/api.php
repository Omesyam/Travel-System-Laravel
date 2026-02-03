<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\TripController;
use App\Http\Controllers\Api\BookingController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', fn () => auth()->user());
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::apiResource('trips', TripController::class);
    Route::get('/bookings', [BookingController::class, 'index']);
    Route::post('/trips/{trip}/book', [BookingController::class, 'store']);
    Route::delete('/bookings/{booking}', [BookingController::class, 'destroy']);

    Route::middleware('admin')->group(function () {
    Route::get('/admin/bookings', [BookingController::class, 'adminIndex']); 
    Route::delete('/admin/bookings/{booking}', [BookingController::class, 'adminDestroy']); 
});
});
Route::get('/trips-test', fn () => \App\Models\Trip::all());
