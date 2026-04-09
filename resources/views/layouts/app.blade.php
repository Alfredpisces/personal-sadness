<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'CaféEase - Coffee Management System')</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

    <!-- Custom CaféEase CSS -->
    <link rel="stylesheet" href="{{ asset('css/cafeease.css') }}">

    @stack('styles')

    <style>
        :root {
            --cafeease-primary: #C4A57B;
            --cafeease-secondary: #8B6F47;
            --cafeease-light: #D4B5A0;
            --cafeease-dark: #2C2C2C;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f5f1ed;
        }

        .cafeease-navbar {
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            background-color: white !important;
        }

        .navbar-brand {
            font-weight: 700;
            color: var(--cafeease-primary) !important;
            font-size: 1.5rem;
        }

        .btn-cafeease {
            background-color: var(--cafeease-primary);
            border-color: var(--cafeease-primary);
            color: white;
            font-weight: 600;
        }

        .btn-cafeease:hover {
            background-color: var(--cafeease-secondary);
            border-color: var(--cafeease-secondary);
            color: white;
        }

        .btn-outline-cafeease {
            color: var(--cafeease-primary);
            border-color: var(--cafeease-primary);
        }

        .btn-outline-cafeease:hover {
            background-color: var(--cafeease-primary);
            border-color: var(--cafeease-primary);
            color: white;
        }

        .dashboard-header {
            background: linear-gradient(135deg, var(--cafeease-primary) 0%, var(--cafeease-secondary) 100%);
            color: white;
            padding: 2rem;
            border-radius: 8px;
            margin-bottom: 2rem;
        }

        .dashboard-header h1 {
            margin-bottom: 0.5rem;
            font-weight: 700;
        }

        .stat-box {
            background: white;
            padding: 1.5rem;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            text-align: center;
            margin-bottom: 1rem;
        }

        .stat-number {
            font-size: 2rem;
            font-weight: 700;
            color: var(--cafeease-primary);
        }

        .stat-label {
            color: #666;
            font-size: 0.9rem;
        }

        .dashboard-card {
            background: white;
            padding: 1.5rem;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            margin-bottom: 2rem;
        }

        .dashboard-card .card-title {
            color: var(--cafeease-primary);
            font-weight: 600;
            margin-bottom: 1.5rem;
        }

        .text-cafeease {
            color: var(--cafeease-primary);
        }

        .cafeease-logo {
            max-width: 40px;
            height: auto;
        }

        .cafeease-main {
            min-height: 80vh;
            padding: 2rem 0;
        }
    </style>
</head>

<body>
    <!-- Navigation Bar (Hidden on Login/Register pages) -->
    @if (!Route::is('login') && !Route::is('register'))
        <nav class="navbar navbar-expand-lg navbar-light bg-light cafeease-navbar">
            <div class="container-fluid">
                <!-- Logo -->
                <a class="navbar-brand d-flex align-items-center"
                    href="{{ auth()->check() ? route('dashboard') : route('login') }}">
                    <i class="fas fa-coffee me-2" style="color: var(--cafeease-primary); font-size: 1.5rem;"></i>
                    <span>CaféEase</span>
                </a>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto">
                        @auth
                            <!-- Dashboard Link - Debug Info -->
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('dashboard') }}"
                                    title="User Role: {{ auth()->user()->role }}">
                                    <i class="fas fa-home me-1"></i>
                                    Dashboard
                                </a>
                            </li>

                            <!-- Manager Only Links -->
                            @if (auth()->user()->role === 'manager')
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('manager.staff.index') }}">
                                        <i class="fas fa-users me-1"></i> Staff
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('manager.inventory.index') }}">
                                        <i class="fas fa-boxes me-1"></i> Inventory
                                    </a>
                                </li>
                            @endif

                            <!-- Cashier Only Links -->
                            @if (auth()->user()->role === 'cashier')
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('dashboard.cashier') }}">
                                        <i class="fas fa-cash-register me-1"></i> POS
                                    </a>
                                </li>
                            @endif

                            <!-- Barista Only Links -->
                            @if (auth()->user()->role === 'barista')
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('dashboard.barista') }}">
                                        <i class="fas fa-coffee me-1"></i> Orders
                                    </a>
                                </li>
                            @endif

                            <!-- User Dropdown -->
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                                    data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="fas fa-user-circle me-1"></i> {{ auth()->user()->name }}
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                                    <li>
                                        <span class="dropdown-item-text text-muted">
                                            <small>Role: {{ ucfirst(auth()->user()->role) }}</small>
                                        </span>
                                    </li>
                                    <li>
                                        <hr class="dropdown-divider">
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="{{ route('profile.show') }}">
                                            <i class="fas fa-user me-2"></i>My Profile
                                        </a>
                                    </li>
                                    <li>
                                        <hr class="dropdown-divider">
                                    </li>
                                    <li>
                                        <form method="POST" action="{{ route('logout') }}" class="d-inline-block w-100">
                                            @csrf
                                            <button type="submit" class="dropdown-item">
                                                <i class="fas fa-sign-out-alt me-2"></i>Logout
                                            </button>
                                        </form>
                                    </li>
                                </ul>
                            </li>
                        @else
                            <li class="nav-item">
                                <a class="nav-link btn btn-cafeease text-white px-3 ms-2" href="{{ route('login') }}">
                                    <i class="fas fa-sign-in-alt me-1"></i>Login
                                </a>
                            </li>
                        @endauth
                    </ul>
                </div>
            </div>
        </nav>
    @endif

    <!-- Main Content -->
    <main class="cafeease-main">
        <div class="container-fluid">
            @yield('content')
        </div>
    </main>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Custom Scripts -->
    @stack('scripts')
</body>

</html>
