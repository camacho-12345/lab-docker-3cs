@extends('layouts.app')

@section('title', 'Nuevo Movimiento')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold mb-0">Registrar Movimiento</h2>
            <a href="{{ route('inventarios.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-2"></i> Volver
            </a>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <form action="{{ route('inventarios.store') }}" method="POST">
                    @csrf
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Producto</label>
                        <select name="producto_id" class="form-select @error('producto_id') is-invalid @enderror" required>
                            <option value="">Seleccione un producto...</option>
                            @foreach($productos as $producto)
                                <option value="{{ $producto->id }}" {{ old('producto_id') == $producto->id ? 'selected' : '' }}>
                                    {{ $producto->nombre }} (Stock: {{ $producto->stock }})
                                </option>
                            @endforeach
                        </select>
                        @error('producto_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Tipo de Movimiento</label>
                            <select name="tipo_movimiento" class="form-select @error('tipo_movimiento') is-invalid @enderror" required>
                                <option value="entrada" {{ old('tipo_movimiento') == 'entrada' ? 'selected' : '' }}>Entrada (+)</option>
                                <option value="salida" {{ old('tipo_movimiento') == 'salida' ? 'selected' : '' }}>Salida (-)</option>
                            </select>
                            @error('tipo_movimiento') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Cantidad</label>
                            <input type="number" name="cantidad" class="form-control @error('cantidad') is-invalid @enderror" value="{{ old('cantidad', 1) }}" min="1" required>
                            @error('cantidad') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Descripción / Observación</label>
                        <textarea name="descripcion" class="form-control" rows="3" placeholder="Ej: Compra a proveedor, Ajuste de inventario, etc...">{{ old('descripcion') }}</textarea>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary py-2 shadow-sm">
                            <i class="bi bi-check-circle me-2"></i> Procesar Movimiento
                        </button>
                    </div>
                </form>
            </div>
        </div>
        
        <div class="alert alert-info mt-4 border-0 shadow-sm d-flex align-items-center">
            <i class="bi bi-info-circle-fill fs-4 me-3 text-primary"></i>
            <div>
                <strong>Importante:</strong> El stock del producto seleccionado se actualizará automáticamente al guardar este movimiento.
            </div>
        </div>
    </div>
</div>
@endsection
