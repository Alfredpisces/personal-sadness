@extends('layouts.app')

@section('title', 'Barista Dashboard - CaféEase')

@section('content')
    <div class="container-fluid py-4">
        <!-- Header -->
        <div class="dashboard-header" style="border-left: 8px solid #8B4513;">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1><i class="fas fa-coffee me-2"></i>Barista Dashboard</h1>
                    <p class="mb-0">Welcome, {{ auth()->user()->name }}! Prepare orders and track status</p>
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
                    <div class="stat-number">12</div>
                    <div class="stat-label">Pending Orders</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-box">
                    <div class="stat-number">48</div>
                    <div class="stat-label">Completed Today</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-box">
                    <div class="stat-number">3</div>
                    <div class="stat-label">In Progress</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-box">
                    <div class="stat-number">5 min</div>
                    <div class="stat-label">Avg. Prep Time</div>
                </div>
            </div>
        </div>

        <!-- Orders Board -->
        <div class="row">
            <!-- Pending Orders -->
            <div class="col-lg-4">
                <div class="dashboard-card barista">
                    <h5 class="card-title"><i class="fas fa-hourglass-start me-2"></i>Pending Orders</h5>
                    <div class="order-queue">
                        <div class="order-item p-3 mb-2 border-start border-4 rounded" style="border-color: #FF9800;">
                            <strong>#1001</strong> - Large Cappuccino
                            <p class="mb-0 text-muted small">Ordered 2 mins ago</p>
                        </div>
                        <div class="order-item p-3 mb-2 border-start border-4 rounded" style="border-color: #FF9800;">
                            <strong>#1002</strong> - 2x Latte, 1x Espresso
                            <p class="mb-0 text-muted small">Ordered 1 min ago</p>
                        </div>
                        <div class="order-item p-3 mb-2 border-start border-4 rounded" style="border-color: #FF9800;">
                            <strong>#1003</strong> - Iced Mocha
                            <p class="mb-0 text-muted small">Ordered just now</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- In Progress -->
            <div class="col-lg-4">
                <div class="dashboard-card barista">
                    <h5 class="card-title"><i class="fas fa-spinner me-2"></i>In Progress</h5>
                    <div class="order-queue">
                        <div class="order-item p-3 mb-2 border-start border-4 rounded" style="border-color: #2196F3;">
                            <strong>#999</strong> - Flat White
                            <div class="progress mt-2" style="height: 6px;">
                                <div class="progress-bar bg-info" role="progressbar" style="width: 75%"></div>
                            </div>
                        </div>
                        <div class="order-item p-3 mb-2 border-start border-4 rounded" style="border-color: #2196F3;">
                            <strong>#998</strong> - Cortado
                            <div class="progress mt-2" style="height: 6px;">
                                <div class="progress-bar bg-info" role="progressbar" style="width: 50%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Ready Orders -->
            <div class="col-lg-4">
                <div class="dashboard-card barista">
                    <h5 class="card-title"><i class="fas fa-check-circle me-2"></i>Ready for Pickup</h5>
                    <div class="order-queue">
                        <div class="order-item p-3 mb-2 border-start border-4 rounded" style="border-color: #4CAF50;">
                            <strong>#997</strong> - Americano
                            <p class="mb-0 text-muted small">Ready for 5 mins</p>
                        </div>
                        <div class="order-item p-3 mb-2 border-start border-4 rounded" style="border-color: #4CAF50;">
                            <strong>#996</strong> - Cold Brew
                            <p class="mb-0 text-muted small">Ready for 2 mins</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
