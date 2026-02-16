<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\BasinController;

Route::get('/basins', [BasinController::class, 'index']);
Route::post('/basins', [BasinController::class, 'store']);
Route::put('/basins/{id}', [BasinController::class, 'update']);
Route::delete('/basins/{id}', [BasinController::class, 'destroy']);
Route::post('/basins/{id}/restore', [BasinController::class, 'restore']);
