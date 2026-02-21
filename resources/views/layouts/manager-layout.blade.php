<!DOCTYPE html>
<html lang="en" data-theme="cafeease">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'CaféEase Manager')</title>

    <!-- Tailwind CSS from CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- DaisyUI CSS -->
    <link href="https://cdn.jsdelivr.net/npm/daisyui@4.12.10/dist/full.min.css" rel="stylesheet" type="text/css" />

    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        cafeease: {
                            50: '#f9f7f5',
                            100: '#f5f1ed',
                            200: '#e8e0d8',
                            300: '#d4b5a0',
                            400: '#c4a57b',
                            500: '#a8905c',
                            600: '#8b6f47',
                            700: '#6b5636',
                            800: '#4a3c29',
                            900: '#2c2418',
                        },
                    },
                    fontFamily: {
                        poppins: ['Poppins', 'sans-serif'],
                    },
                },
            },
        }
    </script>

    <style>
        * {
            font-family: 'Poppins', sans-serif;
        }

        html,
        body {
            height: 100%;
            margin: 0;
            padding: 0;
        }

        /* Sidebar Navigation Styles */
        .sidebar-nav {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .sidebar-nav-item {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding-left: 1rem;
            padding-right: 1rem;
            padding-top: 0.75rem;
            padding-bottom: 0.75rem;
            border-radius: 0.5rem;
            color: rgba(212, 181, 160, 1);
            transition: all 0.2s ease;
            font-weight: 500;
            text-decoration: none;
            cursor: pointer;
            white-space: nowrap;
            display: flex;
            align-items: center;
        }

        .sidebar-nav-item:hover {
            background-color: rgba(139, 111, 71, 0.5);
            color: white;
            padding-left: 1.25rem;
        }

        .sidebar-nav-item.active {
            background-color: #c4a57b;
            color: white;
            border-radius: 0 1.5rem 1.5rem 0;
            padding-left: 1.25rem;
        }

        .sidebar-nav-item i {
            font-size: 1.125rem;
            width: 1.25rem;
            text-align: center;
            flex-shrink: 0;
        }

        .sidebar-nav-item span {
            font-size: 0.95rem;
        }

        /* Card Styles */
        .btn-cafeease {
            @apply btn bg-cafeease-400 hover:bg-cafeease-600 text-white font-semibold border-0 transition-colors;
        }

        .btn-cafeease:disabled {
            @apply bg-gray-400 cursor-not-allowed;
        }

        .btn-cafeease-outline {
            @apply btn btn-outline border-cafeease-400 text-cafeease-400 hover:bg-cafeease-400 hover:text-white;
        }

        .card-cafeease {
            @apply card bg-white shadow-md border-l-4 border-cafeease-400 rounded-lg;
        }

        .stat-box {
            @apply card bg-white shadow-md p-6 text-center hover:shadow-lg transition-shadow;
        }

        /* Close drawer overlay on mobile when clicking outside */
        .drawer-toggle:checked~.drawer-side .drawer-overlay {
            z-index: 40;
        }
    </style>
</head>

<body class="bg-cafeease-50">
    <div class="drawer lg:drawer-open">
        <!-- Drawer Toggle -->
        <input id="drawer-toggle" type="checkbox" class="drawer-toggle" />

        <!-- Page Content -->
        <div class="drawer-content flex flex-col h-screen">
            <!-- Top Navbar -->
            <div class="navbar bg-white shadow-md sticky top-0 z-40 px-4 lg:px-8">
                <!-- Menu Button (Mobile) -->
                <div class="flex-1">
                    <label for="drawer-toggle" class="btn btn-ghost lg:hidden">
                        <i class="fas fa-bars text-xl"></i>
                    </label>
                </div>

                <!-- Empty space for desktop -->
                <div class="flex-1 hidden lg:block"></div>

                <!-- User Section (Right) -->
                <div class="flex-none gap-4">
                    <div class="dropdown dropdown-end">
                        <div tabindex="0" class="btn btn-ghost gap-2 cursor-pointer">
                            <div class="avatar placeholder">
                                <div
                                    class="bg-cafeease-400 text-white rounded-full w-10 flex items-center justify-center">
                                    <span class="text-sm font-bold uppercase">
                                        {{ substr(auth()->user()->name, 0, 1) }}
                                    </span>
                                </div>
                            </div>
                            <div class="text-left hidden sm:block">
                                <div class="font-semibold text-sm text-cafeease-900">{{ auth()->user()->name }}</div>
                                <div class="text-xs text-gray-500">
                                    {{ auth()->user()->isAdmin() ? 'Admin' : 'Manager' }}
                                </div>
                            </div>
                            <i class="fas fa-chevron-down text-xs text-gray-400"></i>
                        </div>

                        <!-- User Dropdown Menu -->
                        <ul tabindex="0"
                            class="dropdown-content z-[1] menu p-2 shadow bg-base-100 rounded-box w-52 border border-gray-200">
                            <li>
                                <a href="{{ route('profile.show') }}" class="flex items-center gap-2">
                                    <i class="fas fa-user-circle text-cafeease-600"></i>
                                    <span>My Profile</span>
                                </a>
                            </li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}" class="m-0">
                                    @csrf
                                    <button type="submit" class="flex items-center gap-2 text-error w-full">
                                        <i class="fas fa-sign-out-alt"></i>
                                        <span>Logout</span>
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <main class="flex-1 overflow-y-auto p-4 lg:p-8">
                @yield('content')
            </main>
        </div>

        <!-- Sidebar -->
        <div class="drawer-side z-50">
            <label for="drawer-toggle" class="drawer-overlay"></label>

            <div
                class="bg-gradient-to-b from-cafeease-600 to-cafeease-800 text-white w-72 min-h-screen flex flex-col overflow-y-auto">
                <!-- Brand Logo -->
                <div class="flex items-center gap-3 px-6 py-6 border-b border-cafeease-500 flex-shrink-0">
                    <div
                        class="w-12 h-12 bg-cafeease-400 rounded-lg flex items-center justify-center text-xl font-bold flex-shrink-0">
                        <i class="fas fa-coffee"></i>
                    </div>
                    <div>
                        <h1 class="text-lg font-bold text-cafeease-300">Café Manager</h1>
                        <p class="text-xs text-cafeease-200">Management System</p>
                    </div>
                </div>

                <!-- Navigation Menu -->
                <nav class="sidebar-nav px-3 py-4 flex-1">
                    <a href="{{ route('dashboard.manager') }}"
                        class="sidebar-nav-item {{ Route::currentRouteName() === 'dashboard.manager' ? 'active' : '' }}"
                        onclick="document.getElementById('drawer-toggle').checked = false;">
                        <i class="fas fa-th"></i>
                        <span>Dashboard</span>
                    </a>

                    <a href="{{ route('manager.inventory.index') }}"
                        class="sidebar-nav-item {{ Route::currentRouteName() === 'manager.inventory.index' ? 'active' : '' }}"
                        onclick="document.getElementById('drawer-toggle').checked = false;">
                        <i class="fas fa-boxes"></i>
                        <span>Inventory</span>
                    </a>

                    <a href="{{ route('manager.staff.index') }}"
                        class="sidebar-nav-item {{ Route::currentRouteName() === 'manager.staff.index' ? 'active' : '' }}"
                        onclick="document.getElementById('drawer-toggle').checked = false;">
                        <i class="fas fa-users"></i>
                        <span>Staff</span>
                    </a>

                    <a href="{{ route('manager.promotions.index') }}"
                        class="sidebar-nav-item {{ Route::currentRouteName() === 'manager.promotions.index' ? 'active' : '' }}"
                        onclick="document.getElementById('drawer-toggle').checked = false;">
                        <i class="fas fa-tag"></i>
                        <span>Promotions</span>
                    </a>

                    <a href="{{ route('manager.feedback.index') }}"
                        class="sidebar-nav-item {{ Route::currentRouteName() === 'manager.feedback.index' ? 'active' : '' }}"
                        onclick="document.getElementById('drawer-toggle').checked = false;">
                        <i class="fas fa-comments"></i>
                        <span>Feedback</span>
                    </a>

                    <a href="{{ route('manager.reports.index') }}"
                        class="sidebar-nav-item {{ Route::currentRouteName() === 'manager.reports.index' ? 'active' : '' }}"
                        onclick="document.getElementById('drawer-toggle').checked = false;">
                        <i class="fas fa-chart-bar"></i>
                        <span>Reports</span>
                    </a>
                </nav>

                <!-- Divider -->
                <div class="border-t border-cafeease-500 mx-3"></div>

                <!-- Manager Access Info -->
                <div class="px-6 py-4 flex-shrink-0">
                    <div class="bg-cafeease-500 bg-opacity-40 rounded-lg p-4 border-l-4 border-cafeease-300">
                        <h3 class="font-semibold text-sm mb-2">Manager Access</h3>
                        <p class="text-xs text-cafeease-100 leading-relaxed">
                            You have full access to all management features including inventory, staff, and analytics.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @stack('scripts')
</body>

</html>
