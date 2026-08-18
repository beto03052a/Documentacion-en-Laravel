@extends('layout')

@section('title', "Editar: {$product->name}")

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow">
            <div class="card-header bg-warning text-dark">
                <h4 class="mb-0"> Editar Producto: {{ $product->name }}</h4>
            </div>
            <div class="card-body">

                <form action="{{ route('products.update', $product) }}" method="POST">
                    @csrf
                    @method('PUT')
                    

                    
                    <div class="mb-3">
                        <label for="name" class="form-label fw-bold">Nombre *</label>
                        <input type="text" 
                               name="name" 
                               id="name"
                               class="form-control @error('name') is-invalid @enderror" 
                               value="{{ old('name', $product->name) }}"
                               required>
                        @error('name')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label fw-bold">Descripción</label>
                        <textarea name="description" 
                                  id="description"
                                  class="form-control"
                                  rows="3">{{ old('description', $product->description) }}</textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="price" class="form-label fw-bold">Precio *</label>
                            <input type="number" 
                                   name="price" 
                                   step="0.01" 
                                   min="0"
                                   class="form-control @error('price') is-invalid @enderror" 
                                   value="{{ old('price', $product->price) }}"
                                   required>
                            @error('price')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                            <label for="quantity" class="form-label fw-bold">Cantidad</label>
                            <input type="number" 
                                   name="quantity" 
                                   min="0"
                                   class="form-control"
                                   value="{{ old('quantity', $product->quantity) }}">
                        </div>

                        <div class="col-md-4 mb-3">
                            <label for="sku" class="form-label fw-bold">SKU *</label>
                            <input type="text" 
                                   name="sku" 
                                   class="form-control @error('sku') is-invalid @enderror" 
                                   value="{{ old('sku', $product->sku) }}"
                                   required>
                            @error('sku')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="category" class="form-label fw-bold">Categoría</label>
                            <select name="category" class="form-select">
                                <option value="general" {{ $product->category == 'general' ? 'selected' : '' }}>General</option>
                                <option value="electronics" {{ $product->category == 'electronics' ? 'selected' : '' }}>Electrónica</option>
                                <option value="clothing" {{ $product->category == 'clothing' ? 'selected' : '' }}>Ropa</option>
                                <option value="food" {{ $product->category == 'food' ? 'selected' : '' }}>Alimentos</option>
                                <option value="home" {{ $product->category == 'home' ? 'selected' : '' }}>Hogar</option>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="status" class="form-label fw-bold">Estado</label>
                            <select name="status" class="form-select">
                                <option value="active" {{ $product->status == 'active' ? 'selected' : '' }}>Activo</option>
                                <option value="inactive" {{ $product->status == 'inactive' ? 'selected' : '' }}>Inactivo</option>
                                <option value="discontinued" {{ $product->status == 'discontinued' ? 'selected' : '' }}>Descontinuado</option>
                            </select>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <a href="{{ route('products.show', $product) }}" 
                           class="btn btn-secondary">
                            Cancelar
                        </a>
                        <button type="submit" class="btn btn-primary">
                             Actualizar Producto
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection