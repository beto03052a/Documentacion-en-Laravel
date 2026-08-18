@extends('layout')

@section('title', "Producto: {$product->name}")

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow">
            <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
                <h4 class="mb-0"> Detalles del Producto</h4>
                <span class="badge bg-light text-dark">#{{ $product->id }}</span>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>Nombre:</strong>
                        <p class="text-muted">{{ $product->name }}</p>
                    </div>
                    <div class="col-md-6">
                        <strong>SKU:</strong>
                        <p><code>{{ $product->sku }}</code></p>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>Precio:</strong>
                        <p class="text-success fs-5 fw-bold">
                            ${{ number_format($product->price, 2) }}
                        </p>
                    </div>
                    <div class="col-md-6">
                        <strong>Cantidad disponible:</strong>
                        <p>{{ $product->quantity }} unidades</p>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>Categoría:</strong>
                        <p>
                            <span class="badge bg-secondary">{{ $product->category }}</span>
                        </p>
                    </div>
                    <div class="col-md-6">
                        <strong>Estado:</strong>
                        <p>
                            @if($product->status == 'active')
                                <span class="badge bg-success">Activo</span>
                            @elseif($product->status == 'inactive')
                                <span class="badge bg-warning text-dark">Inactivo</span>
                            @else
                                <span class="badge bg-danger">Descontinuado</span>
                            @endif
                        </p>
                    </div>
                </div>

                <div class="mb-3">
                    <strong>Descripción:</strong>
                    <p class="text-muted">
                        {{ $product->description ?? 'Sin descripción' }}
                    </p>
                </div>

                <hr>

                <div class="row">
                    <div class="col-md-6">
                        <small class="text-muted">
                            Creado: {{ $product->created_at->format('d/m/Y H:i:s') }}
                        </small>
                    </div>
                    <div class="col-md-6 text-end">
                        <small class="text-muted">
                            Actualizado: {{ $product->updated_at->format('d/m/Y H:i:s') }}
                        </small>
                    </div>
                </div>
            </div>
            <div class="card-footer d-flex justify-content-between">
                <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">
                    ← Volver al listado
                </a>
                <div>
                    <a href="{{ route('products.edit', $product) }}" 
                       class="btn btn-warning">
                         Editar
                    </a>
                    <form action="{{ route('products.destroy', $product) }}" 
                          method="POST" 
                          style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                                class="btn btn-danger"
                                onclick="return confirm('¿Confirmar eliminación?')">
                             Eliminar
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection