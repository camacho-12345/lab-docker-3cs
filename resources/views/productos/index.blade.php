@extends('layouts.app')

@section('title', $tipo == 'materia_prima' ? 'Materia Prima' : 'Lista de Productos')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold">{{ $tipo == 'materia_prima' ? 'Inventario de Materia Prima' : 'Inventario de Productos' }}</h2>
        <p class="text-muted">{{ $tipo == 'materia_prima' ? 'Gestiona los insumos y materias primas.' : 'Gestiona el catálogo de productos terminados.' }}</p>
    </div>
    <a href="{{ route('productos.create', ['tipo' => $tipo]) }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-2"></i> {{ $tipo == 'materia_prima' ? 'Nueva Materia Prima' : 'Nuevo Producto' }}
    </a>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Código</th>
                        <th>Nombre</th>
                        <th>Descripción</th>
                        <th>Stock</th>
                        <th>Precio</th>
                        <th class="text-end pe-4">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($productos as $producto)
                    <tr>
                        <td class="ps-4 fw-medium">{{ $producto->codigo }}</td>
                        <td>{{ $producto->nombre }}</td>
                        <td class="text-muted">{{ Str::limit($producto->descripcion, 40) }}</td>
                        <td>
                            @if($producto->stock <= 10)
                                <span class="badge bg-danger bg-opacity-10 text-danger">Bajo: {{ $producto->stock }}</span>
                            @else
                                <span class="badge bg-success bg-opacity-10 text-success">{{ $producto->stock }} unidades</span>
                            @endif
                        </td>
                        <td class="fw-bold">${{ number_format($producto->precio, 2) }}</td>
                        <td class="text-end pe-4">
                            <a href="{{ route('productos.edit', $producto) }}" class="btn btn-sm btn-outline-secondary me-1">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('productos.destroy', $producto) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('¿Estás seguro?')">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="bi bi-box-seam d-block mb-3 fs-1 opacity-25"></i>
                            No hay productos registrados aún.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
