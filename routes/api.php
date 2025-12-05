<?php

use App\Http\Controllers\Api\LibroController as ApiLibroController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\Libro;

Route::get('/libros', [ApiLibroController::class, 'index']);
Route::get('/libros/{id}', [ApiLibroController::class, 'show']);
Route::post('/libros', [ApiLibroController::class, 'store']);
Route::put('/libros/{id}', [ApiLibroController::class, 'update']);
Route::delete('/libros/{id}', [ApiLibroController::class, 'destroy']);
