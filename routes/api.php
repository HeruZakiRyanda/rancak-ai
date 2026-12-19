<?php

use App\Http\Controllers\Api\BahasaController as ApiBahasaController;
use App\Http\Controllers\Api\CeritaController as ApiCeritaController;
use App\Http\Controllers\Api\EnsiklopediaController as ApiEnsiklopediaController;
use App\Http\Controllers\Api\FilosofiController as ApiFilosofiController;
use App\Http\Controllers\KuisController;
use Illuminate\Support\Facades\Route;

Route::get('/ensiklopedia/categories', [ApiEnsiklopediaController::class, 'categories'])
    ->name('api.ensiklopedia.categories');
Route::get('/ensiklopedia', [ApiEnsiklopediaController::class, 'index'])
    ->name('api.ensiklopedia.index');
Route::get('/ensiklopedia/{ensiklopedia}', [ApiEnsiklopediaController::class, 'show'])
    ->whereNumber('ensiklopedia')
    ->name('api.ensiklopedia.show');

Route::get('/bahasa/categories', [ApiBahasaController::class, 'categories'])
    ->name('api.bahasa.categories');
Route::get('/bahasa/translate', [ApiBahasaController::class, 'translate'])
    ->name('api.bahasa.translate');
Route::get('/bahasa', [ApiBahasaController::class, 'index'])
    ->name('api.bahasa.index');
Route::get('/bahasa/{bahasa}', [ApiBahasaController::class, 'show'])
    ->whereNumber('bahasa')
    ->name('api.bahasa.show');

Route::get('/cerita', [ApiCeritaController::class, 'index'])
    ->name('api.cerita.index');
Route::get('/cerita/{cerita}', [ApiCeritaController::class, 'show'])
    ->whereNumber('cerita')
    ->name('api.cerita.show');

Route::get('/filosofi/categories', [ApiFilosofiController::class, 'categories'])
    ->name('api.filosofi.categories');
Route::get('/filosofi', [ApiFilosofiController::class, 'index'])
    ->name('api.filosofi.index');
Route::get('/filosofi/{filosofi}', [ApiFilosofiController::class, 'show'])
    ->whereNumber('filosofi')
    ->name('api.filosofi.show');

Route::post('/quiz/attempts', [KuisController::class, 'store'])
    ->name('api.quiz.attempts.store');

Route::post('/quiz/attempts/{attempt}/submit', [KuisController::class, 'submit'])
    ->name('api.quiz.attempts.submit');

Route::get('/quiz/attempts/{attempt}', [KuisController::class, 'show'])
    ->name('api.quiz.attempts.show');
