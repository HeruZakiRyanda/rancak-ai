<?php

use App\Http\Controllers\EnsiklopediaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


use App\Http\Controllers\HomeController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\BahasaMinangController;
use App\Http\Controllers\FilosofiController;
use App\Http\Controllers\KuisController;
use App\Http\Controllers\CeritaController;

Route::get('/', [HomeController::class, 'index'])->name('home');
