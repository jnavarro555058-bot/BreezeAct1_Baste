<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::view('/rooms', 'rooms.index')->name('rooms.index');
    Route::view('/bookings', 'bookings.index')->name('bookings.index');
    Route::view('/bookings/create', 'bookings.create')->name('bookings.create');
    Route::view('/customers', 'customers.index')->name('customers.index');
    Route::view('/payments', 'payments.index')->name('payments.index');

    Route::get('/profile', [\App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [\App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [\App\Http\Controllers\ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
