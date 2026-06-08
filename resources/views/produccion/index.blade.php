@extends('layouts.app')

@section('title', 'Producción')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold">Órdenes de Producción</h2>
        <p class="text-muted">Seguimiento de fabricación y productos terminados.</p>
    </div>
    <button class="btn btn-warning text-dark fw-bold">
        <i class="bi bi-tools me-2"></i> Nueva Orden
    </button>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">ID</th>
                        <th>Producto</th>
                        <th>Cantidad</th>
                        <th>Estado</th>
                        <th>Fecha Inicio</th>
                        <th class="text-end pe-4">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($producciones as $orden)
                    <tr>
                        <td class="ps-4 fw-medium">#{{ $orden->id }}</td>
                        <td>{{ $orden->producto->nombre }}</td>
                        <td>{{ $orden->cantidad }}</td>
                        <td>
                            @if($orden->estado == 'Pendiente')
                                <span class="badge bg-secondary">Pendiente</span>
                            @elseif($orden->estado == 'En proceso')
                                <span class="badge bg-warning text-dark">En proceso</span>
                            @else
                                <span class="badge bg-success">Finalizado</span>
                            @endif
                        </td>
                        <td>{{ $orden->fecha_inicio ?? 'No iniciada' }}</td>
                        <td class="text-end pe-4">
                            <button class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="bi bi-gear-wide-connected d-block mb-3 fs-1 opacity-25"></i>
                            No hay órdenes de producción activas.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
