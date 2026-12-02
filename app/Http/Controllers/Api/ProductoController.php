<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductoRequest;
use App\Http\Resources\ProductoResource;
use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ProductoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $productos = Producto::paginate(5);

        return ProductoResource::collection($productos)
            ->response()->setStatusCode(200);
    }

    /**
     * Store a newly created resource in storage.
     * Matriz de roles: crear productos solo admin
     * (lo revisa StoreProductoRequest::authorize con el Gate es-admin).
     */
    public function store(StoreProductoRequest $request)
    {
        $producto = Producto::create($request->validated());

        return (new ProductoResource($producto))->response()->setStatusCode(201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Producto $producto)
    {
        return $producto;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Producto $producto)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     * Sesiones 08-09: la misma regla que en productos-index.
     */
    public function destroy(Producto $producto)
    {
        Gate::authorize('es-admin');

        // Primero el stock (stock__almacen no tiene cascade);
        // los movimientos se borran solos.
        $producto->cantidad()->delete();
        $producto->delete();

        return response()->json(null, 204);
    }
}
