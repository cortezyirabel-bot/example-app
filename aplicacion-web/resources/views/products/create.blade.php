@extends('layouts.admin')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-10 col-xl-8">
            <div class="d-flex justify-content-between align-items-center mb-5 animate-fade-in">
                <div>
                    <h1 class="display-6 fw-bold text-gradient mb-1">Nuevo Producto</h1>
                    <p class="text-muted">Completa los datos para registrar un artículo en el inventario.</p>
                </div>
                <a href="{{ route('products.index') }}" class="btn btn-outline-secondary px-4 rounded-pill">
                    <i class="bi bi-arrow-left me-2"></i> Volver
                </a>
            </div>

            <div class="glass-card animate-fade-in" style="animation-delay: 0.1s">
                <div class="card-body p-5">
                    <form action="{{ route('products.store') }}" method="POST">
                        @csrf
                        <div class="mb-4">
                            <label for="nombre" class="form-label fw-bold"><i class="bi bi-tag me-2 text-primary"></i>Nombre
                                del Producto</label>
                            <input type="text" class="form-control form-control-lg @error('nombre') is-invalid @enderror"
                                id="nombre" name="nombre" value="{{ old('nombre') }}" placeholder="Ej: Laptop Gaming Pro"
                                required
                                style="border-radius: 1rem; border: 1px solid var(--glass-border); background: rgba(255,255,255,0.5);">
                            @error('nombre')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row g-4 mb-4">
                            <div class="col-md-6">
                                <label for="precio" class="form-label fw-bold"><i
                                        class="bi bi-currency-dollar me-2 text-primary"></i>Precio de Venta</label>
                                <div class="input-group input-group-lg">
                                    <span class="input-group-text border-0 ps-3 pe-2"
                                        style="background: rgba(255,255,255,0.5); border-radius: 1rem 0 0 1rem;">$</span>
                                    <input type="number" step="0.01"
                                        class="form-control @error('precio') is-invalid @enderror" id="precio" name="precio"
                                        value="{{ old('precio') }}" placeholder="0.00" required
                                        style="border-radius: 0 1rem 1rem 0; border: 1px solid var(--glass-border); background: rgba(255,255,255,0.5);">
                                </div>
                                @error('precio')
                                    <div class="text-danger small mt-2">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="stock" class="form-label fw-bold"><i
                                        class="bi bi-archive me-2 text-primary"></i>Stock Inicial</label>
                                <input type="number"
                                    class="form-control form-control-lg @error('stock') is-invalid @enderror" id="stock"
                                    name="stock" value="{{ old('stock', 0) }}" required
                                    style="border-radius: 1rem; border: 1px solid var(--glass-border); background: rgba(255,255,255,0.5);">
                                @error('stock')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row g-4 mb-4">
                            <div class="col-md-6">
                                <label for="category_id" class="form-label fw-bold"><i
                                        class="bi bi-grid-fill me-2 text-primary"></i>Categoría</label>
                                <select class="form-select form-select-lg @error('category_id') is-invalid @enderror"
                                    id="category_id" name="category_id"
                                    style="border-radius: 1rem; border: 1px solid var(--glass-border); background: rgba(255,255,255,0.5);">
                                    <option value="">Selecciona una categoría...</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                            {{ $category->nombre }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('category_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="estado" class="form-label fw-bold"><i
                                        class="bi bi-toggle-on me-2 text-primary"></i>Estado</label>
                                <select class="form-select form-select-lg" id="estado" name="estado"
                                    style="border-radius: 1rem; border: 1px solid var(--glass-border); background: rgba(255,255,255,0.5);">
                                    <option value="1" {{ old('estado', '1') == '1' ? 'selected' : '' }}>Activo</option>
                                    <option value="0" {{ old('estado') == '0' ? 'selected' : '' }}>Inactivo</option>
                                </select>
                            </div>
                        </div>

                        <div class="d-grid mt-5">
                            <button type="submit" class="btn btn-premium py-3 fs-5">
                                <i class="bi bi-check-circle-fill me-2"></i> Guardar Producto
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection