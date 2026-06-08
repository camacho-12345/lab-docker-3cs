<?php

namespace App\Http\Controllers;

use App\Models\Produccion;
use Illuminate\Http\Request;

class ProduccionController extends Controller
{
    public function index()
    {
        $producciones = Produccion::with('producto')->latest()->get();
        return view('produccion.index', compact('producciones'));
    }

    public function create()
    {
        $productos = \App\Models\Producto::all();
        return view('produccion.create', compact('productos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'producto_id' => 'required|exists:productos,id',
            'cantidad' => 'required|integer|min:1',
        ]);

        Produccion::create([
            'producto_id' => $request->producto_id,
            'cantidad' => $request->cantidad,
            'estado' => 'Pendiente',
            'fecha_inicio' => now(),
        ]);

        return redirect()->route('produccion.index')->with('success', 'Orden de producción creada.');
    }
}
