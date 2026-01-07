@extends('layouts.admin')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-10 col-xl-8">
            <div class="d-flex justify-content-between align-items-center mb-5 animate-fade-in">
                <div>
                    <h1 class="display-6 fw-bold text-gradient mb-1">Editar Categoría</h1>
                    <p class="text-muted">Actualiza los detalles de la categoría seleccionada.</p>
                </div>
                <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary px-4 rounded-pill">
                    <i class="bi bi-arrow-left me-2"></i> Volver
                </a>
            </div>

            <div class="glass-card animate-fade-in" style="animation-delay: 0.1s">
                <div class="card-body p-5">
                    <form action="{{ route('categories.update', $category) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-4">
                            <label for="nombre" class="form-label fw-bold"><i
                                    class="bi bi-tag-fill me-2 text-warning"></i>Nombre de la Categoría</label>
                            <input type="text" class="form-control form-control-lg @error('nombre') is-invalid @enderror"
                                id="nombre" name="nombre" value="{{ old('nombre', $category->nombre) }}" required
                                style="border-radius: 1rem; border: 1px solid var(--glass-border); background: rgba(255,255,255,0.5);">
                            @error('nombre')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="descripcion" class="form-label fw-bold"><i
                                    class="bi bi-card-text me-2 text-warning"></i>Descripción</label>
                            <textarea class="form-control form-control-lg @error('descripcion') is-invalid @enderror"
                                id="descripcion" name="descripcion" rows="4"
                                style="border-radius: 1rem; border: 1px solid var(--glass-border); background: rgba(255,255,255,0.5);">{{ old('descripcion', $category->descripcion) }}</textarea>
                            @error('descripcion')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-grid mt-5">
                            <button type="submit" class="btn btn-premium py-3 fs-5"
                                style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);">
                                <i class="bi bi-arrow-repeat me-2"></i> Actualizar Categoría
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection