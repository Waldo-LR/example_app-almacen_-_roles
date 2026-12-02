<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\MovimientoController;
use App\Http\Controllers\Api\ProductoController;
use Illuminate\Support\Facades\Route;

// Sesiones 08-09: login del API (entrega el token)
Route::post('login', [AuthController::class, 'login']);

// Todo lo demás exige token: sin token responde 401 en JSON
Route::middleware('auth:sanctum')->group(function () {
    Route::post('logout', [AuthController::class, 'logout']);
    // names('api.productos'): sin esto, apiResource registra otra ruta llamada
    // 'productos.index' que pisa a la de web.php y route('productos.index')
    // terminaría apuntando a /api/productos.
    Route::apiResource('productos', ProductoController::class)->names('api.productos');

    // Sesión 05, reto 3: la segunda puerta para registrar movimientos
    Route::post('movimientos', [MovimientoController::class, 'store']);
});
