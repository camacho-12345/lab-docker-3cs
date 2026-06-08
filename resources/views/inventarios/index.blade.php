@extends('layouts.app')

@section('title', 'Historial de Inventario')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-0">Historial de Movimientos (Kardex)</h2>
        <p class="text-muted">Registro detallado de entradas y salidas de productos.</p>
    </div>
    <a href="{{ route('inventarios.create') }}" class="btn btn-primary shadow-sm">
        <i class="bi bi-plus-lg me-2"></i> Nuevo Movimiento
    </a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4">Fecha</th>
                        <th>Producto</th>
                        <th>Tipo</th>
                        <th>Cantidad</th>
                        <th>Descripción</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($movimientos as $movimiento)
                    <tr>
                        <td class="ps-4 text-muted small">
                            {{ $movimiento->fecha }}
                        </td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="stats-icon bg-light text-primary me-2" style="width: 32px; height: 32px; font-size: 0.9rem;">
                                    <i class="bi bi-box"></i>
                                </div>
                                <div>
                                    <span class="fw-semibold">{{ $movimiento->producto->nombre }}</span><br>
                                    <small class="text-muted">{{ $movimiento->producto->codigo }}</small>
                                </div>
                            </div>
                        </td>
                        <td>
                            @if($movimiento->tipo_movimiento == 'entrada')
                                <span class="badge bg-success-subtle text-success px-3 py-2 rounded-pill">
                                    <i class="bi bi-arrow-down-left me-1"></i> Entrada
                                </span>
                            @else
                                <span class="badge bg-danger-subtle text-danger px-3 py-2 rounded-pill">
                                    <i class="bi bi-arrow-up-right me-1"></i> Salida
                                </span>
                            @endif
                        </td>
                        <td class="fw-bold {{ $movimiento->tipo_movimiento == 'entrada' ? 'text-success' : 'text-danger' }}">
                            {{ $movimiento->tipo_movimiento == 'entrada' ? '+' : '-' }}{{ $movimiento->cantidad }}
                        </td>
                        <td>
                            <span class="text-muted small">{{ $movimiento->descripcion ?: '-' }}</span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-5">
                            <i class="bi bi-inbox text-muted display-4 mb-3 d-block"></i>
                            <p class="text-muted">No hay movimientos registrados.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
