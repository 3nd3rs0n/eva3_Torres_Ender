<?php

use App\Http\Controllers\ClientController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/health', [ClientController::class, 'index']);

Route::get('/health/{id}', [ClientController::class, 'show']);

Route::post('/health', [ClientController:: class, 'store']);

Route::put('/health/{id}', [ClientController:: class, 'update']);

Route::delete('/health/{id}', [ClientController:: class, 'destroy']);

