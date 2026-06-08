<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Venta;
use App\Models\Produccion;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProductos = Producto::count();
        $ventasHoy = Venta::whereDate('fecha', today())->sum('total');
        $produccionActiva = Produccion::where('estado', 'En proceso')->count();
        $stockBajoCount = Producto::where('stock', '<', 10)->count();
        $productosBajoStock = Producto::where('stock', '<', 10)->take(5)->get();

        // Datos para gráfico (Ventas últimos 7 días)
        $ventasUltimos7Dias = Venta::selectRaw('DATE(fecha) as date, SUM(total) as total')
            ->groupBy('date')
            ->orderBy('date', 'desc')
            ->take(7)
            ->get();

        return view('dashboard.index', compact(
            'totalProductos', 
            'ventasHoy', 
            'produccionActiva', 
            'stockBajoCount',
            'productosBajoStock',
            'ventasUltimos7Dias'
        ));
    }
}
