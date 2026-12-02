<?php

use Illuminate\Http\Request;
use App\Http\Controllers\WebhookController;
use Illuminate\Support\Facades\Route;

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

// Verified conversion webhooks (each one checks its own signature or secret)
Route::post('/webhooks/commas', [WebhookController::class, 'commas']);
Route::post('/webhooks/ghl/appointment', [WebhookController::class, 'ghlAppointment']);
Route::post('/webhooks/skool', [WebhookController::class, 'skool']);
