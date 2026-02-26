<?php

namespace App\Http\Controllers;

use App\Models\Productos;
use Illuminate\Http\Request;

class ProductosController extends Controller
{
    public function index()
    {
        return response()->json(Productos::all());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre'      => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'precio'      => 'required|numeric|min:0',
            'stock'       => 'required|integer|min:0', 
        ]);

        $producto = Productos::create($data);

        return response()->json($producto, 201);
    }

    public function show($id)
    {
        return response()->json(Productos::findOrFail($id));
    }

    public function update(Request $request, $id)
    {
        $producto = Productos::findOrFail($id);

        $data = $request->validate([
            'nombre'      => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'precio'      => 'required|numeric|min:0',
            'stock'       => 'required|integer|min:0',
        ]);

        $producto->update($data);

        return response()->json($producto);
    }

    public function destroy($id)
    {
        $producto = Productos::findOrFail($id);
        $producto->delete();

        return response()->json(["mensaje" => "Producto eliminado"]);
    }

    
    public function ajustarStock(Request $request, $id)
    {
        $request->validate([
            'nuevo_stock' => 'required|integer|min:0'
        ]);

        $producto = Productos::findOrFail($id);
        $producto->stock = $request->nuevo_stock;
        $producto->save();

        return response()->json([
            "mensaje" => "Stock actualizado manualmente",
            "producto" => $producto
        ]);
    }
}