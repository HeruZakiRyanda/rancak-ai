<?php

use App\Http\Controllers\AlatMusikController;
use App\Http\Controllers\Api\AuthController as ApiAuthController;
use App\Http\Controllers\Api\ChatController as ApiChatController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BahasaController;
use App\Http\Controllers\CeritaController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\EnsiklopediaController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\FilosofiController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\KuisController;
use App\Http\Controllers\PencarianController;
use App\Http\Controllers\WilayahBudayaController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::redirect('/hom', '/')->name('home.legacy');
Route::get('/cari', [PencarianController::class, 'index'])->name('cari');

Route::view('/ai-budaya', 'pages.ai-budaya.index')->name('ai.index');
Route::get('/peta-budaya', [WilayahBudayaController::class, 'index'])->name('peta.index');
Route::get('/event', [EventController::class, 'index'])->name('event.index');
Route::get('/alat-musik', [AlatMusikController::class, 'index'])->name('alat-musik.index');
Route::view('/tentang', 'pages.tentang')->name('tentang');
Route::view('/bantuan', 'pages.bantuan')->name('bantuan');

Route::get('/ensiklopedia', [EnsiklopediaController::class, 'index'])->name('ensiklopedia.index');
Route::get('/ensiklopedia/{slug}', [EnsiklopediaController::class, 'show'])->name('ensiklopedia.show');

Route::get('/cerita', [CeritaController::class, 'index'])->name('cerita.index');
Route::get('/cerita/{cerita}', [CeritaController::class, 'show'])->name('cerita.show');

Route::get('/filosofi', [FilosofiController::class, 'index'])->name('filosofi.index');
Route::get('/filosofi/{filosofi}', [FilosofiController::class, 'show'])->name('filosofi.show');

Route::get('/kuis', [KuisController::class, 'index'])->name('kuis.index');
Route::post('/kuis/cek', [KuisController::class, 'cek'])->name('kuis.cek');
Route::get('/kuis/hasil', [KuisController::class, 'hasil'])->name('kuis.hasil');
Route::post('/kuis/ulang', [KuisController::class, 'ulang'])->name('kuis.ulang');

Route::get('/bahasa-minang', [BahasaController::class, 'index'])->name('bahasa.index');
Route::post('/bahasa-minang/terjemahkan', [BahasaController::class, 'terjemahkan'])->name('bahasa.terjemahkan');
Route::get('/bahasa-minang/{bahasa}', [BahasaController::class, 'show'])->name('bahasa.show');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::view('/register', 'register')->name('register');
    Route::post('/register', [AuthController::class, 'register'])
        ->middleware('throttle:auth-login')
        ->name('register.post');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/chat', [ChatController::class, 'index'])->name('chat.index');
    Route::post('/chat', [ChatController::class, 'store'])->name('chat.store');
    Route::get('/chat/{chatConversation}', [ChatController::class, 'show'])->name('chat.show');
    Route::post('/chat/{chatConversation}/pesan', [ChatController::class, 'kirim'])->name('chat.kirim');
});

Route::prefix('api/auth')->name('api.auth.')->group(function (): void {
    Route::get('/csrf-token', [ApiAuthController::class, 'csrfToken'])->name('csrf-token');
    Route::post('/register', [ApiAuthController::class, 'register'])
        ->middleware('throttle:auth-login')
        ->name('register');
    Route::post('/login', [ApiAuthController::class, 'login'])
        ->middleware('throttle:auth-login')
        ->name('login');
    Route::get('/user', [ApiAuthController::class, 'user'])
        ->middleware('auth')
        ->name('user');
    Route::post('/logout', [ApiAuthController::class, 'logout'])
        ->middleware('auth')
        ->name('logout');
});

Route::prefix('api/chat')
    ->name('api.chat.')
    ->middleware(['auth', 'throttle:ai-chat'])
    ->group(function (): void {
        Route::get('/sessions', [ApiChatController::class, 'index'])->name('sessions.index');
        Route::post('/sessions', [ApiChatController::class, 'store'])->name('sessions.store');
        Route::get('/sessions/{sessionId}', [ApiChatController::class, 'show'])
            ->whereNumber('sessionId')
            ->name('sessions.show');
        Route::post('/sessions/{sessionId}/messages', [ApiChatController::class, 'send'])
            ->whereNumber('sessionId')
            ->name('messages.store');
    });
