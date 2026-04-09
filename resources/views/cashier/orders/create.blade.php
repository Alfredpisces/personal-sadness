@extends('layouts.app')

@section('title', 'Create Order - Cashier')

@section('content')
    <div class="container-fluid py-4">
        <!-- Header -->
        <div class="dashboard-header">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1><i class="fas fa-plus-circle me-2"></i>Create New Order</h1>
                    <p class="mb-0">Add items and send to barista for preparation</p>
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
            <!-- Order Form -->
            <div class="col-lg-8">
                <div class="dashboard-card">
                    <form id="orderForm" action="{{ route('cashier.orders.store') }}" method="POST">
                        @csrf

                        <h5 class="card-title mb-4"><i class="fas fa-list me-2"></i>Order Items</h5>

                        @if ($errors->any())
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <strong>Please fix the following errors:</strong>
                                <ul class="mb-0 mt-2">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        <!-- Items Container -->
                        <div id="itemsContainer">
                            <div class="order-item mb-4 p-3 border rounded" style="background-color: #f8f9fa;">
                                <div class="row">
                                    <div class="col-md-4">
                                        <label class="form-label">Product Name *</label>
                                        <input type="text" name="items[0][product_name]" class="form-control"
                                            placeholder="e.g., Latte, Cappuccino" required>
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label">Quantity *</label>
                                        <input type="number" name="items[0][quantity]" class="form-control qty-input"
                                            value="1" min="1" required>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Price *</label>
                                        <div class="input-group">
                                            <span class="input-group-text">₱</span>
                                            <input type="number" name="items[0][price]" class="form-control price-input"
                                                step="0.01" min="0" placeholder="0.00" required>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label">Subtotal</label>
                                        <input type="text" class="form-control subtotal-display" value="₱0.00" disabled>
                                    </div>
                                    <div class="col-md-1 d-flex align-items-end">
                                        <button type="button" class="btn btn-outline-danger btn-sm w-100 remove-item"
                                            style="display: none;">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-12">
                                        <label class="form-label">Special Notes (Optional)</label>
                                        <textarea name="items[0][special_notes]" class="form-control" rows="2"
                                            placeholder="e.g., Extra hot, No sugar, etc."></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Add Item Button -->
                        <button type="button" id="addItemBtn" class="btn btn-outline-cafeease mb-4">
                            <i class="fas fa-plus me-2"></i>Add Another Item
                        </button>

                        <hr>

                        <!-- Order Notes -->
                        <div class="mb-3">
                            <label class="form-label">Order Notes (Optional)</label>
                            <textarea name="notes" class="form-control" rows="3" placeholder="Any special instructions for the barista?"></textarea>
                        </div>

                        <!-- Submit Buttons -->
                        <div class="d-flex gap-2">
                            <a href="{{ route('cashier.orders.index') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-times me-2"></i>Cancel
                            </a>
                            <button type="submit" class="btn btn-cafeease">
                                <i class="fas fa-paper-plane me-2"></i>Send Order to Barista
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Order Summary -->
            <div class="col-lg-4">
                <div class="dashboard-card sticky-top" style="top: 20px;">
                    <h5 class="card-title mb-4"><i class="fas fa-receipt me-2"></i>Order Summary</h5>

                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Items:</span>
                            <strong id="itemCount">0</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Subtotal:</span>
                            <strong id="subtotalAmount">₱0.00</strong>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span>Tax (0%):</span>
                            <strong id="taxAmount">₱0.00</strong>
                        </div>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between">
                        <h5>Total:</h5>
                        <h5 style="color: #C4A57B;"><strong id="totalAmount">₱0.00</strong></h5>
                    </div>

                    <div class="alert alert-info mt-4">
                        <i class="fas fa-info-circle me-2"></i>
                        <small>This order will be sent to the barista kitchen display system.</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            let itemCount = 1;

            document.getElementById('addItemBtn').addEventListener('click', function() {
                const container = document.getElementById('itemsContainer');
                const newItem = document.createElement('div');
                newItem.className = 'order-item mb-4 p-3 border rounded';
                newItem.style.backgroundColor = '#f8f9fa';
                newItem.innerHTML = `
            <div class="row">
                <div class="col-md-4">
                    <label class="form-label">Product Name *</label>
                    <input type="text" name="items[${itemCount}][product_name]" class="form-control" placeholder="e.g., Latte, Cappuccino" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Quantity *</label>
                    <input type="number" name="items[${itemCount}][quantity]" class="form-control qty-input" value="1" min="1" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Price *</label>
                    <div class="input-group">
                        <span class="input-group-text">₱</span>
                        <input type="number" name="items[${itemCount}][price]" class="form-control price-input" step="0.01" min="0" placeholder="0.00" required>
                    </div>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Subtotal</label>
                    <input type="text" class="form-control subtotal-display" value="₱0.00" disabled>
                </div>
                <div class="col-md-1 d-flex align-items-end">
                    <button type="button" class="btn btn-outline-danger btn-sm w-100 remove-item">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </div>
            <div class="row mt-2">
                <div class="col-12">
                    <label class="form-label">Special Notes (Optional)</label>
                    <textarea name="items[${itemCount}][special_notes]" class="form-control" rows="2" placeholder="e.g., Extra hot, No sugar, etc."></textarea>
                </div>
            </div>
        `;
                container.appendChild(newItem);
                itemCount++;
                attachItemListeners(newItem);
                updateOrderSummary();
            });

            function attachItemListeners(itemElement) {
                const qtyInput = itemElement.querySelector('.qty-input');
                const priceInput = itemElement.querySelector('.price-input');
                const removeBtn = itemElement.querySelector('.remove-item');

                if (qtyInput && priceInput) {
                    qtyInput.addEventListener('change', updateOrderSummary);
                    priceInput.addEventListener('change', updateOrderSummary);
                }

                if (removeBtn) {
                    removeBtn.addEventListener('click', function() {
                        itemElement.remove();
                        updateOrderSummary();
                        updateRemoveButtons();
                    });
                }
            }

            function updateRemoveButtons() {
                const items = document.querySelectorAll('.order-item');
                items.forEach(item => {
                    const removeBtn = item.querySelector('.remove-item');
                    if (removeBtn) {
                        removeBtn.style.display = items.length > 1 ? 'block' : 'none';
                    }
                });
            }

            function updateOrderSummary() {
                let totalQty = 0;
                let totalPrice = 0;

                document.querySelectorAll('.order-item').forEach(item => {
                    const qty = parseInt(item.querySelector('.qty-input').value) || 0;
                    const price = parseFloat(item.querySelector('.price-input').value) || 0;
                    const subtotal = qty * price;

                    item.querySelector('.subtotal-display').value = '₱' + subtotal.toFixed(2);

                    totalQty += qty;
                    totalPrice += subtotal;
                });

                document.getElementById('itemCount').textContent = totalQty;
                document.getElementById('subtotalAmount').textContent = '₱' + totalPrice.toFixed(2);
                document.getElementById('taxAmount').textContent = '₱0.00';
                document.getElementById('totalAmount').textContent = '₱' + totalPrice.toFixed(2);
            }

            // Initialize listeners for first item
            document.querySelectorAll('.order-item').forEach(item => {
                attachItemListeners(item);
            });

            updateRemoveButtons();
            updateOrderSummary();
        </script>
    @endpush
@endsection
