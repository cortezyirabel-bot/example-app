@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <div class="mb-5 animate-fade-in">
        <h1 class="display-6 fw-bold text-gradient mb-1">Hola, {{ Auth::user()->name }} 👋</h1>
    </div>

    <div class="row mb-5 animate-fade-in" style="animation-delay: 0.1s">
        <div class="col-md-4 mb-4 text-decoration-none">
            <a href="{{ route('products.index') }}"
                class="glass-card p-4 h-100 border-start border-primary border-5 d-block text-decoration-none transition-all">
                <div class="d-flex justify-content-between align-items-center text-dark">
                    <div>
                        <h6 class="text-uppercase text-muted fw-bold small">Productos</h6>
                        <h2 class="fw-bold mb-0">{{ $stats['products_count'] }}</h2>
                    </div>
                    <div class="bg-indigo-100 p-3 rounded-4">
                        <i class="bi bi-box-seam h3 text-primary"></i>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-4 mb-4">
            <a href="{{ route('categories.index') }}"
                class="glass-card p-4 h-100 border-start border-success border-5 d-block text-decoration-none transition-all">
                <div class="d-flex justify-content-between align-items-center text-dark">
                    <div>
                        <h6 class="text-uppercase text-muted fw-bold small">Categorías</h6>
                        <h2 class="fw-bold mb-0">{{ $stats['categories_count'] }}</h2>
                    </div>
                    <div class="bg-green-100 p-3 rounded-4">
                        <i class="bi bi-tags h3 text-success"></i>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-4 mb-4">
            <a href="{{ route('admin.users.index') }}"
                class="glass-card p-4 h-100 border-start border-info border-5 d-block text-decoration-none transition-all">
                <div class="d-flex justify-content-between align-items-center text-dark">
                    <div>
                        <h6 class="text-uppercase text-muted fw-bold small">Usuarios</h6>
                        <h2 class="fw-bold mb-0">{{ $stats['users_count'] }}</h2>
                    </div>
                    <div class="bg-blue-100 p-3 rounded-4">
                        <i class="bi bi-people h3 text-info"></i>
                    </div>
                </div>
            </a>
        </div>
    </div>

    <div class="row animate-fade-in" style="animation-delay: 0.2s">
        <div class="col-lg-8 mb-4">
            <div class="glass-card h-100">
                <div class="card-header bg-transparent border-0 p-4">
                    <h5 class="fw-bold mb-0">Usuarios Recientes</h5>
                </div>
                <div class="p-4 pt-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle border-0">
                            <thead>
                                <tr class="text-muted small">
                                    <th class="ps-3">USUARIO</th>
                                    <th>EMAIL</th>
                                    <th class="text-end pe-3">ESTADO</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($stats['recent_users'] as $user)
                                    <tr class="border-transparent">
                                        <td class="ps-3">
                                            <div class="d-flex align-items-center gap-2">
                                                <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=6366f1&color=fff&bold=true"
                                                    class="rounded-circle" width="30">
                                                <span class="fw-semibold">{{ $user->name }}</span>
                                            </div>
                                        </td>
                                        <td class="small">{{ $user->email }}</td>
                                        <td class="text-end pe-3">
                                            <span class="badge rounded-pill bg-success-subtle text-success px-3">En línea</span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4 mb-4">
            <div class="glass-card h-100 p-4">
                <h5 class="fw-bold mb-4">Distribución</h5>
                <canvas id="statsChart" style="max-height: 250px;"></canvas>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const ctx = document.getElementById('statsChart').getContext('2d');
            new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: ['Productos', 'Categorías', 'Usuarios'],
                    datasets: [{
                        data: [{{ $stats['products_count'] }}, {{ $stats['categories_count'] }}, {{ $stats['users_count'] }}],
                        backgroundColor: ['#6366f1', '#10b981', '#3b82f6'],
                        borderWidth: 0,
                        hoverOffset: 10
                    }]
                },
                options: {
                    cutout: '70%',
                    plugins: {
                        legend: { position: 'bottom', labels: { usePointStyle: true, font: { family: 'Outfit' } } }
                    }
                }
            });
        });
    </script>
@endsection