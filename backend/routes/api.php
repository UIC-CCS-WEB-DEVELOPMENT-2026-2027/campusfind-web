<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ContactRequestController;
use App\Http\Controllers\Api\ReportController;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:10,1');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');

Route::get('/reports', [ReportController::class, 'index']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', [AuthController::class, 'user']);
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/my/reports', [ReportController::class, 'mine']);
    Route::post('/reports', [ReportController::class, 'store']);
    Route::put('/reports/{report}', [ReportController::class, 'update']);
    Route::delete('/reports/{report}', [ReportController::class, 'destroy']);
    Route::patch('/reports/{report}/listing', [ReportController::class, 'updateListing']);

    Route::get('/conversations', [ContactRequestController::class, 'index']);
    Route::post('/reports/{report}/contact-requests', [ContactRequestController::class, 'store']);
    Route::post('/conversations/{contactRequest}/messages', [ContactRequestController::class, 'storeMessage']);
    Route::patch('/conversations/{contactRequest}/status', [ContactRequestController::class, 'updateStatus']);
});
