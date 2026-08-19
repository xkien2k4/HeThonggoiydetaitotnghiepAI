<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\RecommendationController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| API Endpoint: POST /api/recommend
| Request JSON Body: { "student_id": 1 }
|
*/

Route::post('/recommend', [RecommendationController::class, 'recommend']);
