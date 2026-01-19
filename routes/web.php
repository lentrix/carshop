<?php

use App\Http\Controllers\CarController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;


Route::get('/test', function() {
    return view('emails.new-car', [
        'car' => \App\Models\Car::first(),
        'customer' => \App\Models\Customer::first(),
    ]);
});

Route::get('/', function () {
    return view('welcome');
})->name('home');

// Car routes
Route::resource('cars', CarController::class);

// Customer routes
Route::resource('customers', CustomerController::class);

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
