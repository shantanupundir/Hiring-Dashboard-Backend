<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\JobPostingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PublicController;

// Public Routes - Login nahi chahiye
Route::post('/login', [AuthController::class, 'login']);
Route::post('/apply', [PublicController::class, 'store']);
Route::get('/job-postings', [JobPostingController::class, 'index']);

// Protected Routes - Login chahiye
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);

    // Dashboard
    Route::get('/dashboard/stats', [DashboardController::class, 'stats']);

    // Applications
    Route::get('/applications', [ApplicationController::class, 'index']);
    Route::get('/applications/{id}', [ApplicationController::class, 'show']);
    Route::patch('/applications/{id}/approve', [ApplicationController::class, 'approve']);
    Route::patch('/applications/{id}/reject', [ApplicationController::class, 'reject']);

    // Job Postings
    Route::apiResource('/job-postings', JobPostingController::class);
});