<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\ApiKeyController;
use App\Http\Controllers\KnowledgeController;
use App\Http\Controllers\KnowledgeSuggestionController;
use App\Http\Controllers\LogController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::get('/profile/password', [ProfileController::class, 'editPassword'])->name('profile.password.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/logs', [LogController::class, 'index'])->name('logs.index');
    Route::resource('knowledge', KnowledgeController::class);
    Route::post('/knowledge/{knowledge}/toggle-status', [KnowledgeController::class, 'toggleStatus'])->name('knowledge.toggle-status');
    Route::get('/knowledge-stats', [KnowledgeController::class, 'stats'])->name('knowledge.stats');
    Route::get('/knowledge-suggestions', [KnowledgeSuggestionController::class, 'index'])->name('knowledge.suggestions.index');
    Route::post('/knowledge-suggestions/{suggestion}/approve', [KnowledgeSuggestionController::class, 'approve'])->name('knowledge-suggestions.approve');
    Route::delete('/knowledge-suggestions/{suggestion}', [KnowledgeSuggestionController::class, 'destroy'])->name('knowledge-suggestions.destroy');
    Route::resource('users', UserController::class)->except(['show']);
    Route::resource('api', ApiKeyController::class)->except(['show', 'edit', 'update']);
});
