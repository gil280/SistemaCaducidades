<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategoriaController;
use App\Http\Controllers\Api\ProductoController;
use App\Http\Controllers\Api\CaducidadController;


Route::options('/{any}', function () {
    return response()->noContent();
})->where('any', '.*');


Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);


Route::middleware('auth:sanctum')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout']);


    Route::get('/categorias', [CategoriaController::class, 'index'])
        ->middleware('permission:ver-categorias');

    Route::get('/categorias/{categoria}', [CategoriaController::class, 'show'])
        ->middleware('permission:ver-categorias');

    Route::post('/categorias', [CategoriaController::class, 'store'])
        ->middleware('permission:crear-categorias');

    Route::put('/categorias/{categoria}', [CategoriaController::class, 'update'])
        ->middleware('permission:editar-categorias');

    Route::patch('/categorias/{categoria}', [CategoriaController::class, 'update'])
        ->middleware('permission:editar-categorias');

    Route::delete('/categorias/{categoria}', [CategoriaController::class, 'destroy'])
        ->middleware('permission:eliminar-categorias');

    Route::get('/productos', [ProductoController::class, 'index'])
        ->middleware('permission:ver-productos');

    Route::get('/productos/{producto}', [ProductoController::class, 'show'])
        ->middleware('permission:ver-productos');

    Route::post('/productos', [ProductoController::class, 'store'])
        ->middleware('permission:crear-productos');

    Route::put('/productos/{producto}', [ProductoController::class, 'update'])
        ->middleware('permission:editar-productos');

    Route::patch('/productos/{producto}', [ProductoController::class, 'update'])
        ->middleware('permission:editar-productos');

    Route::delete('/productos/{producto}', [ProductoController::class, 'destroy'])
        ->middleware('permission:eliminar-productos');

    Route::get('/caducidades', [CaducidadController::class, 'index'])
        ->middleware('permission:ver-caducidades');

    Route::get('/caducidades/{caducidade}', [CaducidadController::class, 'show'])
        ->middleware('permission:ver-caducidades');

    Route::post('/caducidades', [CaducidadController::class, 'store'])
        ->middleware('permission:crear-caducidades');

    Route::put('/caducidades/{caducidade}', [CaducidadController::class, 'update'])
        ->middleware('permission:editar-caducidades');

    Route::patch('/caducidades/{caducidade}', [CaducidadController::class, 'update'])
        ->middleware('permission:editar-caducidades');

    Route::delete('/caducidades/{caducidade}', [CaducidadController::class, 'destroy'])
        ->middleware('permission:eliminar-caducidades');

});