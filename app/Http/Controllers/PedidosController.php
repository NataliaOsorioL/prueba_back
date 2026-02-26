<?php

namespace App\Http\Controllers;

use App\Models\Pedidos;
use App\Models\PedidosDetalles;
use App\Models\Productos;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PedidosController extends Controller
{
    public function index()
    {
        return Pedidos::with(['cliente', 'detalles.producto'])->get();
    }

    public function store(Request $request)
    {
        $request->validate([
            'cliente_id' => 'required|exists:clientes,id',
            'productos' => 'required|array|min:1',
            'productos.*.id' => 'required|exists:productos,id',
            'productos.*.cantidad' => 'required|integer|min:1',
        ]);

        DB::beginTransaction();
        try {
            $total = 0;

            $pedido = Pedidos::create([
                'cliente_id' => $request->cliente_id,
                'fecha' => now(),
                'total' => 0,
            ]);

            foreach ($request->productos as $p) {
                $producto = Productos::findOrFail($p['id']);

                if ($producto->stock < $p['cantidad']) {
                    throw new \Exception("Stock insuficiente para {$producto->nombre}");
                }

                $producto->stock -= $p['cantidad'];
                $producto->save();

                PedidosDetalles::create([
                    'pedido_id' => $pedido->id,
                    'producto_id' => $producto->id,
                    'cantidad' => $p['cantidad'],
                    'precio_unitario' => $producto->precio,
                ]);

                $total += $producto->precio * $p['cantidad'];
            }

            $pedido->total = $total;
            $pedido->save();

            DB::commit();
            return response()->json($pedido->load('detalles.producto'), 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }
}