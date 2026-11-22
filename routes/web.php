<?php

use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\SuiteController;
use App\Models\Suite;
use Illuminate\Support\Facades\Route;

// Public guest portal
Route::get('/', function () {
    $suites = Suite::where('is_available', true)->orderBy('sort_order')->get();

    return view('welcome', compact('suites'));
});

Route::get('/suite/{suite}', function (Suite $suite) {
    return view('suites.show', compact('suite'));
})->name('suite.show');

Route::post('/suite/{suite}/book', [SuiteController::class, 'bookingStore'])->name('booking.store');
Route::get('/booking/{booking}/confirmation', [SuiteController::class, 'bookingConfirmation'])->name('booking.confirmation');

// Authentication
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.store')->middleware('throttle:5,1');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Admin portal
Route::middleware('admin')->group(function () {
    Route::get('/dashboard', fn () => view('dashboard.index'))->name('dashboard');
    Route::get('/reservations', [SuiteController::class, 'reservationsIndex'])->name('reservations');
    Route::put('/reservations/{booking}', [SuiteController::class, 'reservationUpdate'])->name('reservations.update');
    Route::delete('/reservations/{booking}', [SuiteController::class, 'reservationDestroy'])->name('reservations.destroy');
    Route::get('/accounting', fn () => view('accounting.index'))->name('accounting');
    Route::get('/reports', fn () => view('reports.index'))->name('reports');
    Route::get('/guests', fn () => view('guests.index'))->name('guests');

    Route::resource('rooms', SuiteController::class)
        ->except(['show'])
        ->parameters(['rooms' => 'suite']);

    Route::resource('expenses', ExpenseController::class)->except(['show']);

    Route::resource('staff', StaffController::class)->except(['show']);
});
