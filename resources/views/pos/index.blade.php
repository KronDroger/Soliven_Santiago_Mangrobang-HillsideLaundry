@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-6">
        <div>
            <h1 class="h2 mb-2">Point of Sale</h1>
            <p class="text-muted mb-0">Create new laundry orders and manage customer transactions</p>
        </div>
        <div class="text-end">
            <div class="text-muted small">{{ now()->format('l, F j, Y') }}</div>
            <div class="text-primary small fw-semibold">{{ now()->format('g:i A') }}</div>
        </div>
    </div>
    
    <div class="row">
        <!-- Left Column - Forms -->
        <div class="col-lg-8">
            <!-- Item Tracking Card -->
            <div class="card mb-4">
                <div class="card-header">
                    <div class="d-flex align-items-center">
                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 32px; height: 32px;">
                            <i class="bi bi-tshirt"></i>
                        </div>
                        <h5 class="mb-0">Item Details (For Tracking Only - No Charge)</h5>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <label class="form-label">Item Type</label>
                            <select id="itemType" class="form-select">
                                <option value="">Select Item Type</option>
                                <option value="t_shirt">T-Shirt</option>
                                <option value="pants">Pants</option>
                                <option value="jacket">Jacket</option>
                                <option value="shorts">Shorts</option>
                                <option value="dress">Dress</option>
                                <option value="undergarments">Undergarments</option>
                                <option value="socks">Socks</option>
                                <option value="blanket">Blanket</option>
                                <option value="pillow_case">Pillow Case</option>
                                <option value="curtains">Curtains</option>
                                <option value="towel">Towel</option>
                                <option value="uniform">Uniform</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Quantity</label>
                            <input type="number" id="itemQty" class="form-control" value="1" min="1" placeholder="Qty">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Notes</label>
                            <input type="text" id="itemNotes" class="form-control" placeholder="Notes (optional)">
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <button type="button" id="addItem" class="btn btn-primary w-100">
                                <i class="bi bi-plus me-1"></i> Add
                            </button>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover table-sm" id="itemsTable">
                            <thead>
                                <tr>
                                    <th>Item Type</th>
                                    <th>Quantity</th>
                                    <th>Notes</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody id="itemsTableBody" class="small">
                                <!-- Items will be populated here -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            <!-- Customer & Service Card -->
            <div class="card mb-4">
                <div class="card-header">
                    <div class="d-flex align-items-center">
                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 32px; height: 32px;">
                            <i class="bi bi-people"></i>
                        </div>
                        <h5 class="mb-0">Customer & Service</h5>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row g-3 mb-4">
                        <div class="col-md-3">
                            <label class="form-label">Customer ID</label>
                            <select id="customerSelect" class="form-select">
                                <option value="">-- Select Customer --</option>
                                @foreach($customers as $customer)
                                    <option value="{{ $customer->id }}">{{ $customer->id }} - {{ $customer->first_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Name</label>
                            <input type="text" id="customerName" class="form-control" readonly>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Type</label>
                            <input type="text" id="customerType" class="form-control" readonly>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">No. of Load</label>
                            <input type="number" id="numberOfLoads" class="form-control" value="1" min="1">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Unit Price</label>
                            <input type="number" id="unitPrice" class="form-control" readonly>
                        </div>
                    </div>

                    <!-- Services Section -->
                    <div class="mb-3">
                        <h6 class="fw-semibold text-gray-700 mb-3">
                            <i class="bi bi-cone-striped me-2"></i>Select Service
                        </h6>
                        <div class="row g-3" id="servicesGrid">
                            @foreach($services as $service)
                            <div class="col-md-4 mb-3">
                                <div class="card service-card border h-100" data-id="{{ $service->id }}" data-price="{{ $service->price_per_load }}">
                                    <div class="card-body p-3 text-center">
                                        <div class="text-primary mb-2">
                                            <i class="bi bi-droplet fs-2"></i>
                                        </div>
                                        <h6 class="fw-semibold text-gray-800 mb-1">{{ $service->service_type }}</h6>
                                        <div class="service-details small text-muted">
                                            <div class="mb-1">Load: {{ $service->load_capacity_kg }} kg</div>
                                            <div class="mb-1">Type: {{ $service->per_load }}</div>
                                            <div class="text-success fw-semibold">₱{{ number_format($service->price_per_load, 2) }}/load</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <!-- Addons Card -->
            <div class="card mb-4">
                <div class="card-header">
                    <div class="d-flex align-items-center">
                        <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 32px; height: 32px;">
                            <i class="bi bi-plus-circle"></i>
                        </div>
                        <h5 class="mb-0">Addons (Paid Items)</h5>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive mb-4">
                        <table class="table table-hover table-sm" id="addonsTable">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Brand</th>
                                    <th>Unit</th>
                                    <th>Qty</th>
                                    <th>Unit Price</th>
                                    <th>Amount</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody id="addonsTableBody" class="small">
                                <!-- Addons will be populated here -->
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Select Addon</label>
                            <select id="addonSelect" class="form-select">
                                <option value="">Select Addon</option>
                                @foreach($products as $product)
                                    <option value="{{ $product->id }}" 
                                            data-name="{{ $product->name }}"
                                            data-brand="{{ $product->brand }}"
                                            data-unit="{{ $product->unit }}"
                                            data-price="{{ $product->price }}"
                                            data-stock="{{ $product->quantity }}">
                                        {{ $product->name }} - {{ $product->brand ?: 'Generic' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Quantity</label>
                            <input type="number" id="addonQty" class="form-control" value="1" min="1" placeholder="Qty">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Unit Price</label>
                            <input type="text" id="addonUnitPrice" class="form-control" readonly placeholder="Auto">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Stock</label>
                            <input type="text" id="addonStock" class="form-control" readonly placeholder="Available">
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <button type="button" id="addAddon" class="btn btn-success w-100">
                                <i class="bi bi-cart-plus me-1"></i> Add
                            </button>
                        </div>
                    </div>

                    <!-- Addon Details Preview -->
                    <div id="addonPreview" class="mt-3 p-3 bg-light rounded" style="display: none;">
                        <h6 class="fw-semibold mb-2">Selected Product Details:</h6>
                        <div class="row small">
                            <div class="col-md-3">
                                <strong>Name:</strong> <span id="previewName">-</span>
                            </div>
                            <div class="col-md-3">
                                <strong>Brand:</strong> <span id="previewBrand">-</span>
                            </div>
                            <div class="col-md-2">
                                <strong>Unit:</strong> <span id="previewUnit">-</span>
                            </div>
                            <div class="col-md-2">
                                <strong>Price:</strong> <span id="previewPrice">-</span>
                            </div>
                            <div class="col-md-2">
                                <strong>Stock:</strong> <span id="previewStock">-</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column - Order Summary -->
        <div class="col-lg-4">
            <div class="card sticky-top" style="top: 20px;">
                <div class="card-header">
                    <div class="d-flex align-items-center">
                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 32px; height: 32px;">
                            <i class="bi bi-receipt"></i>
                        </div>
                        <h5 class="mb-0">Order Summary</h5>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Item Details Summary -->
                    <div class="mb-4">
                        <h6 class="fw-semibold text-gray-700 mb-2">
                            <i class="bi bi-list-ul me-2"></i>Item Details
                        </h6>
                        <div id="itemSummaryList" class="bg-gray-50 rounded p-3 small" style="min-height: 120px; max-height: 200px; overflow-y: auto;">
                            <div class="text-center text-muted">
                                <i class="bi bi-tshirt fs-2 mb-2"></i>
                                <div>No items added</div>
                            </div>
                        </div>
                    </div>

                    <!-- Pricing Summary -->
                    <div class="mb-4">
                        <h6 class="fw-semibold text-gray-700 mb-3">
                            <i class="bi bi-calculator me-2"></i>Pricing Summary
                        </h6>
                        <div class="bg-gray-50 rounded p-3">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="small text-muted">Subtotal:</span>
                                <span class="fw-semibold text-gray-800" id="subtotal">₱0.00</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="small text-muted"></span>
                                <span class="fw-semibold text-gray-800" id="tax">₱0.00</span>
                            </div>
                            <hr class="my-2">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="fw-semibold text-gray-800">Total Amount:</span>
                                <span class="h5 fw-bold text-primary" id="total">₱0.00</span>
                            </div>
                            
                            <!-- Customer Payment Section -->
                            <div class="mt-3 pt-3 border-top">
                                <div class="mb-3">
                                    <label class="form-label small fw-semibold text-gray-700 mb-2">
                                        <i class="bi bi-cash-coin me-1"></i>Customer Money
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-success text-white">₱</span>
                                        <input type="number" id="customerMoney" class="form-control border-success" 
                                               placeholder="0.00" min="0" step="0.01" value="0">
                                    </div>
                                </div>
                                
                                <!-- Change Calculation -->
                                <div id="changeSection" style="display: none;">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="small text-muted">Change Due:</span>
                                        <span class="fw-semibold text-success" id="changeAmount">₱0.00</span>
                                    </div>
                                    <div id="insufficientPayment" class="alert alert-danger py-2 small mb-0" style="display: none;">
                                        <i class="bi bi-exclamation-triangle me-1"></i>
                                        Insufficient payment
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                   <!-- Place Order Button -->
                    <button type="button" id="placeOrder" class="btn btn-success btn-lg w-100 py-3 mb-3">
                    <i class="bi bi-check-circle me-2"></i>
                    <span class="fw-semibold">Place Order</span>
                    </button>

                    <!-- Generate Receipt Button -->
                     <button type="button" id="generateReceipt" class="btn btn-primary w-100 py-2" disabled>
                    <i class="bi bi-receipt me-2"></i>
                      <span class="fw-semibold">Generate Receipt</span>
                    </button>
                    
                    <!-- Quick Stats -->
                    <div class="mt-3 text-center">
                        <div class="row g-2">
                            <div class="col-6">
                                <div class="bg-primary text-white rounded p-2">
                                    <div class="small fw-semibold" id="itemCount">0</div>
                                    <div class="small">Items</div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="bg-success text-white rounded p-2">
                                    <div class="small fw-semibold" id="addonCount">0</div>
                                    <div class="small">Addons</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Notification Modals -->
<!-- Success Modal -->
<div class="modal fade" id="successModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-success text-white border-0">
                <h5 class="modal-title">
                    <i class="bi bi-check-circle me-2"></i>Success
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <p class="mb-0" id="successMessage"></p>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-success" data-bs-dismiss="modal">OK</button>
            </div>
        </div>
    </div>
</div>

<!-- Error Modal -->
<div class="modal fade" id="errorModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-danger text-white border-0">
                <h5 class="modal-title">
                    <i class="bi bi-exclamation-triangle me-2"></i>Error
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <p class="mb-0" id="errorMessage"></p>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-danger" data-bs-dismiss="modal">OK</button>
            </div>
        </div>
    </div>
</div>

<!-- Warning Modal -->
<div class="modal fade" id="warningModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-warning text-dark border-0">
                <h5 class="modal-title">
                    <i class="bi bi-exclamation-circle me-2"></i>Warning
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <p class="mb-0" id="warningMessage"></p>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-warning" data-bs-dismiss="modal">OK</button>
            </div>
        </div>
    </div>
</div>

<style>
.service-card {
    cursor: pointer;
    transition: all 0.3s ease;
    border-radius: 8px;
    border: 2px solid transparent;
}

.service-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    border-color: var(--primary);
}

.service-card.selected {
    background: rgba(37, 99, 235, 0.05);
    border-color: var(--primary);
}

.sticky-top {
    z-index: 1020;
}

.summary-item {
    padding: 8px 12px;
    margin-bottom: 8px;
    background: white;
    border-radius: 6px;
    border-left: 3px solid var(--primary);
}

.bg-gray-50 { background-color: var(--gray-50); }

/* Stock indicator styles */
.stock-available { color: #198754; }
.stock-low { color: #fd7e14; }
.stock-out { color: #dc3545; }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    let currentService = null;
    let addons = [];
    let itemDetails = [];
    let currentOrderId = null;

    // Customer selection handler
    document.getElementById('customerSelect').addEventListener('change', function() {
        const customerId = this.value;
        if (customerId) {
            const customer = @json($customers->keyBy('id')->toArray())[customerId];
            if (customer) {
                document.getElementById('customerName').value = customer.first_name + ' ' + customer.last_name;
                document.getElementById('customerType').value = customer.customer_type;
            }
        } else {
            document.getElementById('customerName').value = '';
            document.getElementById('customerType').value = '';
        }
    });

    // Service selection handler
    document.querySelectorAll('.service-card').forEach(card => {
        card.addEventListener('click', function() {
            document.querySelectorAll('.service-card').forEach(c => c.classList.remove('selected'));
            this.classList.add('selected');
            
            currentService = {
                id: this.dataset.id,
                price: parseFloat(this.dataset.price),
                name: this.querySelector('h6').textContent
            };
            
            document.getElementById('unitPrice').value = currentService.price;
            calculateTotals();
            updateItemSummary();
            updateCounts();
            calculateChange();
        });
    });

    // Addon selection handler - Show product details
    document.getElementById('addonSelect').addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        const preview = document.getElementById('addonPreview');
        
        if (selectedOption.value) {
            // Show product details
            document.getElementById('previewName').textContent = selectedOption.dataset.name;
            document.getElementById('previewBrand').textContent = selectedOption.dataset.brand || 'Generic';
            document.getElementById('previewUnit').textContent = selectedOption.dataset.unit || 'Unit';
            document.getElementById('previewPrice').textContent = '₱' + parseFloat(selectedOption.dataset.price).toFixed(2);
            
            const stock = parseInt(selectedOption.dataset.stock);
            document.getElementById('previewStock').textContent = stock;
            
            // Update stock indicator
            const stockSpan = document.getElementById('previewStock');
            stockSpan.className = '';
            if (stock > 10) {
                stockSpan.classList.add('stock-available');
            } else if (stock > 0) {
                stockSpan.classList.add('stock-low');
            } else {
                stockSpan.classList.add('stock-out');
            }
            
            // Update form fields
            document.getElementById('addonUnitPrice').value = '₱' + parseFloat(selectedOption.dataset.price).toFixed(2);
            document.getElementById('addonStock').value = stock + ' available';
            
            // Show preview
            preview.style.display = 'block';
        } else {
            preview.style.display = 'none';
            document.getElementById('addonUnitPrice').value = '';
            document.getElementById('addonStock').value = '';
        }
    });

    // Add item handler
    document.getElementById('addItem').addEventListener('click', function() {
        const itemType = document.getElementById('itemType').value;
        const quantity = parseInt(document.getElementById('itemQty').value);
        const notes = document.getElementById('itemNotes').value;

        if (!itemType) {
            showWarning('Please select an item type');
            return;
        }

        if (quantity < 1 || isNaN(quantity)) {
            showWarning('Please enter a valid quantity');
            return;
        }

        const item = {
            type: itemType,
            quantity: quantity,
            notes: notes,
            displayName: document.getElementById('itemType').options[document.getElementById('itemType').selectedIndex].text
        };

        itemDetails.push(item);
        updateItemsTable();
        updateItemSummary();
        updateCounts();
        calculateChange();

        // Reset form
        document.getElementById('itemType').value = '';
        document.getElementById('itemQty').value = 1;
        document.getElementById('itemNotes').value = '';
    });

    function updateItemsTable() {
        const tbody = document.getElementById('itemsTableBody');
        tbody.innerHTML = itemDetails.map((item, index) => `
            <tr>
                <td class="fw-semibold">${item.displayName}</td>
                <td>${item.quantity}</td>
                <td class="small">${item.notes || '-'}</td>
                <td class="text-center">
                    <button type="button" class="btn btn-outline-danger btn-sm" onclick="removeItem(${index})">
                        <i class="bi bi-trash me-1"></i> Delete
                    </button>
                </td>
            </tr>
        `).join('');
    }

    window.removeItem = function(index) {
        if (index >= 0 && index < itemDetails.length) {
            itemDetails.splice(index, 1);
            updateItemsTable();
            updateItemSummary();
            updateCounts();
            calculateChange();
        }
    };

    function updateItemSummary() {
        const summaryList = document.getElementById('itemSummaryList');
        
        if (itemDetails.length === 0) {
            summaryList.innerHTML = `
                <div class="text-center text-muted">
                    <i class="bi bi-tshirt fs-2 mb-2"></i>
                    <div>No items added</div>
                </div>
            `;
            return;
        }

        let summaryHTML = '';
        itemDetails.forEach(item => {
            summaryHTML += `
                <div class="summary-item">
                    <div class="fw-semibold">${item.displayName}</div>
                    <div class="small text-muted">Quantity: ${item.quantity} pcs</div>
                    ${item.notes ? `<div class="small text-muted">Notes: ${item.notes}</div>` : ''}
                </div>
            `;
        });
        
        summaryList.innerHTML = summaryHTML;
    }

    // Add addon handler
    document.getElementById('addAddon').addEventListener('click', function() {
        const addonSelect = document.getElementById('addonSelect');
        const selectedOption = addonSelect.options[addonSelect.selectedIndex];
        const quantity = parseInt(document.getElementById('addonQty').value);

        if (!selectedOption.value) {
            showWarning('Please select an addon');
            return;
        }

        if (quantity < 1 || isNaN(quantity)) {
            showWarning('Please enter a valid quantity');
            return;
        }

        // Check stock availability
        const stock = parseInt(selectedOption.dataset.stock);
        if (stock < quantity) {
            showError(`Insufficient stock! Only ${stock} items available.`);
            return;
        }

        const addon = {
            id: selectedOption.value,
            name: selectedOption.dataset.name,
            brand: selectedOption.dataset.brand,
            unit: selectedOption.dataset.unit,
            quantity: quantity,
            unitPrice: parseFloat(selectedOption.dataset.price),
            amount: parseFloat(selectedOption.dataset.price) * quantity
        };

        addons.push(addon);
        updateAddonsTable();
        calculateTotals();
        updateCounts();
        calculateChange();

        // Reset form
        addonSelect.value = '';
        document.getElementById('addonQty').value = 1;
        document.getElementById('addonUnitPrice').value = '';
        document.getElementById('addonStock').value = '';
        document.getElementById('addonPreview').style.display = 'none';
    });

    function updateAddonsTable() {
        const tbody = document.getElementById('addonsTableBody');
        tbody.innerHTML = addons.map((addon, index) => `
            <tr>
                <td class="fw-semibold">${addon.name}</td>
                <td>
                    <span class="badge bg-secondary">${addon.brand || 'Generic'}</span>
                </td>
                <td>${addon.unit || 'Unit'}</td>
                <td>${addon.quantity}</td>
                <td>₱${addon.unitPrice.toFixed(2)}</td>
                <td class="fw-semibold text-success">₱${addon.amount.toFixed(2)}</td>
                <td class="text-center">
                    <button type="button" class="btn btn-outline-danger btn-sm" onclick="removeAddon(${index})">
                        <i class="bi bi-trash me-1"></i> Delete
                    </button>
                </td>
            </tr>
        `).join('');
    }

    window.removeAddon = function(index) {
        if (index >= 0 && index < addons.length) {
            addons.splice(index, 1);
            updateAddonsTable();
            calculateTotals();
            updateCounts();
            calculateChange();
        }
    };

    function calculateTotals() {
        let subtotal = 0;

        if (currentService) {
            const loads = parseInt(document.getElementById('numberOfLoads').value) || 1;
            subtotal += currentService.price * loads;
        }

        addons.forEach(addon => {
            subtotal += addon.amount;
        });

        const tax = subtotal * 0.12;
        const total = subtotal + tax;

        document.getElementById('subtotal').textContent = '₱' + subtotal.toFixed(2);
        document.getElementById('tax').textContent = '₱' + tax.toFixed(2);
        document.getElementById('total').textContent = '₱' + total.toFixed(2);
        
        calculateChange();
    }

    function calculateChange() {
        const customerMoney = parseFloat(document.getElementById('customerMoney').value) || 0;
        const total = parseFloat(document.getElementById('total').textContent.replace('₱', '')) || 0;
        const change = customerMoney - total;

        const changeSection = document.getElementById('changeSection');
        const changeAmount = document.getElementById('changeAmount');
        const insufficientPayment = document.getElementById('insufficientPayment');

        if (customerMoney > 0) {
            changeSection.style.display = 'block';
            
            if (change >= 0) {
                changeAmount.textContent = '₱' + change.toFixed(2);
                changeAmount.classList.remove('text-danger');
                changeAmount.classList.add('text-success');
                insufficientPayment.style.display = 'none';
            } else {
                changeAmount.textContent = '₱' + Math.abs(change).toFixed(2);
                changeAmount.classList.remove('text-success');
                changeAmount.classList.add('text-danger');
                insufficientPayment.style.display = 'block';
            }
        } else {
            changeSection.style.display = 'none';
        }
    }

    function updateCounts() {
        document.getElementById('itemCount').textContent = itemDetails.length;
        document.getElementById('addonCount').textContent = addons.length;
    }

    // Event listeners for dynamic calculations
    document.getElementById('numberOfLoads').addEventListener('input', function() {
        calculateTotals();
        updateItemSummary();
        calculateChange();
    });

    document.getElementById('customerMoney').addEventListener('input', function() {
        calculateChange();
    });

    // Place order handler
    document.getElementById('placeOrder').addEventListener('click', function() {
        if (!currentService) {
            showWarning('Please select a service');
            return;
        }

        const customerMoney = parseFloat(document.getElementById('customerMoney').value) || 0;
        const total = parseFloat(document.getElementById('total').textContent.replace('₱', '')) || 0;
        
        if (customerMoney < total) {
            showWarning('Please enter sufficient customer payment amount');
            document.getElementById('customerMoney').focus();
            return;
        }

        if (itemDetails.length === 0 && addons.length === 0) {
            showWarning('Please add at least one item or addon');
            return;
        }

        const orderData = {
            customer_id: document.getElementById('customerSelect').value || null,
            service_id: currentService.id,
            service_mode: 'drop_off',
            number_of_loads: parseInt(document.getElementById('numberOfLoads').value) || 1,
            item_details: itemDetails,
            items: addons.map(addon => ({
                product_id: addon.id,
                quantity: addon.quantity
            })),
            amount_paid: customerMoney,
            payment_method: 'cash'
        };

        const button = this;
        const originalText = button.innerHTML;
        
        button.disabled = true;
        button.innerHTML = '<i class="bi bi-hourglass-split me-2"></i>Processing...';

        fetch('{{ route("pos.checkout") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify(orderData)
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                currentOrderId = data.order.id;
                document.getElementById('generateReceipt').disabled = false;
                showSuccess('Order placed successfully! You can now generate a receipt.');
                resetForm();
            } else {
                showError('Error: ' + (data.message || 'Unknown error occurred'));
            }
        })
        .catch(error => {
            showError('Error placing order. Please try again.');
            console.error(error);
        })
        .finally(() => {
            button.disabled = false;
            button.innerHTML = originalText;
        });
    });

    function resetForm() {
        currentService = null;
        addons = [];
        itemDetails = [];
        
        document.querySelectorAll('.service-card').forEach(c => c.classList.remove('selected'));
        document.getElementById('customerSelect').value = '';
        document.getElementById('customerName').value = '';
        document.getElementById('customerType').value = '';
        document.getElementById('numberOfLoads').value = 1;
        document.getElementById('unitPrice').value = '';
        document.getElementById('customerMoney').value = '0';
        document.getElementById('addonsTableBody').innerHTML = '';
        document.getElementById('itemsTableBody').innerHTML = '';
        document.getElementById('changeSection').style.display = 'none';
        document.getElementById('addonPreview').style.display = 'none';
        
        updateItemSummary();
        calculateTotals();
        updateCounts();
    }

    // Generate receipt handler
    document.getElementById('generateReceipt').addEventListener('click', function() {
        if (!currentOrderId) {
            showWarning('No order found. Please place an order first.');
            return;
        }

        window.open(`/pos/receipt/${currentOrderId}`, '_blank');
    });

    // Modal helper functions
    function showSuccess(message) {
        document.getElementById('successMessage').textContent = message;
        const modal = new bootstrap.Modal(document.getElementById('successModal'));
        modal.show();
    }

    function showError(message) {
        document.getElementById('errorMessage').textContent = message;
        const modal = new bootstrap.Modal(document.getElementById('errorModal'));
        modal.show();
    }

    function showWarning(message) {
        document.getElementById('warningMessage').textContent = message;
        const modal = new bootstrap.Modal(document.getElementById('warningModal'));
        modal.show();
    }

    // Initialize
    updateCounts();
    calculateTotals();
    calculateChange();
});
</script>
@endsection