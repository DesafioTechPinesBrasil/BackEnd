<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TrackController;
use App\Http\Controllers\SuggestionController;

Route::get('/health', fn() => response()->json(['ok' => true]));

// Public endpoints
Route::get('/tracks/top5', [TrackController::class, 'top5']);
Route::get('/tracks', [TrackController::class, 'index']);
Route::get('/tracks/{track}', [TrackController::class, 'show']);
Route::post('/suggestions', [SuggestionController::class, 'store']);

// Auth
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');

// Protected CRUD & moderation
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/tracks', [TrackController::class, 'store']);
    Route::put('/tracks/{track}', [TrackController::class, 'update']);
    Route::delete('/tracks/{track}', [TrackController::class, 'destroy']);

    Route::get('/suggestions', [SuggestionController::class, 'index']);
    Route::post('/suggestions/{suggestion}/approve', [SuggestionController::class, 'approve']);
    Route::post('/suggestions/{suggestion}/reject', [SuggestionController::class, 'reject']);
});
