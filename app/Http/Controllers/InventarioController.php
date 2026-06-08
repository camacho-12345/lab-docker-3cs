<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Inventario;
use App\Models\Producto;

class InventarioController extends Controller
{
    public function index()
    {
        $movimientos = Inventario::with('producto')->orderBy('fecha', 'desc')->get();
        return view('inventarios.index', compact('movimientos'));
    }

    public function create()
    {
        $productos = Producto::all();
        return view('inventarios.create', compact('productos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'producto_id' => 'required|exists:productos,id',
            'tipo_movimiento' => 'required|in:entrada,salida',
            'cantidad' => 'required|integer|min:1',
            'descripcion' => 'nullable|string',
        ]);

        $inventario = Inventario::create([
            'producto_id' => $request->producto_id,
            'tipo_movimiento' => $request->tipo_movimiento,
            'cantidad' => $request->cantidad,
            'descripcion' => $request->descripcion,
            'fecha' => now(),
        ]);

        // Actualizar stock del producto automáticamente
        $producto = Producto::find($request->producto_id);
        if ($request->tipo_movimiento == 'entrada') {
            $producto->increment('stock', $request->cantidad);
        } else {
            $producto->decrement('stock', $request->cantidad);
        }

        return redirect()->route('inventarios.index')->with('success', 'Movimiento de inventario registrado y stock actualizado.');
    }
}
