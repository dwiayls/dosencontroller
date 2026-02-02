<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaController;

Route::get('/', function () {
    return view('welcome');
});

use App\Http\Controllers\DosenController;

Route::get('/dosen', [DosenController::class, 'index']);