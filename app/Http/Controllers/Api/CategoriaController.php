<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCategoriaRequest;
use App\Http\Requests\UpdateCategoriaRequest;
use App\Models\Categoria;
use Illuminate\Database\QueryException;
use OpenApi\Attributes as OA;

class CategoriaController extends Controller
{
    #[OA\Get(
        path: '/api/categorias',
        summary: 'Listar categorías',
        tags: ['Categorías'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Lista de categorías'
            )
        ]
    )]
    public function index()
    {
        $categorias = Categoria::with('productos')->get();

        return response()->json($categorias, 200);
    }

    #[OA\Post(
        path: '/api/categorias',
        summary: 'Crear categoría',
        tags: ['Categorías'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: 'object',
                required: ['nombre'],
                properties: [
                    new OA\Property(
                        property: 'nombre',
                        type: 'string',
                        example: 'Bebidas'
                    ),
                    new OA\Property(
                        property: 'descripcion',
                        type: 'string',
                        nullable: true,
                        example: 'Productos de bebidas'
                    )
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'Categoría creada correctamente'
            ),
            new OA\Response(
                response: 422,
                description: 'Error de validación'
            )
        ]
    )]
    public function store(StoreCategoriaRequest $request)
    {
        $datos = $request->validated();

        $categoria = Categoria::create($datos);

        return response()->json([
            'mensaje' => 'Categoría creada correctamente',
            'categoria' => $categoria
        ], 201);
    }

    #[OA\Get(
        path: '/api/categorias/{categoria}',
        summary: 'Consultar una categoría',
        tags: ['Categorías'],
        parameters: [
            new OA\Parameter(
                name: 'categoria',
                in: 'path',
                required: true,
                schema: new OA\Schema(type: 'integer')
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Categoría encontrada'
            ),
            new OA\Response(
                response: 404,
                description: 'Categoría no encontrada'
            )
        ]
    )]
    public function show(Categoria $categoria)
    {
        return response()->json(
            $categoria->load('productos'),
            200
        );
    }

    #[OA\Put(
        path: '/api/categorias/{categoria}',
        summary: 'Actualizar categoría',
        tags: ['Categorías'],
        parameters: [
            new OA\Parameter(
                name: 'categoria',
                in: 'path',
                required: true,
                schema: new OA\Schema(type: 'integer')
            )
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: 'object',
                properties: [
                    new OA\Property(
                        property: 'nombre',
                        type: 'string',
                        example: 'Abarrotes'
                    ),
                    new OA\Property(
                        property: 'descripcion',
                        type: 'string',
                        nullable: true,
                        example: 'Productos de abarrotes'
                    )
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Categoría actualizada correctamente'
            ),
            new OA\Response(
                response: 422,
                description: 'Error de validación'
            )
        ]
    )]
    public function update(
        UpdateCategoriaRequest $request,
        Categoria $categoria
    ) {
        $datos = $request->validated();

        $categoria->update($datos);

        return response()->json([
            'mensaje' => 'Categoría actualizada correctamente',
            'categoria' => $categoria
        ], 200);
    }

    #[OA\Delete(
        path: '/api/categorias/{categoria}',
        summary: 'Eliminar categoría',
        tags: ['Categorías'],
        parameters: [
            new OA\Parameter(
                name: 'categoria',
                in: 'path',
                required: true,
                schema: new OA\Schema(type: 'integer')
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Categoría eliminada correctamente'
            ),
            new OA\Response(
                response: 409,
                description: 'No se puede eliminar porque tiene productos relacionados'
            ),
            new OA\Response(
                response: 404,
                description: 'Categoría no encontrada'
            )
        ]
    )]
    public function destroy(Categoria $categoria)
    {
        if ($categoria->productos()->exists()) {
            return response()->json([
                'mensaje' => 'No se puede eliminar la categoría porque tiene productos relacionados.'
            ], 409);
        }

        $categoria->delete();

        return response()->json([
            'mensaje' => 'Categoría eliminada correctamente'
        ], 200);
    }
}



