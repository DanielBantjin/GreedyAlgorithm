<?php

use App\Http\Controllers\GreedyController;

Route::get('/', [GreedyController::class, 'index']);
Route::post('/hitung', [GreedyController::class, 'hitung']);
