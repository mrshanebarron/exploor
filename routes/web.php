<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\QuoteController;
use App\Http\Controllers\ProviderController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\ReservationController;

// Auto-login as admin for demo
Route::get('/login', function () {
    auth()->loginUsingId(1);
    return redirect()->route('dashboard');
})->name('login');

// All routes auto-login for demo purposes
Route::middleware([\App\Http\Middleware\AutoLogin::class])->group(function () {
    Route::get('/', fn () => redirect()->route('dashboard'));
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Quotes
    Route::resource('quotes', QuoteController::class);
    Route::post('/quotes/{quote}/status', [QuoteController::class, 'updateStatus'])->name('quotes.status');
    Route::post('/quotes/{quote}/days', [QuoteController::class, 'addDay'])->name('quotes.addDay');
    Route::post('/quotes/{quote}/days/{day}/items', [QuoteController::class, 'addItem'])->name('quotes.addItem');
    Route::delete('/quotes/{quote}/items/{item}', [QuoteController::class, 'removeItem'])->name('quotes.removeItem');
    Route::post('/quotes/{quote}/convert', [QuoteController::class, 'convertToReservation'])->name('quotes.convert');
    Route::get('/quotes/{quote}/itinerary', [QuoteController::class, 'itinerary'])->name('quotes.itinerary');

    // Providers
    Route::resource('providers', ProviderController::class);

    // Services
    Route::resource('services', ServiceController::class)->except(['show']);

    // Reservations
    Route::get('/reservations', [ReservationController::class, 'index'])->name('reservations.index');
    Route::get('/reservations/{reservation}', [ReservationController::class, 'show'])->name('reservations.show');
    Route::post('/reservations/{reservation}/status', [ReservationController::class, 'updateStatus'])->name('reservations.status');
    Route::post('/reservations/{reservation}/payment', [ReservationController::class, 'recordPayment'])->name('reservations.payment');
});
