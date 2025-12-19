<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\ParticipantController;


Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('events', EventController::class);
    Route::get('events/{event}/participants', [ParticipantController::class, 'index']);
    Route::post('events/{event}/participants', [ParticipantController::class, 'store']);
    Route::put('events/{event}/participants/{participant}', [ParticipantController::class, 'update']);
    Route::delete('events/{event}/participants/{participant}', [ParticipantController::class, 'destroy']);
    Route::get('events/{event}/participants/export', [ParticipantController::class, 'export']);
});
