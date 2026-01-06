@extends('layouts.admin')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-10 col-xl-8">
            <div class="d-flex justify-content-between align-items-center mb-5 animate-fade-in">
                <div>
                    <h1 class="display-6 fw-bold text-gradient mb-1">Detalles del Artículo</h1>
                    <p class="text-muted">Vista detallada y estadísticas del producto.</p>
                </div>
                <a href="{{ route('products.index') }}" class="btn btn-outline-secondary px-4 rounded-pill">
                    <i class="bi bi-arrow-left me-2"></i> Volver al Listado
                </a>
            </div>

            <div class="glass-card animate-fade-in" style="animation-delay: 0.1s">
                <div class="p-5">
                    <div class="row g-5">
                        <div class="col-md-5">
                            <div class="rounded-4 p-4 text-center d-flex flex-column align-items-center justify-content-center h-100"
                                style="background: linear-gradient(135deg, rgba(99,102,241,0.1) 0%, rgba(244,63,94,0.05) 100%); border: 1px dashed var(--primary);">
                                <i class="bi bi-box-seam text-primary" style="font-size: 5rem;"></i>
                                <h3 class="mt-3 fw-bold">{{ $product->nombre }}</h3>
                                <span class="badge rounded-pill bg-indigo-100 text-primary px-3 py-2 mt-2">
                                    {{ $product->category->nombre ?? 'Sin Categoría' }}
                                </span>
                            </div>
                        </div>
                        <div class="col-md-7">
                            <div class="row g-4">
                                <div class="col-6">
                                    <p class="text-muted small mb-1">PRECIO ACTUAL</p>
                                    <h4 class="fw-bold text-dark">${{ number_format($product->precio, 2) }}</h4>
                                </div>
                                <div class="col-6">
                                    <p class="text-muted small mb-1">STOCK DISPONIBLE</p>
                                    <h4 class="fw-bold {{ $product->stock > 10 ? 'text-success' : 'text-danger' }}">
                                        {{ $product->stock }} <small class="fs-6">unidades</small></h4>
                                </div>
                                <div class="col-6">
                                    <p class="text-muted small mb-1">ESTADO DEL PRODUCTO</p>
                                    @if($product->estado)
                                        <span class="badge rounded-pill bg-success-subtle text-success px-3">Activo para
                                            Venta</span>
                                    @else
                                        <span class="badge rounded-pill bg-danger-subtle text-danger px-3">Inactivo /
                                            Pausado</span>
                                    @endif
                                </div>
                                <div class="col-6">
                                    <p class="text-muted small mb-1">IDENTIFICADOR</p>
                                    <h4 class="fw-bold text-muted">#{{ str_pad($product->id, 5, '0', STR_PAD_LEFT) }}</h4>
                                </div>
                                <div class="col-12">
                                    <hr class="my-3 opacity-10">
                                    <div class="d-flex align-items-center gap-3 text-muted small">
                                        <span><i class="bi bi-clock-history me-1"></i> Creado:
                                            {{ $product->created_at->format('d/m/Y') }}</span>
                                        <span><i class="bi bi-pencil-square me-1"></i> Editado:
                                            {{ $product->updated_at->diffForHumans() }}</span>
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex gap-3 mt-5">
                                <a href="{{ route('products.edit', $product) }}"
                                    class="btn btn-warning flex-grow-1 py-3 rounded-4 shadow-sm fw-bold">
                                    <i class="bi bi-pencil-fill me-2"></i> Editar Información
                                </a>
                                <form action="{{ route('products.destroy', $product) }}" method="POST" class="flex-grow-1"
                                    onsubmit="return confirm('¿Estás seguro de que deseas eliminar permanentemente este producto?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger w-100 py-3 rounded-4 fw-bold">
                                        <i class="bi bi-trash3-fill me-2"></i> Eliminar
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection