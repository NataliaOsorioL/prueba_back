<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductosController;
use App\Http\Controllers\ClientesController;
use App\Http\Controllers\PedidosController;

Route::apiResource('productos', ProductosController::class);
Route::apiResource('clientes', ClientesController::class);
Route::get('pedidos', [PedidosController::class, 'index']);
Route::post('pedidos', [PedidosController::class, 'store']);
Route::patch('productos/{id}/stock', [ProductosController::class, 'actualizarStock']);