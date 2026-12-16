<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProductoController extends Controller
{
    // CONSULTAR TODOS LOS PRODUCTOS
    public function index()
    {
        $productos = Producto::with(['categoria', 'caducidades'])->get();

        return response()->json([
            'mensaje' => 'Lista de productos',
            'productos' => $productos
        ], 200);
    }

    // REGISTRAR UN PRODUCTO
    public function store(Request $request)
    {
        $datos = $request->validate([
            'categoria_id' => 'required|exists:categorias,id',
            'nombre' => 'required|string|max:150',
            'codigo_barras' => 'required|string|max:50|unique:productos,codigo_barras',
            'precio' => 'required|numeric|min:0',
        ]);

        $producto = Producto::create($datos);

        return response()->json([
            'mensaje' => 'Producto registrado correctamente',
            'producto' => $producto->load('categoria')
        ], 201);
    }

    // CONSULTAR UN PRODUCTO
    public function show(string $id)
    {
        $producto = Producto::with(['categoria', 'caducidades'])
            ->findOrFail($id);

        return response()->json([
            'producto' => $producto
        ], 200);
    }

    // ACTUALIZAR UN PRODUCTO
    public function update(Request $request, string $id)
    {
        $producto = Producto::findOrFail($id);

        $datos = $request->validate([
            'categoria_id' => 'sometimes|required|exists:categorias,id',
            'nombre' => 'sometimes|required|string|max:150',
            'codigo_barras' => [
                'sometimes',
                'required',
                'string',
                'max:50',
                Rule::unique('productos', 'codigo_barras')
                    ->ignore($producto->id),
            ],
            'precio' => 'sometimes|required|numeric|min:0',
        ]);

        $producto->update($datos);

        return response()->json([
            'mensaje' => 'Producto actualizado correctamente',
            'producto' => $producto->load('categoria')
        ], 200);
    }

    // ELIMINAR UN PRODUCTO
    public function destroy(string $id)
    {
        $producto = Producto::findOrFail($id);

        if ($producto->caducidades()->exists()) {
            return response()->json([
                'mensaje' => 'No se puede eliminar porque tiene caducidades registradas'
            ], 409);
        }

        $producto->delete();

        return response()->json([
            'mensaje' => 'Producto eliminado correctamente'
        ], 200);
    }
}