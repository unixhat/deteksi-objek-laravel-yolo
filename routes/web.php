<?php

use App\Http\Controllers\DetectController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DetectController::class, 'index']);
Route::post('/detect', [DetectController::class, 'detect'])->middleware('throttle:10,1');
