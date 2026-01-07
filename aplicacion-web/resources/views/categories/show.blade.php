@extends('layouts.admin')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-10 col-xl-8">
            <div class="d-flex justify-content-between align-items-center mb-5 animate-fade-in">
                <div>
                    <h1 class="display-6 fw-bold text-gradient mb-1">{{ $category->nombre }}</h1>
                    <p class="text-muted">Detalles de la categoría y productos vinculados.</p>
                </div>
                <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary px-4 rounded-pill">
                    <i class="bi bi-arrow-left me-2"></i> Volver
                </a>
            </div>

            <div class="glass-card animate-fade-in mb-5" style="animation-delay: 0.1s">
                <div class="p-5">
                    <div class="row align-items-center">
                        <div class="col-md-2 text-center text-md-start mb-4 mb-md-0">
                            <div class="d-inline-flex p-4 rounded-4 bg-primary bg-opacity-10 text-primary">
                                <i class="bi bi-tag-fill fs-1"></i>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <h4 class="fw-bold mb-1">Información General</h4>
                            <p class="text-muted mb-0">{{ $category->descripcion ?: 'Sin descripción detallada.' }}</p>
                        </div>
                        <div class="col-md-4 text-md-end mt-4 mt-md-0">
                            <div class="d-flex gap-2 justify-content-md-end">
                                <a href="{{ route('categories.edit', $category) }}" class="btn btn-warning px-4 rounded-3">
                                    <i class="bi bi-pencil-fill me-1"></i> Editar
                                </a>
                                <form action="{{ route('categories.destroy', $category) }}" method="POST"
                                    onsubmit="return confirm('¿Eliminar esta categoría?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger px-4 rounded-3">
                                        <i class="bi bi-trash-fill"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mb-4 d-flex align-items-center gap-2 animate-fade-in" style="animation-delay: 0.2s">
                <i class="bi bi-box-fill text-primary"></i>
                <h4 class="fw-bold mb-0">Productos en esta categoría</h4>
            </div>

            <div class="glass-card animate-fade-in" style="animation-delay: 0.3s">
                <div class="p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 border-0">
                            <thead class="bg-light">
                                <tr class="text-muted small">
                                    <th class="ps-4 py-3">PRODUCTO</th>
                                    <th class="py-3">PRECIO</th>
                                    <th class="py-3">STOCK</th>
                                    <th class="text-end pe-4 py-3">DETALLES</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($category->products as $product)
                                    <tr class="border-transparent">
                                        <td class="ps-4 fw-bold text-dark">{{ $product->nombre }}</td>
                                        <td>${{ number_format($product->precio, 2) }}</td>
                                        <td>
                                            <span
                                                class="badge rounded-pill {{ $product->stock > 5 ? 'bg-success-subtle text-success' : 'bg-warning-subtle text-warning' }} px-3">
                                                {{ $product->stock }} un.
                                            </span>
                                        </td>
                                        <td class="text-end pe-4">
                                            <a href="{{ route('products.show', $product) }}"
                                                class="btn btn-sm btn-light rounded-circle p-2">
                                                <i class="bi bi-chevron-right"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-5 text-muted">No hay productos registrados en esta
                                            categoría todavía.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection