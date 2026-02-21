@extends('layouts.manager-layout')

@section('title', 'Inventory Management - CaféEase Manager')

@section('content')
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-8">
        <h1 class="text-3xl font-bold text-cafeease-900 flex items-center gap-3">
            <i class="fas fa-boxes text-cafeease-600"></i>
            Inventory Management
        </h1>
        <button class="btn btn-cafeease gap-2" onclick="document.getElementById('addItemModal').showModal()">
            <i class="fas fa-plus"></i>
            Add Item
        </button>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
        <div class="stat-box border-l-4 border-error">
            <div class="text-3xl font-bold text-error" id="critical-count">0</div>
            <div class="text-sm text-gray-500">Critical Items</div>
        </div>
        <div class="stat-box border-l-4 border-warning">
            <div class="text-3xl font-bold text-warning" id="low-count">0</div>
            <div class="text-sm text-gray-500">Low Stock Items</div>
        </div>
        <div class="stat-box border-l-4 border-info">
            <div class="text-3xl font-bold text-info" id="overstock-count">0</div>
            <div class="text-sm text-gray-500">Overstocked Items</div>
        </div>
        <div class="stat-box border-l-4 border-success">
            <div class="text-3xl font-bold text-success" id="optimal-count">0</div>
            <div class="text-sm text-gray-500">Optimal Items</div>
        </div>
    </div>

    <!-- Alerts -->
    <div id="critical-alerts" class="mb-6"></div>
    <div id="overstock-alerts" class="mb-6"></div>

    <!-- Inventory Card -->
    <div class="card-cafeease mb-8">
        <div class="card-body">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
                <h2 class="card-title text-cafeease-600 text-2xl">
                    <i class="fas fa-list"></i>
                    Stock Items
                </h2>
                <select id="filterStatus" class="select select-bordered select-sm w-full sm:w-48">
                    <option value="">All Items</option>
                    <option value="critical">Critical</option>
                    <option value="low">Low Stock</option>
                    <option value="optimal">Optimal</option>
                    <option value="overstock">Overstocked</option>
                </select>
            </div>

            <!-- Empty State -->
            <div id="inventory-container" class="text-center py-12">
                <i class="fas fa-inbox text-6xl text-gray-300 mb-4"></i>
                <h3 class="text-2xl font-bold text-gray-600 mb-2">No Inventory Items Yet</h3>
                <p class="text-gray-500 mb-6">Start by adding your menu items and raw ingredients to track inventory.</p>
                <button class="btn btn-cafeease gap-2" onclick="document.getElementById('addItemModal').showModal()">
                    <i class="fas fa-plus"></i>
                    Add Your First Item
                </button>
            </div>

            <!-- Table -->
            <div id="inventory-table-container" style="display: none;">
                <div class="overflow-x-auto">
                    <table class="table table-zebra w-full">
                        <thead class="bg-cafeease-600 text-white">
                            <tr>
                                <th>Item Name</th>
                                <th>Category</th>
                                <th>Price</th>
                                <th>Cost</th>
                                <th>Current Stock</th>
                                <th>Par Level</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="inventory-tbody"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Suppliers Card -->
    <div class="card-cafeease mb-8">
        <div class="card-body">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
                <h2 class="card-title text-cafeease-600 text-2xl">
                    <i class="fas fa-phone"></i>
                    Supplier Contacts
                </h2>
                <button class="btn btn-cafeease btn-sm gap-2"
                    onclick="document.getElementById('addSupplierModal').showModal()">
                    <i class="fas fa-plus"></i>
                    Add Supplier
                </button>
            </div>

            <!-- Empty State -->
            <div id="suppliers-container" class="text-center py-12">
                <i class="fas fa-address-card text-6xl text-gray-300 mb-4"></i>
                <h3 class="text-2xl font-bold text-gray-600 mb-2">No Suppliers Added Yet</h3>
                <p class="text-gray-500 mb-6">Add supplier contact information for quick reference when ordering.</p>
                <button class="btn btn-cafeease gap-2" onclick="document.getElementById('addSupplierModal').showModal()">
                    <i class="fas fa-plus"></i>
                    Add Your First Supplier
                </button>
            </div>

            <!-- Suppliers Grid -->
            <div id="suppliers-grid" class="grid grid-cols-1 md:grid-cols-3 gap-4" style="display: none;"></div>
        </div>
    </div>

    <!-- Add Item Modal -->
    <dialog id="addItemModal" class="modal">
        <div class="modal-box w-full max-w-3xl max-h-[90vh] overflow-y-auto">
            <h3 class="font-bold text-lg mb-2 flex items-center gap-2">
                <i class="fas fa-plus text-cafeease-600"></i>
                Add New Item
            </h3>
            <p class="text-gray-600 text-sm mb-6">Add a new item to your inventory with automated stock tracking.</p>

            <form id="addItemForm" class="form-control space-y-4">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="form-control">
                        <label class="label">
                            <span class="label-text font-semibold">Item Name *</span>
                        </label>
                        <input type="text" id="itemName" placeholder="e.g., Caramel Macchiato"
                            class="input input-bordered" required>
                    </div>
                    <div class="form-control">
                        <label class="label">
                            <span class="label-text font-semibold">Category *</span>
                        </label>
                        <select id="itemCategory" class="select select-bordered" required>
                            <option value="">Select Category</option>
                            <option value="Beverages">Beverages</option>
                            <option value="Pastries">Pastries</option>
                            <option value="Snacks">Snacks</option>
                            <option value="Raw Materials">Raw Materials</option>
                            <option value="Supplies">Supplies</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="form-control">
                        <label class="label">
                            <span class="label-text font-semibold">Price (₱) *</span>
                        </label>
                        <input type="number" id="itemPrice" placeholder="5.50" step="0.01"
                            class="input input-bordered" required>
                    </div>
                    <div class="form-control">
                        <label class="label">
                            <span class="label-text font-semibold">Cost (₱) *</span>
                        </label>
                        <input type="number" id="itemCost" placeholder="1.80" step="0.01"
                            class="input input-bordered" required>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div class="form-control">
                        <label class="label">
                            <span class="label-text font-semibold text-sm">Current Stock *</span>
                        </label>
                        <input type="number" id="currentStock" placeholder="50" class="input input-bordered" required>
                    </div>
                    <div class="form-control">
                        <label class="label">
                            <span class="label-text font-semibold text-sm">Par Level *</span>
                        </label>
                        <input type="number" id="parLevel" placeholder="100" class="input input-bordered" required>
                        <label class="label">
                            <span class="label-text-alt text-xs">Ideal level</span>
                        </label>
                    </div>
                    <div class="form-control">
                        <label class="label">
                            <span class="label-text font-semibold text-sm">Reorder Point *</span>
                        </label>
                        <input type="number" id="reorderPoint" placeholder="25" class="input input-bordered" required>
                        <label class="label">
                            <span class="label-text-alt text-xs">Min before alert</span>
                        </label>
                    </div>
                    <div class="form-control">
                        <label class="label">
                            <span class="label-text font-semibold text-sm">Reorder Qty *</span>
                        </label>
                        <input type="number" id="reorderQty" placeholder="50" class="input input-bordered" required>
                        <label class="label">
                            <span class="label-text-alt text-xs">Order amount</span>
                        </label>
                    </div>
                </div>

                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i>
                    <span><strong>Auto-Tracking:</strong> System prevents shortages and overstocking (max 150% of par
                        level)</span>
                </div>
            </form>

            <div class="modal-action mt-6">
                <button type="button" class="btn"
                    onclick="document.getElementById('addItemModal').close()">Cancel</button>
                <button type="button" class="btn-cafeease" onclick="addInventoryItem()">Add Item</button>
            </div>
        </div>
        <form method="dialog" class="modal-backdrop">
            <button>close</button>
        </form>
    </dialog>

    <!-- Add Supplier Modal -->
    <dialog id="addSupplierModal" class="modal">
        <div class="modal-box w-full max-w-2xl max-h-[90vh] overflow-y-auto">
            <h3 class="font-bold text-lg mb-2 flex items-center gap-2">
                <i class="fas fa-plus text-cafeease-600"></i>
                Add Supplier Contact
            </h3>
            <p class="text-gray-600 text-sm mb-6">Add a new supplier contact for easy reference.</p>

            <form id="addSupplierForm" class="form-control space-y-4">
                <div class="form-control">
                    <label class="label">
                        <span class="label-text font-semibold">Supplier Name *</span>
                    </label>
                    <input type="text" id="supplierName" placeholder="e.g., Coffee Bean Co."
                        class="input input-bordered" required>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="form-control">
                        <label class="label">
                            <span class="label-text font-semibold">Contact Person *</span>
                        </label>
                        <input type="text" id="contactPerson" placeholder="e.g., John Smith"
                            class="input input-bordered" required>
                    </div>
                    <div class="form-control">
                        <label class="label">
                            <span class="label-text font-semibold">Phone Number *</span>
                        </label>
                        <input type="tel" id="phoneNumber" placeholder="e.g., (555) 123-4567"
                            class="input input-bordered" required>
                    </div>
                </div>

                <div class="form-control">
                    <label class="label">
                        <span class="label-text font-semibold">Email (Optional)</span>
                    </label>
                    <input type="email" id="supplierEmail" placeholder="e.g., john@coffeebean.com"
                        class="input input-bordered">
                </div>

                <div class="form-control">
                    <label class="label">
                        <span class="label-text font-semibold">Items Supplied (Optional)</span>
                    </label>
                    <input type="text" id="itemsSupplied" placeholder="e.g., Coffee Beans, Filters"
                        class="input input-bordered">
                </div>
            </form>

            <div class="modal-action mt-6">
                <button type="button" class="btn"
                    onclick="document.getElementById('addSupplierModal').close()">Cancel</button>
                <button type="button" class="btn-cafeease" onclick="addSupplier()">Add Supplier</button>
            </div>
        </div>
        <form method="dialog" class="modal-backdrop">
            <button>close</button>
        </form>
    </dialog>

    @push('scripts')
        <script>
            let inventoryItems = [];
            let suppliers = [];
            let currentFilter = '';

            document.addEventListener('DOMContentLoaded', function() {
                loadInventory();
                loadSuppliers();
                loadAlerts();

                document.getElementById('filterStatus').addEventListener('change', function() {
                    currentFilter = this.value;
                    displayInventory();
                });
            });

            function getCsrfToken() {
                const token = document.querySelector('meta[name="csrf-token"]');
                return token ? token.getAttribute('content') : '';
            }

            function loadInventory() {
                fetch('/api/inventory/items', {
                        method: 'GET',
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': getCsrfToken(),
                        }
                    })
                    .then(response => {
                        console.log('Load inventory response:', response.status);
                        return response.json();
                    })
                    .then(data => {
                        console.log('Inventory data:', data);
                        inventoryItems = Array.isArray(data) ? data : [];
                        displayInventory();
                    })
                    .catch(error => {
                        console.error('Error loading inventory:', error);
                    });
            }

            function loadSuppliers() {
                fetch('/api/suppliers', {
                        method: 'GET',
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': getCsrfToken(),
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        console.log('Suppliers data:', data);
                        suppliers = Array.isArray(data) ? data : [];
                        displaySuppliers();
                    })
                    .catch(error => {
                        console.error('Error loading suppliers:', error);
                    });
            }

            function loadAlerts() {
                fetch('/api/inventory/alerts', {
                        method: 'GET',
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': getCsrfToken(),
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        console.log('Alerts data:', data);
                        displayAlerts(data);
                    })
                    .catch(error => {
                        console.error('Error loading alerts:', error);
                    });
            }

            function displayAlerts(alerts) {
                document.getElementById('critical-count').textContent = alerts.critical?.length || 0;
                document.getElementById('low-count').textContent = alerts.low?.length || 0;
                document.getElementById('overstock-count').textContent = alerts.overstock?.length || 0;
                document.getElementById('optimal-count').textContent = alerts.optimal?.length || 0;

                let criticalHtml = '';
                let overstockHtml = '';

                if (alerts.critical?.length > 0) {
                    criticalHtml =
                        '<div class="alert alert-error mb-4"><div class="flex-1"><h6 class="font-bold flex items-center gap-2"><i class="fas fa-exclamation-circle"></i>Critical Stock Alert</h6>';
                    alerts.critical.forEach(item => {
                        criticalHtml += `
                    <div class="text-sm mt-2 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-2">
                        <div><strong>${item.name}</strong> - Current: ${item.current} / Reorder: ${item.reorder_point}</div>
                        <button class="btn btn-sm btn-cafeease gap-1 whitespace-nowrap" onclick="openAdjustModal(${item.id})">
                            <i class="fas fa-shopping-cart"></i>Reorder
                        </button>
                    </div>
                `;
                    });
                    criticalHtml += '</div></div>';
                }

                if (alerts.overstock?.length > 0) {
                    overstockHtml =
                        '<div class="alert alert-info mb-4"><div class="flex-1"><h6 class="font-bold flex items-center gap-2"><i class="fas fa-box-open"></i>Overstock Warning</h6>';
                    alerts.overstock.forEach(item => {
                        overstockHtml +=
                            `<div class="text-sm mt-1"><strong>${item.name}</strong> - Current: ${item.current} (Excess: ${item.excess} units)</div>`;
                    });
                    overstockHtml += '</div></div>';
                }

                document.getElementById('critical-alerts').innerHTML = criticalHtml;
                document.getElementById('overstock-alerts').innerHTML = overstockHtml;
            }

            function displayInventory() {
                const container = document.getElementById('inventory-container');
                const tableContainer = document.getElementById('inventory-table-container');
                const tbody = document.getElementById('inventory-tbody');

                let filtered = inventoryItems;
                if (currentFilter) {
                    filtered = inventoryItems.filter(item => item.stock_status === currentFilter);
                }

                if (inventoryItems.length === 0) {
                    tableContainer.style.display = 'none';
                    container.style.display = 'block';
                    return;
                }

                container.style.display = 'none';
                tableContainer.style.display = 'block';
                tbody.innerHTML = '';

                filtered.forEach((item) => {
                    const statusClass = item.stock_status;
                    let statusBadge = '';

                    if (statusClass === 'critical') statusBadge = '<span class="badge badge-error">Critical</span>';
                    else if (statusClass === 'low') statusBadge = '<span class="badge badge-warning">Low</span>';
                    else if (statusClass === 'overstock') statusBadge =
                        '<span class="badge badge-info">Overstock</span>';
                    else statusBadge = '<span class="badge badge-success">Optimal</span>';

                    const row = document.createElement('tr');
                    row.innerHTML = `
                <td class="font-semibold">${item.name}</td>
                <td>${item.category}</td>
                <td>₱${parseFloat(item.price).toFixed(2)}</td>
                <td>₱${parseFloat(item.cost).toFixed(2)}</td>
                <td>
                    <div class="flex items-center gap-2">
                        <span>${item.current_stock}</span>
                        <progress class="progress progress-${
                            statusClass === 'critical' ? 'error' :
                            statusClass === 'low' ? 'warning' :
                            statusClass === 'overstock' ? 'info' : 'success'
                        } w-24" value="${Math.min(item.stock_percentage, 100)}" max="100"></progress>
                    </div>
                </td>
                <td>${item.par_level}</td>
                <td>${statusBadge}</td>
                <td>
                    <div class="flex gap-1">
                        <button class="btn btn-xs btn-ghost" onclick="openAdjustModal(${item.id})" title="Adjust Stock">
                            <i class="fas fa-plus"></i>
                        </button>
                        <button class="btn btn-xs btn-ghost" onclick="viewHistory(${item.id})" title="View History">
                            <i class="fas fa-history"></i>
                        </button>
                    </div>
                </td>
            `;
                    tbody.appendChild(row);
                });
            }

            function displaySuppliers() {
                const container = document.getElementById('suppliers-container');
                const grid = document.getElementById('suppliers-grid');

                if (suppliers.length === 0) {
                    grid.style.display = 'none';
                    container.style.display = 'block';
                    return;
                }

                container.style.display = 'none';
                grid.style.display = 'grid';
                grid.innerHTML = '';

                suppliers.forEach((supplier) => {
                    const card = document.createElement('div');
                    card.className = 'card bg-base-100 border border-gray-200 shadow-md';
                    card.innerHTML = `
                <div class="card-body">
                    <h3 class="card-title text-cafeease-600 text-base">${supplier.name}</h3>
                    <p class="font-semibold text-sm">${supplier.contact_person}</p>
                    <p class="text-sm"><i class="fas fa-phone text-cafeease-600 mr-2"></i>${supplier.phone}</p>
                    ${supplier.email ? `<p class="text-sm"><i class="fas fa-envelope text-cafeease-600 mr-2"></i>${supplier.email}</p>` : ''}
                    ${supplier.items_supplied ? `<p class="text-sm text-cafeease-600"><strong>Supplies:</strong> ${supplier.items_supplied}</p>` : ''}
                    <div class="card-actions justify-end mt-3">
                        <button class="btn btn-sm btn-error gap-1" onclick="deleteSupplier(${supplier.id})">
                            <i class="fas fa-trash"></i>Delete
                        </button>
                    </div>
                </div>
            `;
                    grid.appendChild(card);
                });
            }

            function addInventoryItem() {
                const itemData = {
                    name: document.getElementById('itemName').value,
                    category: document.getElementById('itemCategory').value,
                    price: parseFloat(document.getElementById('itemPrice').value),
                    cost: parseFloat(document.getElementById('itemCost').value),
                    current_stock: parseInt(document.getElementById('currentStock').value),
                    par_level: parseInt(document.getElementById('parLevel').value),
                    reorder_point: parseInt(document.getElementById('reorderPoint').value),
                    reorder_quantity: parseInt(document.getElementById('reorderQty').value),
                };

                console.log('Adding item:', itemData);

                fetch('/api/inventory/items', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': getCsrfToken(),
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json',
                        },
                        body: JSON.stringify(itemData),
                    })
                    .then(response => {
                        console.log('Add item response:', response.status);
                        return response.json();
                    })
                    .then(data => {
                        console.log('Add item data:', data);
                        if (data.success) {
                            document.getElementById('addItemModal').close();
                            document.getElementById('addItemForm').reset();
                            loadInventory();
                            loadAlerts();
                            alert('Item added successfully!');
                        } else {
                            alert('Error: ' + (data.message || 'Unknown error'));
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Error adding item: ' + error.message);
                    });
            }

            function openAdjustModal(itemId) {
                alert('Adjust stock feature for item ' + itemId);
            }

            function viewHistory(itemId) {
                alert('History feature for item ' + itemId);
            }

            function addSupplier() {
                const supplierData = {
                    name: document.getElementById('supplierName').value,
                    contact_person: document.getElementById('contactPerson').value,
                    phone: document.getElementById('phoneNumber').value,
                    email: document.getElementById('supplierEmail').value,
                    items_supplied: document.getElementById('itemsSupplied').value,
                };

                fetch('/api/suppliers', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': getCsrfToken(),
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json',
                        },
                        body: JSON.stringify(supplierData),
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            document.getElementById('addSupplierModal').close();
                            document.getElementById('addSupplierForm').reset();
                            loadSuppliers();
                            alert('Supplier added successfully!');
                        } else {
                            alert('Error: ' + data.message);
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Error adding supplier');
                    });
            }

            function deleteSupplier(id) {
                if (confirm('Are you sure you want to delete this supplier?')) {
                    fetch(`/api/suppliers/${id}`, {
                            method: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': getCsrfToken(),
                                'X-Requested-With': 'XMLHttpRequest',
                                'Accept': 'application/json',
                            },
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                loadSuppliers();
                                alert('Supplier deleted successfully!');
                            }
                        });
                }
            }
        </script>
    @endpush
@endsection
