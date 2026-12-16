<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Categoria;
use Illuminate\Http\Request;

class CategoriaController extends Controller
{
    // Mostrar todas las categorías
    public function index()
    {
        $categorias = Categoria::with('productos')->get();

        return response()->json($categorias);
    }

    // Registrar una categoría
    public function store(Request $request)
    {
        $datos = $request->validate([
            'nombre' => 'required|string|max:255|unique:categorias,nombre',
            'descripcion' => 'nullable|string',
        ]);

        $categoria = Categoria::create($datos);

        return response()->json([
            'mensaje' => 'Categoría creada correctamente',
            'categoria' => $categoria
        ], 201);
    }

    // Mostrar una categoría
    public function show(string $id)
    {
        $categoria = Categoria::with('productos')->findOrFail($id);

        return response()->json($categoria);
    }

    // Actualizar una categoría
    public function update(Request $request, string $id)
    {
        $categoria = Categoria::findOrFail($id);

        $datos = $request->validate([
            'nombre' => 'sometimes|required|string|max:255|unique:categorias,nombre,' . $id,
            'descripcion' => 'nullable|string',
        ]);

        $categoria->update($datos);

        return response()->json([
            'mensaje' => 'Categoría actualizada correctamente',
            'categoria' => $categoria
        ]);
    }

    // Eliminar una categoría
    public function destroy(string $id)
    {
        $categoria = Categoria::findOrFail($id);

        if ($categoria->productos()->exists()) {
            return response()->json([
                'mensaje' => 'No se puede eliminar porque tiene productos relacionados'
            ], 409);
        }

        $categoria->delete();

        return response()->json([
            'mensaje' => 'Categoría eliminada correctamente'
        ]);
    }
}