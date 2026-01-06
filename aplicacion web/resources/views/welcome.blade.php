<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NexGen - Plataforma Administrativa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="{{ asset('css/premium.css') }}">
    <style>
        .hero-section {
            min-height: 100vh;
            background: radial-gradient(circle at top right, rgba(99, 102, 241, 0.1), transparent),
                radial-gradient(circle at bottom left, rgba(244, 63, 94, 0.1), transparent);
            display: flex;
            align-items: center;
        }

        .hero-image {
            border-radius: 2rem;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            transition: transform 0.5s ease;
        }

        .hero-image:hover {
            transform: rotate(1deg) scale(1.02);
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-transparent py-4 fixed-top">
        <div class="container">
            <a class="navbar-brand fw-bold fs-3 text-gradient" href="#">NexGen</a>
            <div class="ms-auto d-flex gap-3">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/admin/dashboard') }}" class="btn btn-premium px-4">Ir al Panel</a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline-dark border-0 fw-600 px-4">Entrar</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="btn btn-premium px-4">Empezar ahora</a>
                        @endif
                    @endauth
                @endif
            </div>
        </div>
    </nav>

    <div class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 animate-fade-in">
                    <span class="badge rounded-pill bg-indigo-100 text-primary px-3 py-2 mb-3 fw-bold">Novedad:
                        Dashboard Interactivo</span>
                    <h1 class="display-3 fw-bold mb-4">Gestiona tu negocio con <span
                            class="text-gradient">Inteligencia</span></h1>
                    <p class="lead text-muted mb-5">Una solución integral unificada para el control de productos,
                        categorías y usuarios internos con una interfaz diseñada para la excelencia.</p>
                    <div class="d-flex gap-4">
                        <a href="{{ route('login') }}" class="btn btn-premium btn-lg px-5">Explorar Proyectos</a>
                        <div class="d-flex align-items-center gap-2">
                            <div class="bg-white p-2 rounded-circle shadow-sm">
                                <i class="bi bi-play-fill text-primary"></i>
                            </div>
                            <span class="fw-bold">Ver Demo</span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 mt-5 mt-lg-0 text-center animate-fade-in" style="animation-delay: 0.2s">
                    <div class="position-relative">
                        <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80"
                            alt="Dashboard Preview" class="img-fluid hero-image">
                        <div class="glass-card p-4 position-absolute bottom-0 start-0 mb-4 ms-n4 d-none d-md-block"
                            style="width: 250px;">
                            <div class="d-flex align-items-center gap-3">
                                <div class="bg-success p-3 rounded-circle text-white">
                                    <i class="bi bi-graph-up"></i>
                                </div>
                                <div>
                                    <h6 class="mb-0 fw-bold">+24%</h6>
                                    <small class="text-muted">Rendimiento hoy</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>