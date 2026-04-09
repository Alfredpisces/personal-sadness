@extends('layouts.app')

@section('title', 'Order #' . str_pad($order->id, 4, '0', STR_PAD_LEFT) . ' - Cashier')

@section('content')
    <div class="container-fluid py-4">
        <!-- Header -->
        <div class="dashboard-header">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1><i class="fas fa-receipt me-2"></i>Order #{{ str_pad($order->id, 4, '0', STR_PAD_LEFT) }}</h1>
                    <p class="mb-0">Order Details & Status</p>
                </div>
                <div class="col-md-4 text-md-end">
                    <a href="{{ route('cashier.orders.index') }}" class="btn btn-outline-secondary gap-2">
                        <i class="fas fa-arrow-left"></i>
                        Back to Orders
                    </a>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-8">
                <!-- Order Status -->
                <div class="dashboard-card mb-4">
                    <h5 class="card-title mb-4"><i class="fas fa-info-circle me-2"></i>Order Status</h5>

                    @php
                        $statusColors = [
                            'pending' => [
                                'bg' => '#FFC107',
                                'icon' => 'hourglass-start',
                                'text' => 'Waiting for Barista',
                            ],
                            'preparing' => ['bg' => '#17A2B8', 'icon' => 'spinner', 'text' => 'Being Prepared'],
                            'ready' => ['bg' => '#28A745', 'icon' => 'check-circle', 'text' => 'Ready for Pickup'],
                            'completed' => ['bg' => '#6C757D', 'icon' => 'checkmark-done', 'text' => 'Completed'],
                            'cancelled' => ['bg' => '#DC3545', 'icon' => 'close-circle', 'text' => 'Cancelled'],
                        ];
                        $currentStatus = $statusColors[$order->status];
                    @endphp

                    <div class="text-center mb-4">
                        <div style="font-size: 3rem; color: {{ $currentStatus['bg'] }};">
                            <i class="fas fa-{{ $currentStatus['icon'] }}"></i>
                        </div>
                        <h3 style="color: {{ $currentStatus['bg'] }};">{{ $currentStatus['text'] }}</h3>
                        <p class="text-muted mb-0">Status: <strong>{{ ucfirst($order->status) }}</strong></p>
                    </div>

                    <!-- Status Timeline -->
                    <div class="timeline">
                        <div
                            class="timeline-item {{ in_array($order->status, ['pending', 'preparing', 'ready', 'completed']) ? 'active' : '' }}">
                            <div class="timeline-marker"></div>
                            <div class="timeline-content">
                                <h6>Order Created</h6>
                                <p class="text-muted mb-0">{{ $order->created_at->format('h:i A - F d, Y') }}</p>
                            </div>
                        </div>
                        <div
                            class="timeline-item {{ in_array($order->status, ['preparing', 'ready', 'completed']) ? 'active' : '' }}">
                            <div class="timeline-marker"></div>
                            <div class="timeline-content">
                                <h6>Barista Started</h6>
                                <p class="text-muted mb-0">{{ $order->updated_at->format('h:i A - F d, Y') }}</p>
                            </div>
                        </div>
                        <div class="timeline-item {{ in_array($order->status, ['ready', 'completed']) ? 'active' : '' }}">
                            <div class="timeline-marker"></div>
                            <div class="timeline-content">
                                <h6>Order Ready</h6>
                                <p class="text-muted mb-0">{{ $order->updated_at->format('h:i A - F d, Y') }}</p>
                            </div>
                        </div>
                        <div class="timeline-item {{ $order->status === 'completed' ? 'active' : '' }}">
                            <div class="timeline-marker"></div>
                            <div class="timeline-content">
                                <h6>Order Completed</h6>
                                <p class="text-muted mb-0">
                                    {{ $order->completed_at ? $order->completed_at->format('h:i A - F d, Y') : 'Pending' }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Order Items -->
                <div class="dashboard-card">
                    <h5 class="card-title mb-4"><i class="fas fa-list me-2"></i>Order Items</h5>

                    <div class="table-responsive">
                        <table class="table">
                            <thead class="table-light">
                                <tr>
                                    <th>Product</th>
                                    <th>Quantity</th>
                                    <th>Price</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($order->items as $item)
                                    <tr>
                                        <td>
                                            <div>
                                                <strong>{{ $item->product_name }}</strong>
                                                @if ($item->special_notes)
                                                    <br><small class="text-muted">{{ $item->special_notes }}</small>
                                                @endif
                                            </div>
                                        </td>
                                        <td>{{ $item->quantity }}</td>
                                        <td>₱{{ number_format($item->price, 2) }}</td>
                                        <td><strong>₱{{ number_format($item->subtotal, 2) }}</strong></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    @if ($order->notes)
                        <div class="alert alert-info mt-3">
                            <strong>Order Notes:</strong> {{ $order->notes }}
                        </div>
                    @endif
                </div>
            </div>

            <!-- Order Summary -->
            <div class="col-lg-4">
                <div class="dashboard-card sticky-top" style="top: 20px;">
                    <h5 class="card-title mb-4"><i class="fas fa-summary me-2"></i>Order Summary</h5>

                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Order Number:</span>
                            <strong>#{{ str_pad($order->id, 4, '0', STR_PAD_LEFT) }}</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Created By:</span>
                            <strong>{{ $order->cashier->name }}</strong>
                        </div>
                        @if ($order->barista)
                            <div class="d-flex justify-content-between mb-2">
                                <span>Prepared By:</span>
                                <strong>{{ $order->barista->name }}</strong>
                            </div>
                        @endif
                        <div class="d-flex justify-content-between">
                            <span>Created At:</span>
                            <strong>{{ $order->created_at->format('h:i A') }}</strong>
                        </div>
                    </div>

                    <hr>

                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Items Total:</span>
                            <strong>₱{{ number_format($order->total_amount, 2) }}</strong>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span>Tax:</span>
                            <strong>₱0.00</strong>
                        </div>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between">
                        <h5>Total:</h5>
                        <h5 style="color: #C4A57B;"><strong>₱{{ number_format($order->total_amount, 2) }}</strong></h5>
                    </div>

                    <hr>

                    <!-- Actions -->
                    @if ($order->status === 'pending')
                        <button class="btn btn-danger w-100" onclick="cancelOrder()">
                            <i class="fas fa-times me-2"></i>Cancel Order
                        </button>
                    @elseif($order->status === 'ready')
                        <div class="alert alert-success text-center">
                            <i class="fas fa-check-circle me-2"></i>
                            <strong>Ready for Pickup!</strong>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <style>
        .timeline {
            position: relative;
            padding: 20px 0;
        }

        .timeline-item {
            display: flex;
            margin-bottom: 20px;
            position: relative;
            opacity: 0.5;
        }

        .timeline-item.active {
            opacity: 1;
        }

        .timeline-marker {
            width: 20px;
            height: 20px;
            background-color: #ddd;
            border-radius: 50%;
            margin-right: 20px;
            flex-shrink: 0;
            position: relative;
            top: 5px;
        }

        .timeline-item.active .timeline-marker {
            background-color: #28A745;
        }

        .timeline-content h6 {
            margin-bottom: 5px;
        }
    </style>

    @push('scripts')
        <script>
            function cancelOrder() {
                if (confirm('Are you sure you want to cancel this order?')) {
                    document.querySelector('form[method="POST"][action*="cancel"]').submit();
                }
            }
        </script>
    @endpush
@endsection
