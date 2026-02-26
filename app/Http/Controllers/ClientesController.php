<?php

namespace App\Http\Controllers;

use App\Models\Clientes;  // <- coincide con el modelo singular
use Illuminate\Http\Request;

class ClientesController extends Controller
{
    public function index() {
        return Clientes::all();
    }

    public function store(Request $request) {
        $data = $request->validate([
            'nombre' => 'required|string',
            'email' => 'required|email|unique:clientes,email',
            'telefono' => 'nullable|string',
        ]);

        return Clientes::create($data);
    }

    public function show($id) {
        return Clientes::findOrFail($id);
    }

    public function update(Request $request, $id) {
        $cliente = Clientes::findOrFail($id);
        $data = $request->validate([
            'nombre' => 'required|string',
            'email' => 'required|email|unique:clientes,email,' . $cliente->id,
            'telefono' => 'nullable|string',
        ]);
        $cliente->update($data);
        return $cliente;
    }

    public function destroy($id) {
        $cliente = Clientes::findOrFail($id);
        $cliente->delete();
        return response()->noContent();
    }
}