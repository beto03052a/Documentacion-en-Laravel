@extends('layout')

@section('title', 'Crear Nuevo Producto')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0"> Crear Nuevo Producto</h4>
            </div>
            <div class="card-body">

                <form action="{{ route('products.store') }}" method="POST">
                    @csrf
                    

                    <div class="mb-3">
                        <label for="name" class="form-label fw-bold">
                            Nombre del Producto *
                        </label>
                        <input type="text" 
                               name="name" 
                               id="name"
                               class="form-control @error('name') is-invalid @enderror" 
                               value="{{ old('name') }}"
                               placeholder="Ej: Laptop HP Pavilion"
                               required>
                        @error('name')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>


                    <div class="mb-3">
                        <label for="description" class="form-label fw-bold">
                            Descripción
                        </label>
                        <textarea name="description" 
                                  id="description"
                                  class="form-control @error('description') is-invalid @enderror"
                                  rows="3"
                                  placeholder="Describe el producto...">{{ old('description') }}</textarea>
                        @error('description')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="row">

                        <div class="col-md-4 mb-3">
                            <label for="price" class="form-label fw-bold">
                                Precio ($) *
                            </label>
                            <input type="number" 
                                   name="price" 
                                   id="price"
                                   step="0.01" 
                                   min="0"
                                   class="form-control @error('price') is-invalid @enderror" 
                                   value="{{ old('price', '0.00') }}"
                                   required>
                            @error('price')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>


                        <div class="col-md-4 mb-3">
                            <label for="quantity" class="form-label fw-bold">
                                Cantidad en Stock
                            </label>
                            <input type="number" 
                                   name="quantity" 
                                   id="quantity"
                                   min="0"
                                   class="form-control @error('quantity') is-invalid @enderror" 
                                   value="{{ old('quantity', '0') }}">
                            @error('quantity')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>


                        <div class="col-md-4 mb-3">
                            <label for="sku" class="form-label fw-bold">
                                SKU (Código) *
                            </label>
                            <input type="text" 
                                   name="sku" 
                                   id="sku"
                                   class="form-control @error('sku') is-invalid @enderror" 
                                   value="{{ old('sku') }}"
                                   placeholder="Ej: PROD-001"
                                   required>
                            @error('sku')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <label for="category" class="form-label fw-bold">
                                Categoría
                            </label>
                            <select name="category" 
                                    id="category"
                                    class="form-select">
                                <option value="general" {{ old('category') == 'general' ? 'selected' : '' }}>
                                    General
                                </option>
                                <option value="electronics" {{ old('category') == 'electronics' ? 'selected' : '' }}>
                                    Electrónica
                                </option>
                                <option value="clothing" {{ old('category') == 'clothing' ? 'selected' : '' }}>
                                    Ropa
                                </option>
                                <option value="food" {{ old('category') == 'food' ? 'selected' : '' }}>
                                    Alimentos
                                </option>
                                <option value="home" {{ old('category') == 'home' ? 'selected' : '' }}>
                                    Hogar
                                </option>
                            </select>
                        </div>


                        <div class="col-md-6 mb-3">
                            <label for="status" class="form-label fw-bold">
                                Estado
                            </label>
                            <select name="status" 
                                    id="status"
                                    class="form-select">
                                <option value="active" selected>Activo</option>
                                <option value="inactive">Inactivo</option>
                                <option value="discontinued">Descontinuado</option>
                            </select>
                        </div>
                    </div>


                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <a href="{{ route('products.index') }}" 
                           class="btn btn-secondary">
                             Cancelar
                        </a>
                        <button type="submit" class="btn btn-primary">
                             Guardar Producto
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>
@endsection
