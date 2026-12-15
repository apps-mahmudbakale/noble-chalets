<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\SuiteController;
use App\Http\Controllers\UserController;
use App\Models\Suite;
use Illuminate\Support\Facades\Route;

// Public guest portal
Route::get('/', function () {
    $query = Suite::where('is_available', true)->orderBy('sort_order');

    if (request()->filled('guests')) {
        $query->where('max_guests', '>=', (int) request('guests'));
    }

    $suites = $query->get();

    return view('welcome', compact('suites'));
});

Route::get('/suite/{suite}', function (Suite $suite) {
    return view('suites.show', compact('suite'));
})->name('suite.show');

Route::post('/suite/{suite}/book', [SuiteController::class, 'bookingStore'])->name('booking.store');
Route::get('/booking/{booking}/confirmation', [SuiteController::class, 'bookingConfirmation'])->name('booking.confirmation');

Route::get('/contact', function () {
    return view('contact');
})->name('contact');

// Authentication
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.store')->middleware('throttle:5,1');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Authenticated portal (any user with an assigned role)
Route::middleware('portal')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/reservations', [SuiteController::class, 'reservationsIndex'])->name('reservations');
    Route::get('/reservations/create', [SuiteController::class, 'reservationCreate'])->name('reservations.create');
    Route::post('/reservations', [SuiteController::class, 'reservationStore'])->name('reservations.store');
    Route::post('/reservations/{booking}/check-in', [SuiteController::class, 'reservationCheckIn'])->name('reservations.check-in');
    Route::post('/reservations/{booking}/check-out', [SuiteController::class, 'reservationCheckOut'])->name('reservations.check-out');
    Route::put('/reservations/{booking}', [SuiteController::class, 'reservationUpdate'])->name('reservations.update');
    Route::delete('/reservations/{booking}', [SuiteController::class, 'reservationDestroy'])->name('reservations.destroy');
    Route::get('/front-desk', [SuiteController::class, 'frontDesk'])->name('front-desk');
    Route::get('/accounting', fn () => view('accounting.index'))->name('accounting');
    Route::get('/reports', fn () => view('reports.index'))->name('reports');
    Route::get('/guests', fn () => view('guests.index'))->name('guests');

    Route::resource('rooms', SuiteController::class)
        ->except(['show'])
        ->parameters(['rooms' => 'suite']);

    Route::resource('expenses', ExpenseController::class)->except(['show']);

    Route::resource('staff', StaffController::class)->except(['show']);

    // Users, Roles & Permissions (admin-only)
    Route::middleware('role:admin')->group(function () {
        Route::resource('users', UserController::class)->except(['show']);
        Route::get('/roles', [UserController::class, 'rolesIndex'])->name('roles.index');
        Route::post('/roles', [UserController::class, 'rolesStore'])->name('roles.store');
        Route::put('/roles/{role}', [UserController::class, 'rolesUpdate'])->name('roles.update');
        Route::delete('/roles/{role}', [UserController::class, 'rolesDestroy'])->name('roles.destroy');
        Route::post('/permissions', [UserController::class, 'permissionsStore'])->name('permissions.store');
        Route::delete('/permissions/{permission}', [UserController::class, 'permissionsDestroy'])->name('permissions.destroy');
    });
});
