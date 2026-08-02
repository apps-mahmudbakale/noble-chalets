<?php

use Illuminate\Support\Facades\Route;

use App\Models\Suite;

Route::get('/', function () {
    $suites = Suite::where('is_available', true)->orderBy('sort_order')->get();
    return view('welcome', compact('suites'));
});

Route::get('/suite/{suite}', function (Suite $suite) {
    return view('suites.show', compact('suite'));
})->name('suite.show');

Route::get('/dashboard', function () {
    return view('dashboard.index');
});

Route::get('/reservations', function () {
    return view('reservations.index');
});

Route::get('/rooms', function () {
    return view('rooms.index');
});

Route::get('/housekeeping', function () {
    return view('housekeeping.index');
});

Route::get('/maintenance', function () {
    return view('maintenance.index');
});

Route::get('/accounting', function () {
    return view('accounting.index');
});

Route::get('/reports', function () {
    return view('reports.index');
});

Route::get('/guests', function () {
    return view('guests.index');
});

Route::get('/staff', function () {
    return view('staff.index');
});

Route::get('/login', function () {
    return view('auth.login');
});
