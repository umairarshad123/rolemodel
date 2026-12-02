<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;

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
