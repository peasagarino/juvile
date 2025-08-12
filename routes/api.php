<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\EntryController;
use App\Http\Controllers\Api\FactController;
use App\Http\Controllers\Api\CommentController;
use App\Http\Controllers\Api\AuthController;

// --- Public Routes ---
// Anyone can view entries, facts, and comments
Route::get('entries', [EntryController::class, 'index']);
Route::get('facts', [FactController::class, 'index']);
// Anyone can post comments
Route::post('comments', [CommentController::class, 'store']);

// --- Authentication Routes ---
Route::post('login', [AuthController::class, 'login']);
Route::post('logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');
Route::get('user', [AuthController::class, 'user'])->middleware('auth:sanctum');

// --- Protected Admin Routes ---
// Only authenticated admins can create, update, or delete content
Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('entries', EntryController::class)->except(['index']);
    Route::apiResource('facts', FactController::class)->except(['index']);
});