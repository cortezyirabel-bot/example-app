<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NexGen Admin - @yield('title', 'Dashboard')</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <!-- Premium Styles -->
    <link rel="stylesheet" href="{{ asset('css/premium.css') }}">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        #wrapper {
            display: flex;
            width: 100%;
            min-height: 100vh;
        }

        #sidebar {
            min-width: 280px;
            max-width: 280px;
            margin: 1.5rem;
            border-radius: 2rem;
            background: var(--dark);
            color: #fff;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: sticky;
            top: 1.5rem;
            height: calc(100vh - 3rem);
            display: flex;
            flex-direction: column;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.2);
        }

        #sidebar .sidebar-header {
            padding: 2.5rem 2rem;
            font-size: 1.5rem;
            font-weight: 700;
        }

        #sidebar ul li a {
            padding: 1rem 2rem;
            margin: 0.2rem 1rem;
            border-radius: 1rem;
            color: rgba(255, 255, 255, 0.6);
            display: flex;
            align-items: center;
            gap: 12px;
            transition: all 0.3s;
        }

        #sidebar ul li a:hover,
        #sidebar ul li.active>a {
            background: rgba(255, 255, 255, 0.1);
            color: #fff;
        }

        #sidebar ul li.active>a {
            background: var(--primary);
            box-shadow: 0 10px 15px -3px rgba(99, 102, 241, 0.4);
        }

        #content {
            flex: 1;
            padding: 1.5rem;
        }

        .admin-nav {
            background: var(--glass);
            backdrop-filter: blur(10px);
            border: 1px solid var(--glass-border);
            border-radius: 1.5rem;
            margin-bottom: 2rem;
            padding: 1rem 2rem;
        }

        @media (max-width: 991.98px) {
            #sidebar {
                position: fixed;
                left: -320px;
                z-index: 1050;
                margin: 0;
                height: 100vh;
                top: 0;
            }

            #sidebar.active {
                left: 0;
            }
        }
    </style>
</head>

<body>
    <div id="wrapper">
        <!-- Sidebar -->
        <nav id="sidebar">
            <div class="sidebar-header text-gradient">NexGen</div>
            <ul class="list-unstyled flex-grow-1">
                <li class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <a href="{{ route('admin.dashboard') }}"><i class="bi bi-grid-1x2-fill"></i> Dashboard</a>
                </li>
                <li class="{{ request()->routeIs('products.*') ? 'active' : '' }}">
                    <a href="{{ route('products.index') }}"><i class="bi bi-box-seam-fill"></i> Productos</a>
                </li>
                <li class="{{ request()->routeIs('categories.*') ? 'active' : '' }}">
                    <a href="{{ route('categories.index') }}"><i class="bi bi-tags-fill"></i> Categorías</a>
                </li>
                <li class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.users.index') }}"><i class="bi bi-people-fill"></i> Usuarios</a>
                </li>
            </ul>
            <div class="px-4 pb-4 mt-auto">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn w-100 py-3 d-flex align-items-center justify-content-center gap-2"
                        style="background: rgba(244, 63, 94, 0.1); color: var(--secondary); border-radius: 1.2rem; font-weight: 600; border: none; transition: all 0.3s;">
                        <i class="bi bi-box-arrow-right fs-5"></i> Salir
                    </button>
                </form>
            </div>
        </nav>

        <!-- Page Content -->
        <div id="content">
            <nav class="navbar admin-nav sticky-top">
                <div class="container-fluid">
                    <button id="sidebarCollapse" class="btn btn-light d-md-none rounded-circle">
                        <i class="bi bi-list"></i>
                    </button>
                    <a href="{{ route('profile.edit') }}"
                        class="ms-auto d-flex align-items-center bg-white rounded-pill p-1 pe-3 shadow-sm text-decoration-none text-dark transition-all user-badge-hover">
                        <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=6366f1&color=fff&bold=true"
                            class="rounded-circle me-2" width="35">
                        <span class="small fw-bold">{{ Auth::user()->name }}</span>
                    </a>
                </div>
            </nav>

            @yield('content')
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const sidebarCollapse = document.getElementById('sidebarCollapse');
            const sidebar = document.getElementById('sidebar');

            if (sidebarCollapse) {
                sidebarCollapse.addEventListener('click', function () {
                    sidebar.classList.toggle('active');
                });
            }
        });
    </script>
    @stack('scripts')
</body>

</html>