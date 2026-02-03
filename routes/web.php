<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\TripController;
use App\Http\Controllers\LanguageController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', 'verified', 'admin'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/admin', function () {
        return view('admin/dashboard');
    })->name('admin.dashboard');
});
Route::middleware(['auth', 'verified'])->group(function () {
    Route::resource('trips', TripController::class);
    Route::resource('bookings', BookingController::class)->only(['index', 'store']);
});
Route::resource('bookings', BookingController::class)
    ->only(['index', 'store', 'destroy']);

Route::get('/lang/{locale}', [LanguageController::class, 'switch'])
    ->name('lang.switch');

require __DIR__.'/auth.php';
