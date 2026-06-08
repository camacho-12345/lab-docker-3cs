<?php

namespace App\Http\Controllers;

use App\Models\Venta;
use Illuminate\Http\Request;

class VentaController extends Controller
{
    public function index()
    {
        $ventas = Venta::with(['cliente', 'usuario'])->latest()->get();
        return view('ventas.index', compact('ventas'));
    }

    public function create()
    {
        $clientes = \App\Models\Cliente::all();
        $productos = \App\Models\Producto::where('stock', '>', 0)->get();
        return view('ventas.create', compact('clientes', 'productos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'cliente_id' => 'required|exists:clientes,id',
            'producto_id' => 'required|exists:productos,id',
            'cantidad' => 'required|integer|min:1',
        ]);

        $producto = \App\Models\Producto::findOrFail($request->producto_id);

        if ($producto->stock < $request->cantidad) {
            return back()->with('error', 'No hay suficiente stock para realizar la venta.');
        }

        // Registrar Venta
        $venta = Venta::create([
            'cliente_id' => $request->cliente_id,
            'usuario_id' => auth()->id(),
            'total' => $producto->precio * $request->cantidad,
            'fecha' => now(),
        ]);

        // Descontar Stock
        $producto->decrement('stock', $request->cantidad);

        // Registrar Movimiento Inventario
        \App\Models\Inventario::create([
            'producto_id' => $producto->id,
            'tipo_movimiento' => 'salida',
            'cantidad' => $request->cantidad,
            'descripcion' => 'Venta #' . $venta->id,
            'fecha' => now(),
        ]);

        return redirect()->route('ventas.index')->with('success', 'Venta registrada y stock actualizado.');
    }
}
