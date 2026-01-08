<?php

use App\Http\Controllers\Api\KnowledgeController;
use App\Http\Controllers\Api\LogController;
use Illuminate\Auth\Middleware\Authenticate;
use Illuminate\Support\Facades\Route;

Route::middleware(['api', 'api.key'])
    ->withoutMiddleware([Authenticate::class])
    ->group(function () {
        Route::get('/knowledge', [KnowledgeController::class, 'index']);
        Route::post('/knowledge-suggestions', [KnowledgeController::class, 'storeSuggestion']);
        Route::get('/logs', [LogController::class, 'index']);
    });
