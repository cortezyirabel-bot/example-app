@extends('layouts.admin')

@section('title', 'Gestión de Usuarios')

@section('content')
    <div class="mb-5 animate-fade-in">
        <h1 class="display-6 fw-bold text-gradient mb-1">Usuarios Internos</h1>
        <p class="text-muted">Personal con acceso al panel administrativo.</p>
    </div>

    <div class="glass-card animate-fade-in" style="animation-delay: 0.1s">
        <div class="p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 border-0">
                    <thead class="bg-light">
                        <tr class="text-muted small">
                            <th class="ps-4 py-3">USUARIO</th>
                            <th class="py-3">EMAIL</th>
                            <th class="py-3">FECHA REGISTRO</th>
                            <th class="text-end pe-4 py-3">ACCIONES</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                            <tr class="border-transparent">
                                <td class="ps-4">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="position-relative">
                                            <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=6366f1&color=fff&bold=true"
                                                class="rounded-circle shadow-sm" width="45">
                                            <span
                                                class="position-absolute bottom-0 end-0 p-1 bg-success border border-white rounded-circle"></span>
                                        </div>
                                        <div>
                                            <div class="fw-bold">{{ $user->name }}</div>
                                            <small class="text-muted">Laravel Developer</small>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $user->email }}</td>
                                <td>
                                    <i class="bi bi-calendar3 me-2 text-primary"></i>
                                    {{ $user->created_at->format('d M, Y') }}
                                </td>
                                <td class="text-end pe-4">
                                    <div class="d-flex justify-content-end gap-2">
                                        <a href="{{ route('profile.edit') }}" class="btn btn-sm btn-outline-primary rounded-3"
                                            title="Editar perfil">
                                            <i class="bi bi-person-gear"></i>
                                        </a>
                                        @if(Auth::id() !== $user->id)
                                            <button class="btn btn-sm btn-outline-danger rounded-3" title="Desactivar cuenta"
                                                onclick="if(confirm('¿Seguro que deseas restringir el acceso a este usuario?')) alert('Acceso restringido correctamente (Simulación)')">
                                                <i class="bi bi-shield-x"></i>
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <div class="p-4 border-top">
            {{ $users->links() }}
        </div>
    </div>
@endsection