@extends('layouts.app')

@section('title', 'My Orders - Cashier Dashboard')

@section('content')
    <div class="container-fluid py-4">
        <!-- Header -->
        <div class="dashboard-header">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1><i class="fas fa-receipt me-2"></i>My Orders</h1>
                    <p class="mb-0">Manage and track all orders you've created</p>
                </div>
                <div class="col-md-4 text-md-end">
                    <a href="{{ route('cashier.orders.create') }}" class="btn btn-cafeease gap-2">
                        <i class="fas fa-plus"></i>
                        New Order
                    </a>
                </div>
            </div>
        </div>

        <!-- Stats -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="stat-box border-left-4" style="border-left: 4px solid #FFC107;">
                    <div class="stat-number" style="color: #FFC107;">{{ $stats['pending'] }}</div>
                    <div class="stat-label">Pending Orders</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-box border-left-4" style="border-left: 4px solid #17A2B8;">
                    <div class="stat-number" style="color: #17A2B8;">{{ $stats['preparing'] }}</div>
                    <div class="stat-label">Being Prepared</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-box border-left-4" style="border-left: 4px solid #28A745;">
                    <div class="stat-number" style="color: #28A745;">{{ $stats['ready'] }}</div>
                    <div class="stat-label">Ready for Pickup</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-box border-left-4" style="border-left: 4px solid #6C757D;">
                    <div class="stat-number" style="color: #6C757D;">{{ $stats['completed'] }}</div>
                    <div class="stat-label">Completed Orders</div>
                </div>
            </div>
        </div>

        <!-- Orders Table -->
        <div class="dashboard-card">
            <h5 class="card-title mb-4"><i class="fas fa-list me-2"></i>All Orders</h5>

            @if ($orders->isEmpty())
                <div class="text-center py-5">
                    <i class="fas fa-inbox" style="font-size: 3rem; color: #ccc;"></i>
                    <h4 class="mt-3 text-muted">No Orders Yet</h4>
                    <p class="text-muted">Create your first order to get started</p>
                    <a href="{{ route('cashier.orders.create') }}" class="btn btn-cafeease mt-2">
                        <i class="fas fa-plus me-2"></i>Create Order
                    </a>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Order ID</th>
                                <th>Items</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Barista</th>
                                <th>Created</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($orders as $order)
                                <tr>
                                    <td>
                                        <strong>#{{ str_pad($order->id, 4, '0', STR_PAD_LEFT) }}</strong>
                                    </td>
                                    <td>
                                        <small>{{ $order->items->count() }} item(s)</small>
                                    </td>
                                    <td>
                                        <strong>₱{{ number_format($order->total_amount, 2) }}</strong>
                                    </td>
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
                                        <span class="badge bg-{{ $statusColors[$order->status] ?? 'light' }} gap-2">
                                            <i
                                                class="fas fa-{{ $order->status === 'pending' ? 'hourglass-start' : ($order->status === 'preparing' ? 'spinner' : ($order->status === 'ready' ? 'check-circle' : 'checkmark-done')) }}"></i>
                                            {{ ucfirst($order->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        @if ($order->barista)
                                            <small>{{ $order->barista->name }}</small>
                                        @else
                                            <small class="text-muted">Unassigned</small>
                                        @endif
                                    </td>
                                    <td>
                                        <small>{{ $order->created_at->format('h:i A') }}</small>
                                    </td>
                                    <td>
                                        <a href="{{ route('cashier.orders.show', $order->id) }}"
                                            class="btn btn-sm btn-outline-primary" title="View Order">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        @if ($order->status === 'pending')
                                            <button type="button" class="btn btn-sm btn-outline-danger"
                                                onclick="cancelOrder({{ $order->id }})" title="Cancel Order">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-center mt-4">
                    {{ $orders->links() }}
                </div>
            @endif
        </div>
    </div>

    <!-- Cancel Modal -->
    <div class="modal fade" id="cancelModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Cancel Order</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to cancel this order?</p>
                    <p class="text-muted"><small>Cancelled orders cannot be recovered.</small></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">No, Keep It</button>
                    <form id="cancelForm" method="POST" style="display: inline;">
                        @csrf
                        @method('POST')
                        <button type="submit" class="btn btn-danger">Yes, Cancel Order</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function cancelOrder(orderId) {
                const modal = new bootstrap.Modal(document.getElementById('cancelModal'));
                const form = document.getElementById('cancelForm');
                form.action = `/cashier/orders/${orderId}/cancel`;
                modal.show();
            }
        </script>
    @endpush
@endsection
