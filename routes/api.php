<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    
    Route::get('/dashboard', function (Request $request) {
        return response()->json([
            'totalProductos' => 7,
            'ventasHoy' => 1500.50,
            'produccionActiva' => 3,
            'mensaje' => 'Conexión a la API exitosa. Lista para App Nativa.'
        ]);
    });
});
