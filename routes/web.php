<?php

use App\Http\Controllers\EnsiklopediaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('ensiklopedia', EnsiklopediaController::class);
