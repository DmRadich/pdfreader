<?php

use App\Http\Controllers\DocumentController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DocumentController::class, 'index']);
Route::get('/template/{name}', [DocumentController::class, 'form']);
Route::post('/generate/{name}', [DocumentController::class, 'generate']);
