@extends('layout')

@section('title', 'Listado de Productos')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1> Listado de Productos</h1>
    <a href="{{ route('products.create') }}" class="btn btn-primary">
        + Agregar Producto
    </a>
</div>

@if(count($products) > 0)
<div class="table-responsive">
    <table class="table table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>SKU</th>
                <th>Nombre</th>
                <th>Categoría</th>
                <th>Precio</th>
                <th>Cantidad</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $product)
            <tr>
                <td>{{ $product->id }}</td>
                <td><code>{{ $product->sku }}</code></td>
                <td><strong>{{ $product->name }}</strong></td>
                <td>
                    <span class="badge bg-info">{{ $product->category }}</span>
                </td>
                <td class="text-success fw-bold">
                    ${{ number_format($product->price, 2) }}
                </td>
                <td>{{ $product->quantity }}</td>
                <td>
                    @switch($product->status)
                        @case('active')
                            <span class="badge bg-success">Activo</span>
                            @break
                        @case('inactive')
                            <span class="badge bg-warning text-dark">Inactivo</span>
                            @break
                        @case('discontinued')
                            <span class="badge bg-danger">Descontinuado</span>
                            @break
                    @endswitch
                </td>
                <td>
                    <div class="btn-group btn-group-sm">
                        <a href="{{ route('products.show', $product) }}" 
                           class="btn btn-info" title="Ver detalles">
                            Ver
                        </a>
                        
                        <a href="{{ route('products.edit', $product) }}" 
                           class="btn btn-warning" title="Editar">
                            Editar
                        </a>
                        
                        <form action="{{ route('products.destroy', $product) }}" 
                              method="POST" 
                              style="display: inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    class="btn btn-danger" 
                                    onclick="return confirm('¿Estás seguro de eliminar este producto?')"
                                    title="Eliminar">
                                Eliminar
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@else
<div class="alert alert-info text-center">
    <h4>No hay productos registrados</h4>
    <p>Comienza agregando tu primer producto</p>
    <a href="{{ route('products.create') }}" class="btn btn-primary">
        + Crear Primer Producto
    </a>
</div>
@endif
@endsection