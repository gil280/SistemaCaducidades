<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\CategoriaController;
use App\Http\Controllers\Api\ProductoController;
use App\Http\Controllers\Api\CaducidadController;

// ==========================================
// RUTAS API - SISTEMA DE CADUCIDADES
// ==========================================

// CRUD DE CATEGORÍAS
Route::apiResource('categorias', CategoriaController::class);

// CRUD DE PRODUCTOS
Route::apiResource('productos', ProductoController::class);

// CRUD DE CADUCIDADES
Route::apiResource('caducidades', CaducidadController::class);