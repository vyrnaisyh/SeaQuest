<?php

use App\Http\Controllers\Api\HewanController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/hewan', [HewanController::class, 'index']);
Route::post('/hewan', [HewanController::class, 'store']);
Route::get('/hewan/{slug}', [HewanController::class, 'show']);
Route::match(['put', 'patch'], '/hewan/{slug}', [HewanController::class, 'update']);
Route::delete('/hewan/{slug}', [HewanController::class, 'destroy']);
Route::post('/hewan/{slug}/gambar', [HewanController::class, 'gambar']);