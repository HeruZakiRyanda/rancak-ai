<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::prefix('api/auth')->name('api.auth.')->group(function (): void {
    Route::get('/csrf-token', [AuthController::class, 'csrfToken'])->name('csrf-token');
    Route::post('/register', [AuthController::class, 'register'])
        ->middleware('throttle:auth-login')
        ->name('register');
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:auth-login')
        ->name('login');
    Route::get('/user', [AuthController::class, 'user'])
        ->middleware('auth')
        ->name('user');
    Route::post('/logout', [AuthController::class, 'logout'])
        ->middleware('auth')
        ->name('logout');
});

Route::prefix('api/chat')
    ->name('api.chat.')
    ->middleware(['auth', 'throttle:ai-chat'])
    ->group(function (): void {
        Route::get('/sessions', [ChatController::class, 'index'])->name('sessions.index');
        Route::post('/sessions', [ChatController::class, 'store'])->name('sessions.store');
        Route::get('/sessions/{sessionId}', [ChatController::class, 'show'])
            ->whereNumber('sessionId')
            ->name('sessions.show');
        Route::post('/sessions/{sessionId}/messages', [ChatController::class, 'send'])
            ->whereNumber('sessionId')
            ->name('messages.store');
    });
