<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\TaskController;
use App\Http\Controllers\Api\PlanController;
use App\Http\Controllers\Api\AgentController;
use App\Http\Controllers\Api\ConversationController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\NotificationController;

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'summary']);

    Route::apiResource('tasks', TaskController::class);
    Route::patch('/tasks/{task}/complete', [TaskController::class, 'complete']);

    Route::get('/plans', [PlanController::class, 'index']);
    Route::get('/plans/{plan}', [PlanController::class, 'show']);
    Route::delete('/plans/{plan}', [PlanController::class, 'destroy']);

    Route::get('/agent/models', [AgentController::class, 'models']);
    Route::post('/agent/chat', [AgentController::class, 'chat']);
    Route::post('/agent/confirm', [AgentController::class, 'confirm']);
    Route::get('/agent/conversations', [ConversationController::class, 'index']);
    Route::get('/agent/conversations/{conversation}', [ConversationController::class, 'show']);
    Route::delete('/agent/conversations', [ConversationController::class, 'destroyAll']);
    Route::delete('/agent/conversations/{conversation}', [ConversationController::class, 'destroy']);
    Route::get('/notifications', [NotificationController::class, 'index']);
    Route::get('/notifications/{notification}', [NotificationController::class, 'show']);
});
