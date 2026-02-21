@extends('layouts.manager-layout')

@section('title', 'Staff Management - CaféEase Manager')

@section('content')
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-8">
        <div>
            <h1 class="text-3xl font-bold text-cafeease-900 flex items-center gap-3">
                <i class="fas fa-users text-cafeease-600"></i>
                Staff Management
            </h1>
            <p class="text-gray-600 mt-2">Manage your team members and track their performance</p>
        </div>
        <a href="{{ route('manager.staff.create') }}" class="btn btn-cafeease gap-2">
            <i class="fas fa-plus"></i>
            Add Staff Member
        </a>
    </div>

    <!-- Staff Stats -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
        <div class="stat-box border-l-4 border-info">
            <div class="text-3xl font-bold text-info" id="total-staff">0</div>
            <div class="text-sm text-gray-500">Total Staff</div>
        </div>
        <div class="stat-box border-l-4 border-success">
            <div class="text-3xl font-bold text-success" id="barista-count">0</div>
            <div class="text-sm text-gray-500">Active Baristas</div>
        </div>
        <div class="stat-box border-l-4 border-warning">
            <div class="text-3xl font-bold text-warning" id="cashier-count">0</div>
            <div class="text-sm text-gray-500">Active Cashiers</div>
        </div>
        <div class="stat-box border-l-4 border-primary">
            <div class="text-3xl font-bold text-primary" id="today-sales">₱0.00</div>
            <div class="text-sm text-gray-500">Today's Sales</div>
        </div>
    </div>

    <!-- Filter and Search -->
    <div class="card-cafeease mb-6">
        <div class="card-body">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="form-control">
                    <label class="label">
                        <span class="label-text font-semibold">Search Staff</span>
                    </label>
                    <input type="text" id="searchStaff" placeholder="Search by name or email..."
                        class="input input-bordered input-sm">
                </div>
                <div class="form-control">
                    <label class="label">
                        <span class="label-text font-semibold">Filter by Role</span>
                    </label>
                    <select id="filterRole" class="select select-bordered select-sm">
                        <option value="">All Roles</option>
                        <option value="barista">Barista</option>
                        <option value="cashier">Cashier</option>
                        <option value="manager">Manager</option>
                    </select>
                </div>
                <div class="form-control">
                    <label class="label">
                        <span class="label-text font-semibold">Filter by Status</span>
                    </label>
                    <select id="filterStatus" class="select select-bordered select-sm">
                        <option value="">All Status</option>
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>
            </div>
        </div>
    </div>

    <!-- Staff List Card -->
    <div class="card-cafeease mb-8">
        <div class="card-body">
            <h2 class="card-title text-cafeease-600 text-2xl mb-6">
                <i class="fas fa-list"></i>
                Staff Directory
            </h2>

            <!-- Empty State -->
            <div id="empty-state" class="text-center py-12">
                <i class="fas fa-inbox text-6xl text-gray-300 mb-4"></i>
                <h3 class="text-2xl font-bold text-gray-600 mb-2">No Staff Members Found</h3>
                <p class="text-gray-500 mb-6">Add your first staff member to get started.</p>
                <a href="{{ route('manager.staff.create') }}" class="btn btn-cafeease gap-2">
                    <i class="fas fa-plus"></i>
                    Add Staff Member
                </a>
            </div>

            <!-- Staff Table -->
            <div id="staff-table-container" style="display: none;">
                <div class="overflow-x-auto">
                    <table class="table table-zebra w-full">
                        <thead class="bg-cafeease-600 text-white">
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Status</th>
                                <th>Today's Sales</th>
                                <th>Orders</th>
                                <th>Joined</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody id="staff-tbody"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Staff Performance Grid -->
    <div class="mt-8">
        <h2 class="text-2xl font-bold text-cafeease-900 mb-6 flex items-center gap-3">
            <i class="fas fa-chart-line text-cafeease-600"></i>
            Performance & Activity (Today)
        </h2>
        <div id="staff-performance-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            <!-- Performance cards will be populated here -->
        </div>
    </div>

    @push('scripts')
        <script>
            let staffMembers = [];
            let staffPerformance = [];

            document.addEventListener('DOMContentLoaded', function() {
                loadStaff();
                loadPerformance();

                // Refresh performance every 30 seconds
                setInterval(loadPerformance, 30000);

                document.getElementById('searchStaff').addEventListener('input', function() {
                    filterAndDisplayStaff();
                });

                document.getElementById('filterRole').addEventListener('change', function() {
                    filterAndDisplayStaff();
                });

                document.getElementById('filterStatus').addEventListener('change', function() {
                    filterAndDisplayStaff();
                });
            });

            function getCsrfToken() {
                const token = document.querySelector('meta[name="csrf-token"]');
                return token ? token.getAttribute('content') : '';
            }

            function loadStaff() {
                fetch('/api/staff', {
                        method: 'GET',
                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': getCsrfToken(),
                            'X-Requested-With': 'XMLHttpRequest',
                        }
                    })
                    .then(response => {
                        if (!response.ok) throw new Error('Failed to load staff');
                        return response.json();
                    })
                    .then(data => {
                        console.log('Staff data:', data);
                        staffMembers = Array.isArray(data) ? data : [];
                        filterAndDisplayStaff();
                        updateStats();
                    })
                    .catch(error => {
                        console.error('Error loading staff:', error);
                        staffMembers = [];
                        filterAndDisplayStaff();
                    });
            }

            function loadPerformance() {
                fetch('/api/staff/performance', {
                        method: 'GET',
                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': getCsrfToken(),
                            'X-Requested-With': 'XMLHttpRequest',
                        }
                    })
                    .then(response => {
                        if (!response.ok) throw new Error('Failed to load performance');
                        return response.json();
                    })
                    .then(data => {
                        console.log('Performance data:', data);
                        staffPerformance = Array.isArray(data) ? data : [];
                        displayPerformance();
                        updateTotalSales();
                    })
                    .catch(error => {
                        console.error('Error loading performance:', error);
                        staffPerformance = [];
                    });
            }

            function updateStats() {
                const total = staffMembers.length;
                const baristas = staffMembers.filter(s => s.role === 'barista' && s.status === 'active').length;
                const cashiers = staffMembers.filter(s => s.role === 'cashier' && s.status === 'active').length;

                document.getElementById('total-staff').textContent = total;
                document.getElementById('barista-count').textContent = baristas;
                document.getElementById('cashier-count').textContent = cashiers;
            }

            function updateTotalSales() {
                const totalSales = staffPerformance.reduce((sum, staff) => sum + (staff.total_sales || 0), 0);
                document.getElementById('today-sales').textContent = '₱' + totalSales.toFixed(2);
            }

            function filterAndDisplayStaff() {
                const search = document.getElementById('searchStaff').value.toLowerCase();
                const role = document.getElementById('filterRole').value;
                const status = document.getElementById('filterStatus').value;

                let filtered = staffMembers.filter(staff => {
                    const matchesSearch = staff.name.toLowerCase().includes(search) ||
                        staff.email.toLowerCase().includes(search);
                    const matchesRole = !role || staff.role === role;
                    const matchesStatus = !status || staff.status === status;

                    return matchesSearch && matchesRole && matchesStatus;
                });

                displayStaff(filtered);
            }

            function displayStaff(filtered) {
                const container = document.getElementById('empty-state');
                const tableContainer = document.getElementById('staff-table-container');
                const tbody = document.getElementById('staff-tbody');

                if (staffMembers.length === 0) {
                    tableContainer.style.display = 'none';
                    container.style.display = 'block';
                    return;
                }

                if (filtered.length === 0) {
                    tableContainer.style.display = 'none';
                    container.style.display = 'block';
                    container.innerHTML =
                        '<div class="text-center py-12"><i class="fas fa-search text-6xl text-gray-300 mb-4"></i><h3 class="text-2xl font-bold text-gray-600 mb-2">No Staff Members Match Your Search</h3><p class="text-gray-500">Try adjusting your filters</p></div>';
                    return;
                }

                container.style.display = 'none';
                tableContainer.style.display = 'block';
                tbody.innerHTML = '';

                filtered.forEach((staff) => {
                    const performance = staffPerformance.find(p => p.id === staff.id) || {};
                    const totalSales = performance.total_sales || 0;
                    const orderCount = performance.order_count || 0;

                    const roleColor = {
                        'barista': 'success',
                        'cashier': 'warning',
                        'manager': 'primary'
                    } [staff.role] || 'default';

                    const statusBadge = staff.status === 'active' ?
                        '<span class="badge badge-success gap-2">Active</span>' :
                        '<span class="badge badge-ghost gap-2">Inactive</span>';

                    const row = document.createElement('tr');
                    row.innerHTML = `
                <td class="font-semibold">${staff.name}</td>
                <td>${staff.email}</td>
                <td>
                    <span class="badge badge-${roleColor} gap-2">
                        ${staff.role.charAt(0).toUpperCase() + staff.role.slice(1)}
                    </span>
                </td>
                <td>${statusBadge}</td>
                <td><strong>₱${totalSales.toFixed(2)}</strong></td>
                <td>${orderCount}</td>
                <td>${new Date(staff.created_at).toLocaleDateString()}</td>
                <td>
                    <a href="/manager/staff/${staff.id}/edit" class="btn btn-sm btn-primary gap-2">
                        <i class="fas fa-arrow-right"></i>
                        Edit
                    </a>
                </td>
            `;
                    tbody.appendChild(row);
                });
            }

            function displayPerformance() {
                const grid = document.getElementById('staff-performance-grid');
                grid.innerHTML = '';

                if (staffPerformance.length === 0) {
                    grid.innerHTML =
                        '<div class="col-span-3 text-center text-gray-500 py-8"><i class="fas fa-chart-line text-4xl mb-2"></i><p>No performance data yet</p></div>';
                    return;
                }

                staffPerformance.forEach((staff) => {
                    const card = document.createElement('div');
                    card.className =
                        'card bg-base-100 border border-gray-200 shadow-md hover:shadow-lg transition-shadow';
                    card.innerHTML = `
                <div class="card-body">
                    <div class="flex items-start justify-between mb-4">
                        <div>
                            <h3 class="card-title text-cafeease-600">${staff.name}</h3>
                            <p class="text-xs text-gray-500">${staff.role.charAt(0).toUpperCase() + staff.role.slice(1)}</p>
                        </div>
                        <div class="avatar placeholder">
                            <div class="bg-cafeease-400 text-white rounded-full w-12">
                                <span class="text-sm font-bold">${staff.name.charAt(0).toUpperCase()}</span>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-3">
                        <div class="flex justify-between items-center p-3 bg-green-50 rounded-lg">
                            <div>
                                <p class="text-xs text-gray-600 font-semibold">TOTAL SALES</p>
                                <p class="text-lg font-bold text-success">₱${(staff.total_sales || 0).toFixed(2)}</p>
                            </div>
                            <i class="fas fa-chart-line text-green-400 text-2xl"></i>
                        </div>
                        <div class="flex justify-between items-center p-3 bg-blue-50 rounded-lg">
                            <div>
                                <p class="text-xs text-gray-600 font-semibold">ORDERS</p>
                                <p class="text-lg font-bold text-info">${staff.order_count || 0}</p>
                            </div>
                            <i class="fas fa-shopping-cart text-blue-400 text-2xl"></i>
                        </div>
                        <div class="flex justify-between items-center p-3 bg-yellow-50 rounded-lg">
                            <div>
                                <p class="text-xs text-gray-600 font-semibold">AVG SALE</p>
                                <p class="text-lg font-bold text-warning">₱${(staff.average_sale || 0).toFixed(2)}</p>
                            </div>
                            <i class="fas fa-calculator text-yellow-400 text-2xl"></i>
                        </div>
                    </div>

                    <div class="mt-4">
                        <a href="/manager/staff/${staffMembers.find(s => s.id === staff.id)?.id}/edit" class="btn btn-sm btn-block btn-outline">
                            <i class="fas fa-edit"></i>
                            Edit Profile
                        </a>
                    </div>
                </div>
            `;
                    grid.appendChild(card);
                });
            }
        </script>
    @endpush
@endsection
