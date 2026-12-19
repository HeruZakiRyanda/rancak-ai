<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BahasaController;
use App\Http\Controllers\CeritaController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\EnsiklopediaController;
use App\Http\Controllers\FilosofiController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\KuisController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/ensiklopedia', [EnsiklopediaController::class, 'index'])->name('ensiklopedia.index');
Route::get('/ensiklopedia/{ensiklopedia}', [EnsiklopediaController::class, 'show'])->name('ensiklopedia.show');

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

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/chat', [ChatController::class, 'index'])->name('chat.index');
    Route::post('/chat', [ChatController::class, 'store'])->name('chat.store');
    Route::get('/chat/{chatConversation}', [ChatController::class, 'show'])->name('chat.show');
    Route::post('/chat/{chatConversation}/pesan', [ChatController::class, 'kirim'])->name('chat.kirim');
});
