<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LibroController;
use App\Http\Controllers\PrestamoController;
use App\Http\Controllers\UsuarioController; // <-- AÑADE ESTA LÍNEA

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::apiResource('libros', LibroController::class);
Route::apiResource('prestamos', PrestamoController::class);
Route::apiResource('usuarios', UsuarioController::class); // <-- Y AÑADE ESTA OTRA