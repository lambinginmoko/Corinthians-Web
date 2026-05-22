<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ChatbotController;
use App\Http\Controllers\Api\DialogflowProxyController;
use App\Http\Controllers\Api\DialogflowWebhookController;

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

// Chatbot financing data API endpoint
Route::get('/chatbot/financing/{propertyId}', [ChatbotController::class, 'getPropertyFinancing']);
Route::post('/dialogflow/detect-intent', [DialogflowProxyController::class, 'detectIntent']);

Route::post('/chatbot/webhook', [DialogflowWebhookController::class, 'handle']);