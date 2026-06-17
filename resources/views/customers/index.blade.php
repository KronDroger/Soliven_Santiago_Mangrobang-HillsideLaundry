@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-6">
        <div>
            <h1 class="h2 mb-2">Customer Management</h1>
            <p class="text-muted mb-0">Manage and track your laundry shop customers</p>
        </div>
        <div class="text-end">
            <div class="text-muted small">{{ now()->format('l, F j, Y') }}</div>
            <div class="text-primary small fw-semibold">{{ now()->format('g:i A') }}</div>
        </div>
    </div>

    <!-- Add Customer Card -->
    <div class="card mb-4">
        <div class="card-header">
            <div class="d-flex align-items-center">
                <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 32px; height: 32px;">
                    <i class="bi bi-person-plus"></i>
                </div>
                <h5 class="mb-0">Add New Customer</h5>
            </div>
        </div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">First Name *</label>
                    <input id="cfname" placeholder="Enter first name" class="form-control">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Middle Name</label>
                    <input id="cmname" placeholder="Enter middle name" class="form-control">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Last Name *</label>
                    <input id="clname" placeholder="Enter last name" class="form-control">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Contact Number</label>
                    <input id="ccontact" placeholder="Enter phone number" maxlength="11" 
                           class="form-control" oninput="this.value=this.value.replace(/[^0-9]/g,'')">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Customer Type</label>
                    <select id="ctype" class="form-select">
                        <option value="walkin">Walk-in Customer</option>
                        <option value="regular">Regular Customer</option>
                    </select>
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <button id="createCustomer" class="btn btn-primary w-100">
                        <i class="bi bi-person-plus me-2"></i>Add Customer
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Customer List Card -->
    <div class="card">
        <div class="card-header">
            <div class="d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center">
                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 32px; height: 32px;">
                        <i class="bi bi-people"></i>
                    </div>
                    <h5 class="mb-0">Customer List</h5>
                </div>
                <div class="d-flex align-items-center gap-3">
                    <div class="input-group" style="width: 280px;">
                        <span class="input-group-text bg-gray-100 border-end-0">
                            <i class="bi bi-search text-muted"></i>
                        </span>
                        <input type="text" id="customerSearch" class="form-control border-start-0" placeholder="Search customers...">
                    </div>
                    <button type="button" class="btn btn-outline-secondary btn-sm position-relative" onclick="setCustomerView('archived')">
                        <i class="bi bi-archive"></i>
                    </button>
                    <span class="badge bg-primary" id="customerCount">0 customers</span>
                </div>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover" id="customerTbl">
                    <thead>
                        <tr>
                            <th>Customer Name</th>
                            <th>Contact Info</th>
                            <th>Customer Type</th>
                            <th>Status</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Dynamic content -->
                    </tbody>
                </table>
            </div>
            
            <!-- Customer Statistics -->
            <div class="row mt-5">
                <div class="col-md-3">
                    <div class="card bg-primary-light border-0">
                        <div class="card-body text-center p-4">
                            <div class="h3 mb-2 text-primary fw-bold" id="totalCustomers">0</div>
                            <div class="text-muted">Total Customers</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-primary-light border-0">
                        <div class="card-body text-center p-4">
                            <div class="h3 mb-2 text-primary fw-bold" id="regularCustomers">0</div>
                            <div class="text-muted">Regular Customers</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-primary-light border-0">
                        <div class="card-body text-center p-4">
                            <div class="h3 mb-2 text-primary fw-bold" id="walkinCustomers">0</div>
                            <div class="text-muted">Walk-in Customers</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-primary-light border-0">
                        <div class="card-body text-center p-4">
                            <div class="h3 mb-2 text-primary fw-bold" id="newCustomers">0</div>
                            <div class="text-muted">New This Month</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Edit Customer Modal -->
<div class="modal fade" id="editCustomerModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bi bi-pencil-square me-2"></i>Edit Customer
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="editCustomerForm">
                    <input type="hidden" id="editCustomerId">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">First Name *</label>
                            <input id="editCfname" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Middle Name</label>
                            <input id="editCmname" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Last Name *</label>
                            <input id="editClname" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Contact Number</label>
                            <input id="editCcontact" maxlength="11" class="form-control">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Customer Type</label>
                            <select id="editCtype" class="form-select">
                                <option value="walkin">Walk-in Customer</option>
                                <option value="regular">Regular Customer</option>
                            </select>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="updateCustomerBtn">
                    <i class="bi bi-check-lg me-2"></i>Update Customer
                </button>
            </div>
        </div>
    </div>
</div>

<style>
.bg-primary-light { background-color: rgba(37, 99, 235, 0.1); }
.bg-success-light { background-color: rgba(16, 185, 129, 0.1); }
.bg-info-light { background-color: rgba(59, 130, 246, 0.1); }
.bg-warning-light { background-color: rgba(245, 158, 11, 0.1); }

.customer-avatar {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: var(--primary);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-weight: bold;
    font-size: 14px;
}

.status-badge {
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 500;
}

.status-regular { background: rgba(16, 185, 129, 0.1); color: #059669; }
.status-walkin { background: rgba(59, 130, 246, 0.1); color: #2563eb; }
</style>

<script>
const api = p => '/' + p.replace(/^\/+/, '');
let currentCustomerView = 'active';

function getCustomerEndpoint(view = currentCustomerView) {
    return view === 'archived' ? 'api/customers/archived' : 'api/customers';
}

function setCustomerView(view) {
    currentCustomerView = view;

    document.getElementById('activeCustomersBtn').classList.toggle('active', view === 'active');
    document.getElementById('archivedCustomersBtn').classList.toggle('active', view === 'archived');

    loadCustomers();
}

function loadCustomers() {
    axios.get(api(getCustomerEndpoint())).then(r => {
        const customers = r.data;
        const rows = customers.map(c => {
            const initials = (c.first_name.charAt(0) + (c.last_name.charAt(0) || '')).toUpperCase();
            const fullName = `${c.first_name} ${c.middle_name || ''} ${c.last_name}`.trim();
            const customerType = c.customer_type === 'regular' ? 'Regular' : 'Walk-in';
            const statusClass = c.customer_type === 'regular' ? 'status-regular' : 'status-walkin';
            const isArchived = currentCustomerView === 'archived';
            
            return `
                <tr>
                    <td>
                        <div class="d-flex align-items-center">
                            <div class="customer-avatar me-3">${initials}</div>
                            <div>
                                <div class="fw-semibold text-gray-800">${fullName}</div>
                                <div class="small text-muted">ID: ${c.id}</div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div class="text-gray-800">${c.contact || 'No contact'}</div>
                        <div class="small text-muted">${c.email || 'No email'}</div>
                    </td>
                    <td>
                        <span class="status-badge ${statusClass}">
                            <i class="bi ${c.customer_type === 'regular' ? 'bi-star' : 'bi-person'} me-1"></i>
                            ${customerType}
                        </span>
                    </td>
                    <td>
                        <span class="${isArchived ? 'text-warning' : 'text-success'}">
                            ${isArchived ? 'Archived' : 'Active'}
                        </span>
                    </td>
                    <td class="text-center">
                        <div class="btn-group btn-group-sm">
                            ${isArchived ? `
                                <button class="btn text-success" onclick="restoreCustomer(${c.id})">
                                    <i class="bi bi-arrow-counterclockwise me-1"></i>
                                </button>
                            ` : `
                                <button class="btn text-warning" onclick="editCustomer(${c.id})">
                                    <i class="bi bi-pencil me-1"></i>
                                </button>
                                <button class="btn text-danger" onclick="archiveCustomer(${c.id})">
                                    <i class="bi bi-archive me-1"></i>
                                </button>
                            `}
                        </div>
                    </td>
                </tr>
            `;
        }).join('');
        
        document.querySelector('#customerTbl tbody').innerHTML = rows;
        updateCustomerStats(customers);
        document.getElementById('customerCount').textContent = `${customers.length} ${currentCustomerView === 'archived' ? 'archived customers' : 'customers'}`;
    }).catch(err => {
        showNotification('Error loading customers: ' + (err.response?.data?.message || err.message), 'error');
    });
}

function updateCustomerStats(customers) {
    const total = customers.length;
    const regular = customers.filter(c => c.customer_type === 'regular').length;
    const walkin = customers.filter(c => c.customer_type === 'walkin').length;
    
    document.getElementById('totalCustomers').textContent = total;
    document.getElementById('regularCustomers').textContent = regular;
    document.getElementById('walkinCustomers').textContent = walkin;
    document.getElementById('newCustomers').textContent = customers.length;
}

function editCustomer(id) {
    const button = document.querySelector(`button[onclick="editCustomer(${id})"]`);
    const originalText = button.innerHTML;
    button.disabled = true;
    button.innerHTML = '<i class="bi bi-hourglass-split me-1"></i> Loading...';

    axios.get(api(`api/customers/${id}`))
        .then(response => {
            const customer = response.data;
            
            document.getElementById('editCustomerId').value = customer.id;
            document.getElementById('editCfname').value = customer.first_name;
            document.getElementById('editCmname').value = customer.middle_name || '';
            document.getElementById('editClname').value = customer.last_name;
            document.getElementById('editCcontact').value = customer.contact || '';
            document.getElementById('editCtype').value = customer.customer_type;
            
            const modal = new bootstrap.Modal(document.getElementById('editCustomerModal'));
            modal.show();
        })
        .catch(err => {
            showNotification('Error loading customer data: ' + (err.response?.data?.message || err.message), 'error');
        })
        .finally(() => {
            button.disabled = false;
            button.innerHTML = originalText;
        });
}

document.getElementById('updateCustomerBtn').addEventListener('click', function() {
    const id = document.getElementById('editCustomerId').value;
    const firstName = document.getElementById('editCfname').value.trim();
    const lastName = document.getElementById('editClname').value.trim();
    
    if (!firstName || !lastName) {
        showNotification('Please enter both first name and last name', 'error');
        return;
    }
    
    const payload = {
        first_name: firstName,
        middle_name: document.getElementById('editCmname').value.trim(),
        last_name: lastName,
        contact: document.getElementById('editCcontact').value.trim(),
        customer_type: document.getElementById('editCtype').value
    };
    
    const button = document.getElementById('updateCustomerBtn');
    const originalText = button.innerHTML;
    
    button.disabled = true;
    button.innerHTML = '<i class="bi bi-hourglass-split me-2"></i>Updating...';
    
    axios.put(api(`api/customers/${id}`), payload)
        .then(() => {
            loadCustomers();
            const modal = bootstrap.Modal.getInstance(document.getElementById('editCustomerModal'));
            modal.hide();
            showNotification('Customer updated successfully!', 'success');
        })
        .catch(err => {
            showNotification('Error updating customer: ' + (err.response?.data?.message || err.message), 'error');
        })
        .finally(() => {
            button.disabled = false;
            button.innerHTML = originalText;
        });
});

function archiveCustomer(id) {
    if (confirm('Are you sure you want to archive this customer?')) {
        axios.delete(api(`api/customers/${id}`))
            .then(() => {
                loadCustomers();
                showNotification('Customer archived successfully!', 'success');
            })
            .catch(err => {
                showNotification('Error archiving customer: ' + (err.response?.data?.message || err.message), 'error');
            });
    }
}

function restoreCustomer(id) {
    if (confirm('Are you sure you want to restore this customer?')) {
        axios.patch(api(`api/customers/${id}/restore`))
            .then(() => {
                loadCustomers();
                showNotification('Customer restored successfully!', 'success');
            })
            .catch(err => {
                showNotification('Error restoring customer: ' + (err.response?.data?.message || err.message), 'error');
            });
    }
}

function showNotification(message, type = 'success') {
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type} alert-dismissible fade show position-fixed`;
    alertDiv.style.cssText = 'top: 20px; right: 20px; z-index: 1050; min-width: 300px;';
    alertDiv.innerHTML = `
        <i class="bi bi-${type === 'success' ? 'check' : 'exclamation'}-circle me-2"></i>
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    document.body.appendChild(alertDiv);
    
    setTimeout(() => {
        if (alertDiv.parentNode) {
            alertDiv.parentNode.removeChild(alertDiv);
        }
    }, 3000);
}

document.getElementById('createCustomer').addEventListener('click', () => {
    const firstName = document.getElementById('cfname').value.trim();
    const lastName = document.getElementById('clname').value.trim();
    
    if (!firstName || !lastName) {
        showNotification('Please enter both first name and last name', 'error');
        return;
    }
    
    const payload = {
        first_name: firstName,
        middle_name: document.getElementById('cmname').value.trim(),
        last_name: lastName,
        contact: document.getElementById('ccontact').value.trim(),
        customer_type: document.getElementById('ctype').value
    };
    
    const button = document.getElementById('createCustomer');
    const originalText = button.innerHTML;
    
    button.disabled = true;
    button.innerHTML = '<i class="bi bi-hourglass-split me-2"></i>Creating...';
    
    axios.post(api('api/customers'), payload)
        .then(() => { 
            loadCustomers(); 
            document.getElementById('cfname').value = '';
            document.getElementById('cmname').value = '';
            document.getElementById('clname').value = '';
            document.getElementById('ccontact').value = '';
            
            showNotification('Customer created successfully!', 'success');
        })
        .catch(err => {
            showNotification('Error: ' + (err.response?.data?.message || err.message), 'error');
        })
        .finally(() => {
            button.disabled = false;
            button.innerHTML = originalText;
        });
});

// Search functionality
document.getElementById('customerSearch').addEventListener('input', function(e) {
    const searchTerm = e.target.value.toLowerCase();
    const rows = document.querySelectorAll('#customerTbl tbody tr');
    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(searchTerm) ? '' : 'none';
    });
});

document.getElementById('activeCustomersBtn').addEventListener('click', () => setCustomerView('active'));
document.getElementById('archivedCustomersBtn').addEventListener('click', () => setCustomerView('archived'));

window.addEventListener('DOMContentLoaded', loadCustomers);
</script>
@endsection