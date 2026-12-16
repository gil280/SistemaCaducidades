<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Caducidad;
use Illuminate\Http\Request;

class CaducidadController extends Controller
{
    // CONSULTAR TODAS LAS CADUCIDADES
    public function index()
    {
        $caducidades = Caducidad::with('producto')
            ->orderBy('fecha_caducidad')
            ->get()
            ->map(function ($caducidad) {
                return $this->agregarEstado($caducidad);
            });

        return response()->json([
            'mensaje' => 'Lista de caducidades',
            'caducidades' => $caducidades
        ], 200);
    }

    // REGISTRAR UNA CADUCIDAD
    public function store(Request $request)
    {
        $datos = $request->validate([
            'producto_id' => 'required|exists:productos,id',
            'fecha_caducidad' => 'required|date|after_or_equal:today',
            'cantidad' => 'required|integer|min:1',
        ]);

        $caducidad = Caducidad::create($datos);

        return response()->json([
            'mensaje' => 'Caducidad registrada correctamente',
            'caducidad' => $this->agregarEstado(
                $caducidad->load('producto')
            )
        ], 201);
    }

    // CONSULTAR UNA CADUCIDAD
    public function show(string $id)
    {
        $caducidad = Caducidad::with('producto')
            ->findOrFail($id);

        return response()->json([
            'caducidad' => $this->agregarEstado($caducidad)
        ], 200);
    }

    // ACTUALIZAR UNA CADUCIDAD
    public function update(Request $request, string $id)
    {
        $caducidad = Caducidad::findOrFail($id);

        $datos = $request->validate([
            'producto_id' => 'sometimes|required|exists:productos,id',
            'fecha_caducidad' => 'sometimes|required|date',
            'cantidad' => 'sometimes|required|integer|min:1',
        ]);

        $caducidad->update($datos);

        return response()->json([
            'mensaje' => 'Caducidad actualizada correctamente',
            'caducidad' => $this->agregarEstado(
                $caducidad->load('producto')
            )
        ], 200);
    }

    // ELIMINAR UNA CADUCIDAD
    public function destroy(string $id)
    {
        $caducidad = Caducidad::findOrFail($id);

        $caducidad->delete();

        return response()->json([
            'mensaje' => 'Caducidad eliminada correctamente'
        ], 200);
    }

    // CALCULAR EL ESTADO DE LA CADUCIDAD
    private function agregarEstado(Caducidad $caducidad)
    {
        $hoy = now()->startOfDay();

        $fecha = $caducidad->fecha_caducidad
            ->copy()
            ->startOfDay();

        $dias = (int) $hoy->diffInDays($fecha, false);

        if ($dias < 0) {
            $estado = 'Caducado';
        } elseif ($dias === 0) {
            $estado = 'Vence hoy';
        } elseif ($dias <= 7) {
            $estado = 'Próximo a vencer';
        } else {
            $estado = 'Vigente';
        }

        return [
            'id' => $caducidad->id,
            'producto' => $caducidad->producto,
            'fecha_caducidad' => $fecha->toDateString(),
            'cantidad' => $caducidad->cantidad,
            'dias_restantes' => $dias,
            'estado' => $estado,
        ];
    }
}