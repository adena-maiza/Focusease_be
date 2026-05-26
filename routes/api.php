<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\MusicController;
use App\Http\Controllers\Api\AlarmController;
use App\Http\Controllers\Api\PomodoroController;

// Public routes (tidak perlu login)
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Protected routes (harus login)
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/profile', [AuthController::class, 'profile']);
    Route::get('/music', [MusicController::class, 'index']);

    // Alarm
    Route::get('/alarms', [AlarmController::class, 'index']);
    Route::post('/alarms', [AlarmController::class, 'store']);
    Route::put('/alarms/{id}', [AlarmController::class, 'update']);
    Route::delete('/alarms/{id}', [AlarmController::class, 'destroy']);

    // Pomodoro
    Route::get('/pomodoro/settings', [PomodoroController::class, 'getSettings']);
    Route::post('/pomodoro/settings', [PomodoroController::class, 'updateSettings']);
    Route::post('/sessions/start', [PomodoroController::class, 'startSession']);
    Route::post('/sessions/end/{id}', [PomodoroController::class, 'endSession']);
});