@extends('layouts.app')

@section('title', 'Cashier Dashboard - CaféEase')

@section('content')
    <div class="container-fluid py-4">
        <!-- Header -->
        <div class="dashboard-header">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1><i class="fas fa-cash-register me-2"></i>Cashier Dashboard</h1>
                    <p class="mb-0">Welcome, {{ auth()->user()->name }}! Manage transactions and checkout</p>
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
                    <div class="stat-number">₱45,250</div>
                    <div class="stat-label">Total Sales Today</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-box">
                    <div class="stat-number">127</div>
                    <div class="stat-label">Total Transactions</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-box">
                    <div class="stat-number">₱356.50</div>
                    <div class="stat-label">Average Transaction</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-box">
                    <div class="stat-number">8</div>
                    <div class="stat-label">Pending Orders</div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="row">
            <!-- Quick Actions -->
            <div class="col-lg-4">
                <div class="dashboard-card cashier">
                    <h5 class="card-title"><i class="fas fa-bolt me-2"></i>Quick Actions</h5>
                    <button class="btn btn-cafeease w-100 mb-2">
                        <i class="fas fa-plus-circle me-2"></i>New Transaction
                    </button>
                    <button class="btn btn-outline-cafeease w-100 mb-2">
                        <i class="fas fa-history me-2"></i>View History
                    </button>
                    <button class="btn btn-outline-cafeease w-100">
                        <i class="fas fa-calculator me-2"></i>Daily Report
                    </button>
                </div>
            </div>

            <!-- Recent Transactions -->
            <div class="col-lg-8">
                <div class="dashboard-card cashier">
                    <h5 class="card-title"><i class="fas fa-list me-2"></i>Recent Transactions</h5>
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Time</th>
                                    <th>Items</th>
                                    <th>Amount</th>
                                    <th>Payment</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>2:45 PM</td>
                                    <td>2x Latte, 1x Pastry</td>
                                    <td>₱385.00</td>
                                    <td>Cash</td>
                                    <td><span class="badge bg-success">Completed</span></td>
                                </tr>
                                <tr>
                                    <td>2:38 PM</td>
                                    <td>1x Cappuccino</td>
                                    <td>₱150.00</td>
                                    <td>Card</td>
                                    <td><span class="badge bg-success">Completed</span></td>
                                </tr>
                                <tr>
                                    <td>2:30 PM</td>
                                    <td>3x Americano, 2x Muffin</td>
                                    <td>₱620.00</td>
                                    <td>Cash</td>
                                    <td><span class="badge bg-success">Completed</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
