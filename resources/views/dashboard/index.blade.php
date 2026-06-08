@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <h2 class="fw-bold">Panel de Control</h2>
        <p class="text-muted">Resumen general de las operaciones de 3 CS.</p>
    </div>
</div>

<!-- Stats Cards -->
<div class="row">
    <div class="col-md-3">
        <div class="card">
            <div class="card-body stats-card">
                <div>
                    <h6 class="text-muted mb-1">Productos</h6>
                    <h3 class="fw-bold mb-0">{{ $totalProductos }}</h3>
                </div>
                <div class="stats-icon bg-primary text-white bg-opacity-10 text-primary">
                    <i class="bi bi-box-seam-fill text-primary"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card">
            <div class="card-body stats-card">
                <div>
                    <h6 class="text-muted mb-1">Ventas Hoy</h6>
                    <h3 class="fw-bold mb-0">${{ number_format($ventasHoy, 2) }}</h3>
                </div>
                <div class="stats-icon bg-success text-white bg-opacity-10 text-success">
                    <i class="bi bi-currency-dollar text-success"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card">
            <div class="card-body stats-card">
                <div>
                    <h6 class="text-muted mb-1">Producción Activa</h6>
                    <h3 class="fw-bold mb-0">{{ $produccionActiva }}</h3>
                </div>
                <div class="stats-icon bg-warning text-white bg-opacity-10 text-warning">
                    <i class="bi bi-gear-fill text-warning"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card">
            <div class="card-body stats-card">
                <div>
                    <h6 class="text-muted mb-1">Stock Bajo</h6>
                    <h3 class="fw-bold mb-0 text-danger">{{ $stockBajoCount }}</h3>
                </div>
                <div class="stats-icon bg-danger text-white bg-opacity-10 text-danger">
                    <i class="bi bi-exclamation-triangle-fill text-danger"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Chart -->
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Ventas Últimos 7 Días</span>
                <i class="bi bi-graph-up text-primary"></i>
            </div>
            <div class="card-body">
                <canvas id="ventasChart" height="300"></canvas>
            </div>
        </div>
    </div>
    
    <!-- Quick Actions / Status -->
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">Acciones Rápidas</div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    @if(in_array(Auth::user()->role->nombre, ['Administrador', 'Inventario']))
                    <a href="{{ route('productos.create') }}" class="list-group-item list-group-item-action py-3">
                        <i class="bi bi-plus-circle me-2 text-primary"></i> Registrar Producto
                    </a>
                    @endif

                    @if(in_array(Auth::user()->role->nombre, ['Administrador', 'Ventas']))
                    <a href="{{ route('ventas.create') }}" class="list-group-item list-group-item-action py-3">
                        <i class="bi bi-cart-plus me-2 text-success"></i> Nueva Venta
                    </a>
                    @endif

                    @if(in_array(Auth::user()->role->nombre, ['Administrador', 'Producción']))
                    <a href="{{ route('produccion.create') }}" class="list-group-item list-group-item-action py-3">
                        <i class="bi bi-hammer me-2 text-warning"></i> Orden de Producción
                    </a>
                    @endif
                </div>
            </div>
        </div>

        <!-- Low Stock Alerts -->
        <div class="card mt-4 shadow-sm border-0">
            <div class="card-header bg-danger bg-opacity-10 text-danger border-0 fw-bold">
                <i class="bi bi-bell-fill me-2"></i> Alertas de Stock Bajo
            </div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    @forelse($productosBajoStock as $producto)
                    <div class="list-group-item d-flex justify-content-between align-items-center py-3 border-0 border-bottom">
                        <div>
                            <span class="fw-semibold d-block">{{ $producto->nombre }}</span>
                            <small class="text-muted">SKU: {{ $producto->codigo }}</small>
                        </div>
                        <span class="badge bg-danger rounded-pill px-3">{{ $producto->stock }} un.</span>
                    </div>
                    @empty
                    <div class="p-4 text-center text-muted">
                        <i class="bi bi-check-circle text-success fs-2 mb-2 d-block"></i>
                        Todo el stock está correcto.
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    const ctx = document.getElementById('ventasChart').getContext('2d');
    const salesData = @json($ventasUltimos7Dias);
    
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: salesData.map(d => d.date),
            datasets: [{
                label: 'Ventas ($)',
                data: salesData.map(d => d.total),
                borderColor: '#3b82f6',
                backgroundColor: 'rgba(59, 130, 246, 0.1)',
                fill: true,
                tension: 0.4,
                borderWidth: 3,
                pointRadius: 4,
                pointBackgroundColor: '#3b82f6'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: '#f1f5f9' }
                },
                x: {
                    grid: { display: false }
                }
            }
        }
    });
</script>
@endsection
