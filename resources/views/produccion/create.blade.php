@extends('layouts.app')

@section('title', 'Nueva Orden de Producción')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold">Nueva Orden de Producción</h2>
            <a href="{{ route('produccion.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-2"></i> Volver
            </a>
        </div>

        <div class="card shadow-sm">
            <div class="card-body p-4">
                <form action="{{ route('produccion.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Producto a Fabricar</label>
                        <select name="producto_id" class="form-select @error('producto_id') is-invalid @enderror" required>
                            <option value="">Seleccione un producto...</option>
                            @foreach($productos as $producto)
                                <option value="{{ $producto->id }}">{{ $producto->nombre }} (Stock actual: {{ $producto->stock }})</option>
                            @endforeach
                        </select>
                        @error('producto_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Cantidad</label>
                        <input type="number" name="cantidad" class="form-control @error('cantidad') is-invalid @enderror" min="1" placeholder="0" required>
                        @error('cantidad') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="d-grid mt-4">
                        <button type="submit" class="btn btn-warning py-2 fw-bold">
                            <i class="bi bi-gear-fill me-2"></i> Crear Orden de Producción
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
