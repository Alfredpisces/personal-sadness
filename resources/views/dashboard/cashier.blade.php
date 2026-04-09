@extends('layouts.app')

@section('title', 'Cashier Dashboard - CaféEase')

@section('content')
    <div class="container-fluid py-4">
        <!-- Header -->
        <div class="dashboard-header">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1><i class="fas fa-cash-register me-2"></i>Cashier Dashboard</h1>
                    <p class="mb-0">Welcome, {{ auth()->user()->name }}! Manage orders and checkout</p>
                </div>
                <div class="col-md-4 text-md-end">
                    <p class="mb-0"><strong>{{ now()->format('l, F d, Y') }}</strong></p>
                </div>
            </div>
        </div>

        <!-- Stats Row -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="stat-box">
                    <div class="stat-number">
                        {{ auth()->user()->createdOrders()->whereDate('created_at', today())->sum('total_amount') }}</div>
                    <div class="stat-label">Today's Sales</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-box">
                    <div class="stat-number">
                        {{ auth()->user()->createdOrders()->whereDate('created_at', today())->count() }}</div>
                    <div class="stat-label">Orders Today</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-box">
                    <div class="stat-number">{{ auth()->user()->createdOrders()->where('status', 'pending')->count() }}
                    </div>
                    <div class="stat-label">Pending Orders</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-box">
                    <div class="stat-number">{{ auth()->user()->createdOrders()->where('status', 'ready')->count() }}</div>
                    <div class="stat-label">Ready for Pickup</div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="row">
            <!-- Quick Actions -->
            <div class="col-lg-4">
                <div class="dashboard-card">
                    <h5 class="card-title"><i class="fas fa-bolt me-2"></i>Quick Actions</h5>
                    <a href="{{ route('cashier.orders.create') }}" class="btn btn-cafeease w-100 mb-2">
                        <i class="fas fa-plus-circle me-2"></i>New Order
                    </a>
                    <a href="{{ route('cashier.orders.index') }}" class="btn btn-outline-cafeease w-100">
                        <i class="fas fa-list me-2"></i>View All Orders
                    </a>
                </div>
            </div>

            <!-- Recent Orders -->
            <div class="col-lg-8">
                <div class="dashboard-card">
                    <h5 class="card-title"><i class="fas fa-clock me-2"></i>Recent Orders</h5>
                    <div class="table-responsive">
                        <table class="table">
                            <thead class="table-light">
                                <tr>
                                    <th>Order</th>
                                    <th>Items</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse(auth()->user()->createdOrders()->latest()->limit(5)->get() as $order)
                                    <tr>
                                        <td><strong>#{{ str_pad($order->id, 4, '0', STR_PAD_LEFT) }}</strong></td>
                                        <td>{{ $order->items->count() }} items</td>
                                        <td>₱{{ number_format($order->total_amount, 2) }}</td>
                                        <td>
                                            @php
                                                $statusColors = [
                                                    'pending' => 'warning',
                                                    'preparing' => 'info',
                                                    'ready' => 'success',
                                                    'completed' => 'secondary',
                                                    'cancelled' => 'danger',
                                                ];
                                            @endphp
                                            <span
                                                class="badge bg-{{ $statusColors[$order->status] }}">{{ ucfirst($order->status) }}</span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted py-3">No orders yet</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
