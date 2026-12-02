<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\TrackingController;

/*
|--------------------------------------------------------------------------
| Web Routes – Role Model Solutions
|--------------------------------------------------------------------------
*/

// Pages
Route::get('/', function () {
    return view('home');
});

Route::get('/about', function () {
    return view('about');
});

Route::get('/appointments', function () {
    return view('appointments');
});

Route::get('/community', function () {
    return view('community');
});

Route::get('/terms', function () {
    return view('terms');
});

// Aliases
Route::get('/privacy-policy', function () {
    return redirect('/terms');
});
Route::get('/privacy', function () {
    return redirect('/terms');
});

// Form submissions → GHL Webhook
Route::post('/contact/lead',    [ContactController::class, 'submitLead']);
Route::post('/contact/message', [ContactController::class, 'submitMessage']);
Route::post('/popup/lead',      [ContactController::class, 'submitPopupLead']);

// Server copy of browser tracking events (CSRF protected)
Route::post('/t/event', [TrackingController::class, 'store'])->middleware('throttle:120,1');
