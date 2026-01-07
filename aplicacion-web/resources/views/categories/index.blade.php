@extends('layouts.admin')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-5 animate-fade-in">
        <div>
            <h1 class="display-6 fw-bold text-gradient mb-1">Categorías</h1>
            <p class="text-muted">Organiza tus productos por grupos.</p>
        </div>
        <a href="{{ route('categories.create') }}" class="btn btn-premium px-4">
            <i class="bi bi-tag-fill me-2"></i> Nueva Categoría
        </a>
    </div>

    <div class="glass-card animate-fade-in" style="animation-delay: 0.1s">
        <div class="p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 border-0">
                    <thead class="bg-light">
                        <tr class="text-muted small">
                            <th class="ps-4 py-3">CATEGORÍA</th>
                            <th class="py-3">DESCRIPCIÓN</th>
                            <th class="py-3 text-center">PRODUCTOS</th>
                            <th class="text-end pe-4 py-3">ACCIONES</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($categories as $category)
                            <tr class="border-transparent">
                                <td class="ps-4">
                                    <div class="fw-bold">{{ $category->nombre }}</div>
                                    <small class="text-muted">ID: #{{ $category->id }}</small>
                                </td>
                                <td>{{ Str::limit($category->descripcion, 50) ?: 'Sin descripción' }}</td>
                                <td class="text-center">
                                    <span class="badge rounded-pill bg-indigo-100 text-primary">
                                        {{ $category->products_count ?? $category->products()->count() }}
                                    </span>
                                </td>
                                <td class="text-end pe-4">
                                    <div class="d-flex justify-content-end gap-2">
                                        <a href="{{ route('categories.show', $category) }}"
                                            class="btn btn-sm btn-outline-primary rounded-3">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('categories.edit', $category) }}"
                                            class="btn btn-sm btn-outline-warning rounded-3">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('categories.destroy', $category) }}" method="POST"
                                            onsubmit="return confirm('¿Eliminar esta categoría?')">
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
    </div>
@endsection