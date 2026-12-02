<?php

namespace App\Http\Controllers\Api;

use App\Exceptions\StockInsuficienteException;
use App\Http\Controllers\Controller;
use App\Services\MovimientoStockService;
use Illuminate\Http\Request;

class MovimientoController extends Controller
{
    /**
     * Sesión 05, reto 3: la segunda puerta.
     * Mismas 4 reglas que movimiento-registrar y ninguna regla de stock aquí:
     * todo lo decide MovimientoStockService.
     */
    public function store(Request $request, MovimientoStockService $servicio)
    {
        $datos = $request->validate([
            'producto_id' => ['required', 'exists:productos,id'],
            'almacen_id' => ['required', 'exists:almacenes,id'],
            'tipo' => ['required', 'in:entrada,salida'],
            'cantidad' => ['required', 'integer', 'min:1'],
        ]);

        try {
            $movimiento = $servicio->registrar(
                $datos['producto_id'],
                $datos['almacen_id'],
                $datos['tipo'],
                $datos['cantidad'],
                $request->user()->id,
            );

            return response()->json($movimiento, 201);
        } catch (StockInsuficienteException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }
    }
}
