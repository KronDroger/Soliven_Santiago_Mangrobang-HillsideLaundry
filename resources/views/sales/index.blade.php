@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 text-gray-800 font-weight-bold">Sales Report</h1>
            <p class="text-muted small mb-0">Track and analyze your laundry shop sales performance</p>
        </div>
        <div class="text-end">
            <div class="text-muted small">{{ now()->format('l, F j, Y') }}</div>
            <div class="text-primary small font-weight-bold">{{ now()->format('g:i A') }}</div>
        </div>
    </div>
    
    <!-- Filter Card -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-gradient-primary text-white py-3">
            <div class="d-flex align-items-center">
                <i class="fas fa-filter me-2"></i>
                <h5 class="mb-0 font-weight-bold">Filter Sales Report</h5>
            </div>
        </div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label small font-weight-bold text-gray-700">From Date</label>
                    <input type="date" id="fromDate" class="form-control border" value="{{ date('Y-m-01') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label small font-weight-bold text-gray-700">To Date</label>
                    <input type="date" id="toDate" class="form-control border" value="{{ date('Y-m-d') }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label small font-weight-bold text-gray-700">Service Type</label>
                    <select id="serviceMode" class="form-select border">
                        <option value="">All Services</option>
                        <option value="drop_off">Drop Off</option>
                        <option value="self_service">Self Service</option>
                        <option value="pickup">Pickup</option>
                        <option value="delivery">Delivery</option>
                        <option value="walk_in">Walk-in</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small font-weight-bold text-gray-700">Order Status</label>
                    <select id="orderStatus" class="form-select border">
                        <option value="">All Status</option>
                        <option value="pending">Pending</option>
                        <option value="in_progress">In Progress</option>
                        <option value="completed">Completed</option>
                        <option value="claimed">Claimed</option>
                        <option value="cancelled">Cancelled</option>
                    </select>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <div class="d-flex gap-2 w-100">
                        <button id="filterBtn" class="btn btn-primary flex-fill">
                            <i class="fas fa-search me-2"></i>Apply
                        </button>
                        <a id="pdfLink" class="btn btn-secondary px-3" href="#" target="_blank" title="Export PDF">
                            <i class="fas fa-file-pdf"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Sales Summary Cards -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm bg-primary-soft">
                <div class="card-body text-center p-4">
                    <div class="text-primary mb-2">
                        <i class="fas fa-receipt fa-2x"></i>
                    </div>
                    <div class="h3 mb-1 text-primary font-weight-bold" id="totalOrders">0</div>
                    <div class="small text-muted">Total Orders</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm bg-success-soft">
                <div class="card-body text-center p-4">
                    <div class="text-success mb-2">
                        <i class="fas fa-chart-line fa-2x"></i>
                    </div>
                    <div class="h3 mb-1 text-success font-weight-bold">₱<span id="totalSales">0.00</span></div>
                    <div class="small text-muted">Total Sales</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm bg-info-soft">
                <div class="card-body text-center p-4">
                    <div class="text-info mb-2">
                        <i class="fas fa-tshirt fa-2x"></i>
                    </div>
                    <div class="h3 mb-1 text-info font-weight-bold" id="totalLoads">0</div>
                    <div class="small text-muted">Total Loads</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Sales Report Card -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-gradient-success text-white py-3">
            <div class="d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center">
                    <i class="fas fa-chart-bar me-2"></i>
                    <h5 class="mb-0 font-weight-bold">Sales Report Details</h5>
                </div>
                <div class="d-flex align-items-center gap-3">
                    <span class="badge bg-light text-dark fs-6">
                        <i class="fas fa-clock me-1"></i>
                        <span id="reportPeriod">This Month</span>
                    </span>
                </div>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="bg-light">
                        <tr>
                            <th class="small font-weight-bold text-gray-700">Date & Time</th>
                            <th class="small font-weight-bold text-gray-700">Order #</th>
                            <th class="small font-weight-bold text-gray-700">Customer</th>
                            <th class="small font-weight-bold text-gray-700">Service</th>
                            <th class="small font-weight-bold text-gray-700">Service Type</th>
                            <th class="small font-weight-bold text-gray-700">Items</th>
                            <th class="small font-weight-bold text-gray-700">Loads</th>
                            <th class="small font-weight-bold text-gray-700">Amount</th>
                            <th class="small font-weight-bold text-gray-700">Status</th>
                            <th class="small font-weight-bold text-gray-700 text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="salesReportTable">
                        <tr>
                            <td colspan="10" class="text-center py-5">
                                <div class="text-muted">
                                    <i class="fas fa-filter fa-3x mb-3"></i>
                                    <h5 class="text-muted">Apply filters to load sales data</h5>
                                    <p class="small">Select date range and filters above to view your sales report</p>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            
            <div id="noResults" class="text-center py-5 d-none">
                <div class="text-muted">
                    <i class="fas fa-search fa-3x mb-3"></i>
                    <h5 class="text-muted">No orders found</h5>
                    <p class="small">Try adjusting your filters or date range</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Inventory Usage Report Section -->
<div class="container-fluid mt-5">
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-gradient-success text-white py-3">
            <div class="d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center">
                    <i class="fas fa-boxes me-2"></i>
                    <h5 class="mb-0 font-weight-bold">Inventory Usage Report</h5>
                </div>
                <button id="exportInventoryPdf" class="btn btn-light btn-sm">
                    <i class="fas fa-file-pdf me-1"></i>Export PDF
                </button>
            </div>
        </div>
        <div class="card-body">
            <!-- Summary Cards -->
            <div class="row mb-4">
                <div class="col-md-4">
                    <div class="card bg-warning-soft border-0">
                        <div class="card-body text-center p-3">
                            <div class="text-warning mb-1">
                                <i class="fas fa-cubes fa-lg"></i>
                            </div>
                            <div class="h4 mb-0 text-warning font-weight-bold" id="totalProductsUsed">0</div>
                            <div class="small text-muted">Total Units Used</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card bg-danger-soft border-0">
                        <div class="card-body text-center p-3">
                            <div class="text-danger mb-1">
                                <i class="fas fa-dollar-sign fa-lg"></i>
                            </div>
                            <div class="h4 mb-0 text-danger font-weight-bold">₱<span id="totalInventoryCost">0.00</span></div>
                            <div class="small text-muted">Total Cost</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card bg-success-soft border-0">
                        <div class="card-body text-center p-3">
                            <div class="text-success mb-1">
                                <i class="fas fa-chart-pie fa-lg"></i>
                            </div>
                            <div class="h4 mb-0 text-success font-weight-bold">₱<span id="totalInventoryValue">0.00</span></div>
                            <div class="small text-muted">Total Value</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Inventory Usage Table -->
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Product Name</th>
                            <th>Brand</th>
                            <th>Unit</th>
                            <th class="text-center">Qty Used</th>
                            <th class="text-end">Buy Price</th>
                            <th class="text-end">Unit Price</th>
                            <th class="text-end">Total Cost</th>
                            <th class="text-end">Total Value</th>
                        </tr>
                    </thead>
                    <tbody id="inventoryUsageTableBody">
                        <tr>
                            <td colspan="9" class="text-center py-4">
                                <div class="spinner-border text-primary" role="status">
                                    <span class="visually-hidden">Loading...</span>
                                </div>
                                <p class="text-muted mt-2">Loading inventory usage data...</p>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Status Update Modal -->
<div class="modal fade" id="statusModal">
    <div class="modal-dialog modal-lg">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-gradient-primary text-white">
                <h5 class="modal-title font-weight-bold">
                    <i class="fas fa-edit me-2"></i>Update Order Status
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="currentOrderId">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label small font-weight-bold text-gray-700">Select Status</label>
                        <select id="statusSelect" class="form-select border">
                            <option value="pending">Pending</option>
                            <option value="in_progress">In Progress</option>
                            <option value="completed">Completed</option>
                            <option value="claimed">Claimed</option>
                            <option value="cancelled">Cancelled</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <div class="alert alert-info border-0 bg-info-soft">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-info-circle me-2 text-info"></i>
                                <div>
                                    <strong class="small">Order Details</strong><br>
                                    <span id="orderDetailsText" class="small">Loading order information...</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-top-0 bg-light">
                <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">
                    <i class="fas fa-times me-2"></i>Cancel
                </button>
                <button type="button" class="btn btn-primary px-4" onclick="updateOrderStatus()">
                    <i class="fas fa-save me-2"></i>Update Status
                </button>
            </div>
        </div>
    </div>
</div>

<style>
:root {
    --primary-soft: rgba(78, 115, 223, 0.15);
    --success-soft: rgba(28, 200, 138, 0.15);
    --info-soft: rgba(23, 162, 184, 0.15);
    --warning-soft: rgba(246, 194, 62, 0.15);
    --danger-soft: rgba(231, 74, 59, 0.15);
}

.card {
    border-radius: 12px;
    transition: all 0.3s ease;
}

.card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1) !important;
}

.bg-gradient-primary {
    background: linear-gradient(135deg, #4e73df 0%, #224abe 100%) !important;
}

.bg-gradient-success {
    background: linear-gradient(135deg, #1cc88a 0%, #13855c 100%) !important;
}

.bg-primary-soft { background-color: var(--primary-soft); }
.bg-success-soft { background-color: var(--success-soft); }
.bg-info-soft { background-color: var(--info-soft); }
.bg-warning-soft { background-color: var(--warning-soft); }
.bg-danger-soft { background-color: var(--danger-soft); }

.table-hover tbody tr:hover {
    background-color: rgba(78, 115, 223, 0.05);
    transform: translateX(4px);
    transition: all 0.3s ease;
}

.badge {
    font-size: 0.75rem;
    font-weight: 600;
    padding: 0.35em 0.65em;
}

.btn {
    border-radius: 8px;
    font-weight: 600;
    transition: all 0.3s ease;
}

.btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
}

.form-control, .form-select {
    border-radius: 8px;
    transition: all 0.3s ease;
}

.form-control:focus, .form-select:focus {
    border-color: #4e73df;
    box-shadow: 0 0 0 0.2rem rgba(78, 115, 223, 0.15);
}

.modal-content {
    border-radius: 12px;
    border: none;
}

.order-row {
    transition: all 0.3s ease;
}

.status-badge {
    padding: 0.5rem 1rem;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 600;
}

.status-pending { background: rgba(246, 194, 62, 0.15); color: #f6c23e; }
.status-in_progress { background: rgba(23, 162, 184, 0.15); color: #17a2b8; }
.status-completed { background: rgba(78, 115, 223, 0.15); color: #4e73df; }
.status-claimed { background: rgba(28, 200, 138, 0.15); color: #1cc88a; }
.status-cancelled { background: rgba(231, 74, 59, 0.15); color: #e74a3b; }

.action-btn {
    padding: 0.5rem 1rem;
    border-radius: 6px;
    font-size: 0.875rem;
    transition: all 0.3s ease;
}

.action-btn:hover {
    transform: translateY(-1px);
}

/* Fix for table layout */
.table td {
    vertical-align: middle;
    word-wrap: break-word;
    overflow-wrap: break-word;
}

/* Fix for items column to prevent overflow */
.table td:nth-child(6) { /* Items column */
    max-width: 200px;
    min-width: 150px;
}

/* Fix for customer column */
.table td:nth-child(3) { /* Customer column */
    max-width: 150px;
    min-width: 120px;
}

/* Fix for service column */
.table td:nth-child(4) { /* Service column */
    max-width: 120px;
    min-width: 100px;
}

/* Ensure action buttons stay properly sized */
.btn-group-sm .btn {
    padding: 0.375rem 0.75rem;
    font-size: 0.875rem;
    white-space: nowrap;
}

/* Fix for long text in items */
.items-cell {
    max-height: 60px;
    overflow: hidden;
    position: relative;
}

.items-cell.expandable {
    cursor: pointer;
}

.items-cell.expandable::after {
    content: '...';
    position: absolute;
    bottom: 0;
    right: 0;
    background: white;
    padding: 0 4px;
}

/* Custom scrollbar for table */
.table-responsive::-webkit-scrollbar {
    height: 8px;
}

.table-responsive::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 4px;
}

.table-responsive::-webkit-scrollbar-thumb {
    background: #c1c1c1;
    border-radius: 4px;
}

.table-responsive::-webkit-scrollbar-thumb:hover {
    background: #a8a8a8;
}
</style>

<script>
// Make functions globally available
@php
    $printedBy = auth()->user()->getRawOriginal('name');

    try {
        $printedBy = \Illuminate\Support\Facades\Crypt::decryptString($printedBy);
    } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
        // Keep legacy plaintext values working.
    }
@endphp

window.loadSalesReport = function() {
    const params = new URLSearchParams();
    const fromDate = document.getElementById('fromDate').value;
    const toDate = document.getElementById('toDate').value;
    
    if (fromDate) params.append('from_date', fromDate);
    if (toDate) params.append('to_date', toDate);
    
    const serviceMode = document.getElementById('serviceMode').value;
    if (serviceMode) params.append('service_mode', serviceMode);
    
    const orderStatus = document.getElementById('orderStatus').value;
    if (orderStatus) params.append('status', orderStatus);
    
    // Add current user info to PDF link
    params.append('printed_by', @json($printedBy));
    params.append('user_role', '{{ auth()->user()->role }}');
    params.append('user_email', '{{ auth()->user()->email }}');
    
    // Update report period display
    document.getElementById('reportPeriod').textContent = `${fromDate} to ${toDate}`;
    
    const tbody = document.getElementById('salesReportTable');
    const noResults = document.getElementById('noResults');
    tbody.innerHTML = `
        <tr>
            <td colspan="10" class="text-center py-4">
                <div class="d-flex justify-content-center align-items-center">
                    <div class="spinner-border spinner-border-sm text-primary me-3" role="status"></div>
                    <span class="text-muted">Loading sales data...</span>
                </div>
            </td>
        </tr>
    `;
    noResults.classList.add('d-none');
    
    axios.get(api('sales/report') + '?' + params.toString())
        .then(response => {
            const orders = response.data.data || [];
            
            document.getElementById('totalSales').textContent = parseFloat(response.data.total_sales || 0).toFixed(2);
            document.getElementById('totalOrders').textContent = response.data.total_orders || 0;
            
            // Calculate total loads
            const totalLoads = orders.reduce((sum, order) => sum + (order.number_of_loads || 1), 0);
            document.getElementById('totalLoads').textContent = totalLoads;
            
            if (orders.length === 0) {
                tbody.innerHTML = '';
                noResults.classList.remove('d-none');
                return;
            }
            
            noResults.classList.add('d-none');
            tbody.innerHTML = orders.map(order => `
                <tr class="order-row">
                    <td class="small">
                        <div class="text-gray-800 font-weight-bold">${formatDate(order.created_at)}</div>
                        <div class="text-muted">${formatTime(order.created_at)}</div>
                    </td>
                    <td>
                        <span class="font-weight-bold text-primary">${order.order_number}</span>
                    </td>
                    <td>
                        <div class="text-gray-800">${order.customer ? order.customer.first_name + ' ' + order.customer.last_name : '<span class="text-muted">Walk-in</span>'}</div>
                        <div class="small text-muted">${order.customer ? order.customer.customer_type : 'Walk-in'}</div>
                    </td>
                    <td>
                        <span class="font-weight-bold text-gray-800">${order.service ? order.service.service_type : 'N/A'}</span>
                    </td>
                    <td>
                        <span class="badge bg-secondary-soft text-secondary">
                            ${order.service_mode ? order.service_mode.replace('_', ' ').toUpperCase() : 'N/A'}
                        </span>
                    </td>
                    <td class="small items-cell">
                        <div class="text-gray-800">${getItemDetails(order)}</div>
                    </td>
                    <td>
                        <span class="badge bg-primary-soft text-primary font-weight-bold">
                            ${order.number_of_loads || 1}
                        </span>
                    </td>
                    <td>
                        <span class="font-weight-bold text-success">₱${parseFloat(order.total).toFixed(2)}</span>
                    </td>
                    <td>
                        <span class="status${getStatusBadgeClass(order.status)}">
                            ${order.status ? order.status.replace('_', ' ').toLowerCase() : 'PENDING'}
                        </span>
                    </td>
                    <td class="text-center">
                        <div class="btn-group btn-group-sm" role="group">
                            <button class="btn text-warning" onclick="openStatusModal(${order.id}, '${order.order_number}', '${order.status}')">
                                <i class="fas fa-edit me-1"></i>
                            </button>
                            ${order.status !== 'claimed' ? 
                                `<button class="btn text-success" onclick="quickClaim(${order.id})">
                                    <i class="fas fa-check me-1"></i>
                                </button>` : 
                                ''
                            }
                        </div>
                    </td>
                </tr>
            `).join('');
            
            document.getElementById('pdfLink').href = api('sales/report') + '?' + params.toString() + '&export=pdf';
        })
        .catch(error => {
            console.error('Error loading sales report:', error);
            tbody.innerHTML = `
                <tr>
                    <td colspan="10" class="text-center py-4 text-danger">
                        <div class="d-flex justify-content-center align-items-center">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <span>Error loading sales data</span>
                        </div>
                    </td>
                </tr>
            `;
            noResults.classList.add('d-none');
        });
};

window.getItemDetails = function(order) {
    let items = [];
    
    // Get items from order_details (tracking items)
    if (order.order_details && order.order_details.length > 0) {
        order.order_details.forEach(detail => {
            let itemText = `${detail.item_type ? detail.item_type.replace(/_/g, ' ') : 'Item'}: ${detail.quantity} pcs`;
            if (detail.notes) {
                itemText += ` (${detail.notes})`;
            }
            items.push(itemText);
        });
    }
    
    // Get items from pos_order_items (paid items)
    if (order.items && order.items.length > 0) {
        order.items.forEach(item => {
            items.push(`${item.item_name}: ${item.quantity} pcs`);
        });
    }
    
    // Get addons
    if (order.addons && order.addons.length > 0) {
        order.addons.forEach(addon => {
            if (addon.addon) {
                items.push(`${addon.addon.name}: ${addon.quantity} pcs`);
            }
        });
    }
    
    if (items.length === 0) {
        return '<span class="text-muted">No items</span>';
    }
    
    // Limit to 3 items for display, show more with tooltip if needed
    if (items.length <= 3) {
        return items.map(item => `<div class="mb-1">• ${item}</div>`).join('');
    } else {
        const visibleItems = items.slice(0, 3);
        const hiddenItems = items.slice(3);
        return `
            ${visibleItems.map(item => `<div class="mb-1">• ${item}</div>`).join('')}
            <div class="text-muted small">+${hiddenItems.length} more items</div>
        `;
    }
};

window.formatDate = function(dateString) {
    const date = new Date(dateString);
    return date.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
};

window.formatTime = function(dateString) {
    const date = new Date(dateString);
    return date.toLocaleTimeString('en-US', { hour: '2-digit', minute:'2-digit' });
};

window.getStatusBadgeClass = function(status) {
    return `status-${status}`;
};

window.getStatusIcon = function(status) {
    const icons = {
        'pending': 'fa-clock',
        'in_progress': 'fa-spinner',
        'completed': 'fa-check-circle',
        'claimed': 'fa-flag-checkered',
        'cancelled': 'fa-times-circle'
    };
    return icons[status] || 'fa-question-circle';
};

window.openStatusModal = function(orderId, orderNumber, currentStatus) {
    document.getElementById('currentOrderId').value = orderId;
    document.getElementById('statusSelect').value = currentStatus;
    document.getElementById('orderDetailsText').textContent = `Order: ${orderNumber} - Current Status: ${currentStatus.replace('_', ' ').toUpperCase()}`;
    
    const modal = new bootstrap.Modal(document.getElementById('statusModal'));
    modal.show();
};

window.updateOrderStatus = function() {
    const orderId = document.getElementById('currentOrderId').value;
    const newStatus = document.getElementById('statusSelect').value;
    
    if (!orderId) return;
    
    const button = document.querySelector('#statusModal .btn-primary');
    const originalText = button.innerHTML;
    
    button.disabled = true;
    button.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Updating...';
    
    axios.patch(api(`api/orders/${orderId}/status`), {
        status: newStatus
    })
    .then(response => {
        if (response.data.success) {
            showNotification('Order status updated successfully!', 'success');
            bootstrap.Modal.getInstance(document.getElementById('statusModal')).hide();
            loadSalesReport(); // Reload the table
        } else {
            alert('Error: ' + response.data.message);
        }
    })
    .catch(error => {
        alert('Error updating status: ' + (error.response?.data?.message || error.message));
    })
    .finally(() => {
        button.disabled = false;
        button.innerHTML = originalText;
    });
};

window.quickClaim = function(orderId) {
    // Find order number from the table
    const orderRow = document.querySelector(`button[onclick="quickClaim(${orderId})"]`).closest('tr');
    const orderNumber = orderRow.querySelector('td:nth-child(2)').textContent.trim();
    
    // Set modal content
    document.getElementById('claimOrderNumber').textContent = orderNumber;
    
    // Show modal
    const claimModal = new bootstrap.Modal(document.getElementById('claimModal'));
    claimModal.show();
    
    // Set up confirmation button
    document.getElementById('confirmClaimBtn').onclick = function() {
        axios.patch(api(`api/orders/${orderId}/claim`))
            .then(response => {
                if (response.data.success) {
                    claimModal.hide();
                    showNotification('Order marked as claimed!', 'success');
                    loadSalesReport(); // Reload the table
                } else {
                    claimModal.hide();
                    alert('Error: ' + response.data.message);
                }
            })
            .catch(error => {
                claimModal.hide();
                alert('Error: ' + (error.response?.data?.message || error.message));
            });
    };
};

window.showNotification = function(message, type = 'success') {
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type} alert-dismissible fade show position-fixed`;
    alertDiv.style.cssText = 'top: 20px; right: 20px; z-index: 1050; min-width: 300px;';
    alertDiv.innerHTML = `
        <i class="fas fa-${type === 'success' ? 'check' : 'exclamation'}-circle me-2"></i>
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    document.body.appendChild(alertDiv);
    
    setTimeout(() => {
        if (alertDiv.parentNode) {
            alertDiv.parentNode.removeChild(alertDiv);
        }
    }, 3000);
};

window.api = function(path) {
    return '/' + path.replace(/^\/+/, '');
};

// Initialize when page loads
document.addEventListener('DOMContentLoaded', function() {
    // Load sales report on page load
    loadSalesReport();
    loadInventoryUsage();
    
    // Filter button event
    document.getElementById('filterBtn').addEventListener('click', function() {
        loadSalesReport();
        loadInventoryUsage();
    });
    
    // Export inventory PDF button
    document.getElementById('exportInventoryPdf').addEventListener('click', function() {
        const fromDate = document.getElementById('fromDate').value;
        const toDate = document.getElementById('toDate').value;
        window.open(`/inventory/usage-report?from_date=${fromDate}&to_date=${toDate}&export=pdf`, '_blank');
    });
    
    // Enter key support for filters
    document.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            loadSalesReport();
            loadInventoryUsage();
        }
    });
});

function loadInventoryUsage() {
    const fromDate = document.getElementById('fromDate').value;
    const toDate = document.getElementById('toDate').value;
    
    axios.get(api(`inventory/usage-report?from_date=${fromDate}&to_date=${toDate}`))
        .then(response => {
            const data = response.data.data;
            const summary = response.data.summary;
            
            // Update summary cards
            document.getElementById('totalProductsUsed').textContent = summary.total_quantity.toLocaleString();
            document.getElementById('totalInventoryCost').textContent = summary.total_cost.toLocaleString('en-PH', {minimumFractionDigits: 2});
            document.getElementById('totalInventoryValue').textContent = summary.total_value.toLocaleString('en-PH', {minimumFractionDigits: 2});
            
            // Populate table
            const tbody = document.getElementById('inventoryUsageTableBody');
            
            if (data.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="9" class="text-center py-4">
                            <i class="fas fa-inbox fa-2x text-muted mb-2"></i>
                            <p class="text-muted mb-0">No inventory usage data for selected period</p>
                        </td>
                    </tr>
                `;
                return;
            }
            
            let html = '';
            data.forEach((item, index) => {
                html += `
                    <tr>
                        <td class="text-muted">${index + 1}</td>
                        <td class="font-weight-bold">${item.product_name}</td>
                        <td><span class="badge bg-info">${item.brand}</span></td>
                        <td class="text-muted small">${item.unit}</td>
                        <td class="text-center font-weight-bold text-primary">${item.total_quantity_used}</td>
                        <td class="text-end">₱${parseFloat(item.buy_price).toLocaleString('en-PH', {minimumFractionDigits: 2})}</td>
                        <td class="text-end">₱${parseFloat(item.unit_price).toLocaleString('en-PH', {minimumFractionDigits: 2})}</td>
                        <td class="text-end font-weight-bold text-danger">₱${parseFloat(item.total_cost).toLocaleString('en-PH', {minimumFractionDigits: 2})}</td>
                        <td class="text-end font-weight-bold text-success">₱${parseFloat(item.total_value).toLocaleString('en-PH', {minimumFractionDigits: 2})}</td>
                    </tr>
                `;
            });
            
            tbody.innerHTML = html;
        })
        .catch(error => {
            console.error('Error loading inventory usage:', error);
            document.getElementById('inventoryUsageTableBody').innerHTML = `
                <tr>
                    <td colspan="9" class="text-center py-4 text-danger">
                        <i class="fas fa-exclamation-triangle fa-2x mb-2"></i>
                        <p class="mb-0">Error loading inventory usage data</p>
                    </td>
                </tr>
            `;
        });
}
</script>

<!-- Claim Confirmation Modal -->
<div class="modal fade" id="claimModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-success text-white border-0">
                <h5 class="modal-title">
                    <i class="bi bi-check-circle-fill me-2"></i>Claim Order
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="text-center mb-3">
                    <i class="bi bi-flag-fill text-success" style="font-size: 3rem;"></i>
                </div>
                <h6 class="text-center mb-3">Mark this order as CLAIMED?</h6>
                <div class="alert alert-info mb-0">
                    <small>
                        <i class="bi bi-info-circle me-1"></i>
                        Order <strong id="claimOrderNumber"></strong> will be marked as claimed and completed.
                    </small>
                </div>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="bi bi-x me-1"></i>Cancel
                </button>
                <button type="button" class="btn btn-success" id="confirmClaimBtn">
                    <i class="bi bi-check-circle me-1"></i>Mark as Claimed
                </button>
            </div>
        </div>
    </div>
</div>

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
@endsection