<?php

use Illuminate\Support\Facades\Route;
use App\Models\Producto;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/productos', function () {
    return response()->json(
        Producto::with(['categoria', 'caducidades'])->get()
    );
});