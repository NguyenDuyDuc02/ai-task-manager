<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\TaskController;
use App\Http\Controllers\Api\PlanController;
use App\Http\Controllers\Api\AgentController;
use App\Http\Controllers\Api\ConversationController;
use App\Http\Controllers\Api\DashboardController;

Route::get('/dashboard', [DashboardController::class, 'summary']);

Route::apiResource('tasks', TaskController::class);
Route::patch('/tasks/{task}/complete', [TaskController::class, 'complete']);

Route::get('/plans', [PlanController::class, 'index']);
Route::get('/plans/{plan}', [PlanController::class, 'show']);

Route::post('/agent/chat', [AgentController::class, 'chat']);
Route::post('/agent/confirm', [AgentController::class, 'confirm']);
Route::get('/agent/conversations', [ConversationController::class, 'index']);
Route::get('/agent/conversations/{conversation}', [ConversationController::class, 'show']);
