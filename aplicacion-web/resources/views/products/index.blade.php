@extends('layouts.admin')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-5 animate-fade-in">
        <div>
            <h1 class="display-6 fw-bold text-gradient mb-1">Productos</h1>
            <p class="text-muted">Gestiona el inventario de tu negocio.</p>
        </div>
        <a href="{{ route('products.create') }}" class="btn btn-premium px-4">
            <i class="bi bi-plus-lg me-2"></i> Nuevo Producto
        </a>
    </div>

    <div class="glass-card animate-fade-in" style="animation-delay: 0.1s">
        <div class="p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 border-0">
                    <thead class="bg-light">
                        <tr class="text-muted small">
                            <th class="ps-4 py-3">PRODUCTO</th>
                            <th class="py-3">CATEGORÍA</th>
                            <th class="py-3">PRECIO</th>
                            <th class="py-3">ESTADO</th>
                            <th class="text-end pe-4 py-3">ACCIONES</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($products as $product)
                            <tr class="border-transparent">
                                <td class="ps-4">
                                    <div class="fw-bold">{{ $product->nombre }}</div>
                                    <small class="text-muted">Stock: {{ $product->stock }} un.</small>
                                </td>
                                <td>
                                    <span class="badge rounded-pill bg-indigo-100 text-primary fw-600 px-3">
                                        {{ $product->category->nombre ?? 'General' }}
                                    </span>
                                </td>
                                <td class="fw-bold text-dark">${{ number_format($product->precio, 2) }}</td>
                                <td>
                                    @if($product->estado)
                                        <span class="badge rounded-pill bg-success-subtle text-success px-3">Activo</span>
                                    @else
                                        <span class="badge rounded-pill bg-danger-subtle text-danger px-3">Inactivo</span>
                                    @endif
                                </td>
                                <td class="text-end pe-4">
                                    <div class="d-flex justify-content-end gap-2">
                                        <a href="{{ route('products.show', $product) }}"
                                            class="btn btn-sm btn-outline-primary rounded-3">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('products.edit', $product) }}"
                                            class="btn btn-sm btn-outline-warning rounded-3">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('products.destroy', $product) }}" method="POST"
                                            onsubmit="return confirm('¿Eliminar este producto?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger rounded-3">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
@endsection