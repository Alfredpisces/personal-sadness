@extends('layouts.manager-layout')

@section('title', 'Dashboard - CaféEase Manager')

@section('content')
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-8">
        <h1 class="text-3xl font-bold text-cafeease-900 flex items-center gap-3">
            <i class="fas fa-th text-cafeease-600"></i>
            Dashboard
        </h1>
    </div>

    <!-- Welcome Card -->
    <div class="card-cafeease mb-8">
        <div class="card-body">
            <div class="flex flex-col sm:flex-row items-start gap-4">
                <i class="fas fa-coffee text-5xl text-cafeease-400 flex-shrink-0"></i>
                <div>
                    <h2 class="text-2xl font-bold text-cafeease-900 mb-2">
                        Welcome, {{ auth()->user()->name }}!
                    </h2>
                    <p class="text-gray-600">
                        @if (auth()->user()->isAdmin())
                            You have full system access. Manage operations, staff, inventory, and analytics from this
                            dashboard.
                        @else
                            Monitor your café operations in real-time. Track sales, inventory, and customer feedback.
                        @endif
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Stats (will be visible once data exists) -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8" id="stats-section" style="display: none;">
        <div class="stat-box">
            <div class="text-sm text-gray-500 mb-2">Today's Revenue</div>
            <div class="text-3xl font-bold text-cafeease-600" id="today-revenue">₱0.00</div>
        </div>
        <div class="stat-box">
            <div class="text-sm text-gray-500 mb-2">Total Orders</div>
            <div class="text-3xl font-bold text-cafeease-600" id="total-orders">0</div>
        </div>
        <div class="stat-box">
            <div class="text-sm text-gray-500 mb-2">Low Stock Items</div>
            <div class="text-3xl font-bold text-warning" id="low-stock-count">0</div>
        </div>
        <div class="stat-box">
            <div class="text-sm text-gray-500 mb-2">New Feedback</div>
            <div class="text-3xl font-bold text-success" id="new-feedback">0</div>
        </div>
    </div>

    <!-- Setup Instructions -->
    <div id="setup-section">
        <div class="card-cafeease mb-8">
            <div class="card-body">
                <h3 class="card-title text-cafeease-600 text-2xl mb-6 flex items-center gap-2">
                    <i class="fas fa-cog"></i>
                    Getting Started
                </h3>

                <p class="text-gray-600 mb-6">
                    To start managing your café operations, complete these setup steps:
                </p>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <!-- Inventory Setup -->
                    <div
                        class="border-l-4 border-cafeease-400 bg-cafeease-50 p-4 rounded-lg hover:shadow-md transition-shadow">
                        <h5 class="font-bold text-cafeease-900 mb-2 flex items-center gap-2">
                            <i class="fas fa-boxes text-cafeease-600"></i>
                            1. Add Inventory Items
                        </h5>
                        <p class="text-gray-600 text-sm mb-4">
                            Add your menu items and raw ingredients. The system will automatically track stock levels and
                            alert you when items run low.
                        </p>
                        <a href="{{ route('manager.inventory.index') }}"
                            class="text-cafeease-600 font-semibold hover:text-cafeease-700 flex items-center gap-1 text-sm">
                            Go to Inventory <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>

                    <!-- Staff Setup -->
                    <div
                        class="border-l-4 border-cafeease-600 bg-cafeease-50 p-4 rounded-lg hover:shadow-md transition-shadow">
                        <h5 class="font-bold text-cafeease-900 mb-2 flex items-center gap-2">
                            <i class="fas fa-users text-cafeease-600"></i>
                            2. Add Staff Members
                        </h5>
                        <p class="text-gray-600 text-sm mb-4">
                            Create accounts for cashiers and baristas. Assign them roles and manage their access to
                            different modules.
                        </p>
                        <a href="{{ route('admin.users.index') }}"
                            class="text-cafeease-600 font-semibold hover:text-cafeease-700 flex items-center gap-1 text-sm">
                            Go to Staff <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>

                    <!-- Supplier Setup -->
                    <div class="border-l-4 border-warning bg-amber-50 p-4 rounded-lg hover:shadow-md transition-shadow">
                        <h5 class="font-bold text-cafeease-900 mb-2 flex items-center gap-2">
                            <i class="fas fa-phone text-warning"></i>
                            3. Add Supplier Contacts
                        </h5>
                        <p class="text-gray-600 text-sm mb-4">
                            Add your supplier information for quick reference when you need to reorder inventory items.
                        </p>
                        <a href="{{ route('manager.inventory.index') }}"
                            class="text-warning font-semibold hover:text-orange-700 flex items-center gap-1 text-sm">
                            Go to Suppliers <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>

                    <!-- Promotions Setup -->
                    <div class="border-l-4 border-success bg-green-50 p-4 rounded-lg hover:shadow-md transition-shadow">
                        <h5 class="font-bold text-cafeease-900 mb-2 flex items-center gap-2">
                            <i class="fas fa-tag text-success"></i>
                            4. Create Promotions
                        </h5>
                        <p class="text-gray-600 text-sm mb-4">
                            Set up discounts and promotional offers to boost sales and attract more customers.
                        </p>
                        <a href="{{ route('manager.promotions.index') }}"
                            class="text-success font-semibold hover:text-green-700 flex items-center gap-1 text-sm">
                            Go to Promotions <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Links -->
    <div class="card-cafeease mb-8">
        <div class="card-body">
            <h3 class="card-title text-cafeease-600 text-2xl mb-6 flex items-center gap-2">
                <i class="fas fa-lightning"></i>
                Quick Links
            </h3>

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                <a href="{{ route('manager.inventory.index') }}"
                    class="btn btn-outline btn-cafeease-outline gap-2 h-auto flex-col py-6 hover:shadow-md transition-shadow">
                    <i class="fas fa-boxes text-2xl"></i>
                    <span class="text-sm font-semibold">Inventory</span>
                </a>
                <a href="{{ route('admin.users.index') }}"
                    class="btn btn-outline btn-cafeease-outline gap-2 h-auto flex-col py-6 hover:shadow-md transition-shadow">
                    <i class="fas fa-users text-2xl"></i>
                    <span class="text-sm font-semibold">Staff</span>
                </a>
                <a href="{{ route('manager.reports.index') }}"
                    class="btn btn-outline btn-cafeease-outline gap-2 h-auto flex-col py-6 hover:shadow-md transition-shadow">
                    <i class="fas fa-chart-bar text-2xl"></i>
                    <span class="text-sm font-semibold">Reports</span>
                </a>
                <a href="{{ route('manager.feedback.index') }}"
                    class="btn btn-outline btn-cafeease-outline gap-2 h-auto flex-col py-6 hover:shadow-md transition-shadow">
                    <i class="fas fa-comments text-2xl"></i>
                    <span class="text-sm font-semibold">Feedback</span>
                </a>
            </div>
        </div>
    </div>

    <!-- System Overview (Optional) -->
    <div class="card-cafeease">
        <div class="card-body">
            <h3 class="card-title text-cafeease-600 text-2xl mb-6 flex items-center gap-2">
                <i class="fas fa-info-circle"></i>
                System Overview
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="bg-blue-50 p-4 rounded-lg border-l-4 border-info">
                    <h5 class="font-bold text-info mb-2 flex items-center gap-2">
                        <i class="fas fa-check-circle"></i>
                        Getting Started
                    </h5>
                    <p class="text-sm text-gray-600">
                        Start by adding your inventory items and staff members to begin tracking operations.
                    </p>
                </div>

                <div class="bg-green-50 p-4 rounded-lg border-l-4 border-success">
                    <h5 class="font-bold text-success mb-2 flex items-center gap-2">
                        <i class="fas fa-star"></i>
                        Key Features
                    </h5>
                    <p class="text-sm text-gray-600">
                        Real-time inventory tracking, automated alerts, and detailed sales reports.
                    </p>
                </div>

                <div class="bg-purple-50 p-4 rounded-lg border-l-4 border-purple-500">
                    <h5 class="font-bold text-purple-700 mb-2 flex items-center gap-2">
                        <i class="fas fa-headset"></i>
                        Need Help?
                    </h5>
                    <p class="text-sm text-gray-600">
                        Contact support or check the documentation for detailed guides.
                    </p>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                loadDashboardData();
            });

            function loadDashboardData() {
                // Check if there's any inventory data
                fetch('/api/inventory/items')
                    .then(response => response.json())
                    .then(data => {
                        if (data.length > 0) {
                            document.getElementById('setup-section').style.display = 'none';
                            document.getElementById('stats-section').style.display = 'grid';

                            // Calculate low stock items
                            const lowStockItems = data.filter(item =>
                                item.stock_status === 'low' || item.stock_status === 'critical'
                            );
                            document.getElementById('low-stock-count').textContent = lowStockItems.length;
                        }
                    })
                    .catch(error => console.log('No inventory data yet'));
            }
        </script>
    @endpush
@endsection
