<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\CategoriaController;
use App\Http\Controllers\Api\ProductoController;
use App\Http\Controllers\Api\CaducidadController;




Route::apiResource('categorias', CategoriaController::class);

Route::apiResource('productos', ProductoController::class);

Route::apiResource('caducidades', CaducidadController::class);