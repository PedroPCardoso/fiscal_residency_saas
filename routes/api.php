<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\QuestionnaireController;
use App\Http\Controllers\Api\TaxCalculatorController;
use App\Http\Controllers\Api\RoadmapController;
use App\Http\Controllers\Api\SubscriptionController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// Public routes
Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
});

// Stripe webhook (must be outside auth middleware)
Route::post('/webhooks/stripe', [SubscriptionController::class, 'webhook']);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    // Auth routes
    Route::prefix('auth')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/me', [AuthController::class, 'me']);
    });

    // Questionnaire routes
    Route::prefix('questionnaires')->group(function () {
        Route::get('/', [QuestionnaireController::class, 'index']);
        Route::post('/', [QuestionnaireController::class, 'store']);
        Route::get('/{id}', [QuestionnaireController::class, 'show']);
        Route::post('/{id}/analyze', [QuestionnaireController::class, 'analyze']);
        Route::delete('/{id}', [QuestionnaireController::class, 'destroy']);
    });

    // Tax Calculator routes
    Route::prefix('tax-calculator')->group(function () {
        Route::get('/countries', [TaxCalculatorController::class, 'countries']);
        Route::get('/', [TaxCalculatorController::class, 'index']);
        Route::post('/calculate', [TaxCalculatorController::class, 'calculate']);
        Route::get('/{id}', [TaxCalculatorController::class, 'show']);
        Route::delete('/{id}', [TaxCalculatorController::class, 'destroy']);
    });

    // Roadmap routes
    Route::prefix('roadmaps')->group(function () {
        Route::get('/', [RoadmapController::class, 'index']);
        Route::post('/generate-from-questionnaire', [RoadmapController::class, 'generateFromQuestionnaire']);
        Route::post('/generate-from-data', [RoadmapController::class, 'generateFromData']);
        Route::get('/{id}', [RoadmapController::class, 'show']);
        Route::delete('/{id}', [RoadmapController::class, 'destroy']);
    });

    // Subscription routes
    Route::prefix('subscriptions')->group(function () {
        Route::get('/plans', [SubscriptionController::class, 'plans']);
        Route::get('/', [SubscriptionController::class, 'index']);
        Route::get('/active', [SubscriptionController::class, 'active']);
        Route::post('/', [SubscriptionController::class, 'store']);
        Route::post('/{id}/cancel', [SubscriptionController::class, 'cancel']);
    });
});
