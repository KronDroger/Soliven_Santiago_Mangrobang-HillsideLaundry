@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-6">
        <div>
            <h1 class="h2 mb-2">Inventory Management</h1>
            <p class="text-muted mb-0">Manage services and products for your laundry business</p>
        </div>
        <div class="text-end">
            <div class="text-muted small">{{ now()->format('l, F j, Y') }}</div>
            <div class="text-primary small fw-semibold">{{ now()->format('g:i A') }}</div>
        </div>
    </div>

    <!-- Services Card -->
    <div class="card mb-4">
        <div class="card-header">
            <div class="d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center">
                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 32px; height: 32px;">
                        <i class="bi bi-cone-striped"></i>
                    </div>
                    <h5 class="mb-0">Laundry Services</h5>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <div class="input-group" style="width: 250px;">
                        <span class="input-group-text bg-gray-100 border-end-0">
                            <i class="bi bi-search text-muted"></i>
                        </span>
                        <input type="text" id="productSearch" class="form-control border-start-0" placeholder="Search Services...">
                    </div>
                    <a href="{{ route('inventory.archived') }}" class="btn btn-outline-secondary btn-sm position-relative">
                        <i class="bi bi-archive"></i>
                        @if($archivedServicesCount > 0)
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                            {{ $archivedServicesCount }}
                        </span>
                        @endif
                    </a>
                <button class="btn btn-primary btn-sm" onclick="openServiceModal()">
                    <i class="bi bi-plus me-1"></i> Add Service
                </button>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Service Type</th>
                            <th>Load Size</th>
                            <th>Service Type</th>
                            <th>Description</th>
                            <th>Price/Load</th>
                            <th>Available</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="servicesTable">
                        @foreach($services as $service)
                        <tr>
                            <td class="fw-bold text-primary">{{ $service->id }}</td>
                            <td class="fw-semibold text-gray-800">{{ $service->service_type }}</td>
                            <td>
                                <span>
                                    {{ $service->load_capacity_kg }} kg
                                </span>
                            </td>
                            <td>
                                <span>{{ $service->per_load }}</span>
                            </td>
                            <td class="small text-muted">{{ $service->services ?: 'Standard Service' }}</td>
                            <td class="fw-semibold text-success">₱{{ number_format($service->price_per_load, 2) }}</td>
                            <td>
                                <span class="{{ $service->available ? 'text-success' : 'text-danger' }}">
                                    {{ $service->available ? 'Yes' : 'No' }}
                                </span>
                            </td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sm">
                                    <button class="btn text-warning" onclick="editService({{ $service->id }})">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <button class="btn text-danger" onclick="archiveService({{ $service->id }})">
                                        <i class="bi bi-archive"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Products Card -->
    <div class="card">
        <div class="card-header">
            <div class="d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center">
                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 32px; height: 32px;">
                        <i class="bi bi-box-seam"></i>
                    </div>
                    <h5 class="mb-0">Products & Addons</h5>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <div class="input-group" style="width: 250px;">
                        <span class="input-group-text bg-gray-100 border-end-0">
                            <i class="bi bi-search text-muted"></i>
                        </span>
                        <input type="text" id="productSearch" class="form-control border-start-0" placeholder="Search products...">
                    </div>
                    <a href="{{ route('inventory.archived') }}" class="btn btn-outline-secondary btn-sm position-relative">
                        <i class="bi bi-archive"></i>
                        @if($archivedProductsCount > 0)
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                            {{ $archivedProductsCount }}
                        </span>
                        @endif
                    </a>
                    <button class="btn btn-primary btn-sm" onclick="openProductModal()">
                        <i class="bi bi-plus me-1"></i> Add Product
                    </button>
                </div>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Product ID</th>
                            <th>Name</th>
                            <th>Brand</th>
                            <th>Unit</th>
                            <th>Stock</th>
                            <th>Buy Price</th>
                            <th>Sell Price</th>
                            <th>Critical Level</th>
                            <th>Available</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="productsTable">
                        @foreach($products as $product)
                        <tr class="{{ $product->quantity <= $product->critical_quantity ? 'table-warning' : '' }}">
                            <td class="fw-bold text-primary">{{ 1000 + $product->id }}</td>
                            <td class="fw-semibold text-gray-800">{{ $product->name }}</td>
                            <td>
                                <span>{{ $product->brand ?: 'Generic' }}</span>
                            </td>
                            <td>
                                <span>{{ $product->unit ?: 'Unit' }}</span>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <span class="fw-semibold {{ $product->quantity <= $product->critical_quantity ? 'text-danger' : 'text-success' }}">
                                        {{ $product->quantity }}
                                    </span>
                                    @if($product->quantity <= $product->critical_quantity)
                                    <i class="bi bi-exclamation-triangle text-danger ms-2" title="Low Stock"></i>
                                    @endif
                                </div>
                            </td>
                            <td class="text-muted">₱{{ number_format($product->buy_price ?? $product->price * 0.7, 2) }}</td>
                            <td class="fw-semibold text-success">₱{{ number_format($product->price, 2) }}</td>
                            <td>
                                <span class="{{ $product->quantity <= $product->critical_quantity ? 'text-danger' : 'text-success' }}">
                                    {{ $product->critical_quantity }}   
                                </span>
                            </td>
                            <td>
                                <span class="{{ $product->available ? 'text-success' : 'text-danger' }}"> 
                                    {{ $product->available ? 'Yes' : 'No' }}
                                </span>
                            </td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sm">
                                    <button class="btn text-warning" onclick="editProduct({{ $product->id }})">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <button class="btn text-danger" onclick="archiveProduct({{ $product->id }})">
                                        <i class="bi bi-archive"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <!-- Statistics -->
            <div class="row mt-5">
                <div class="col-md-3">
                    <div class="card bg-primary text-white">
                        <div class="card-body text-center p-4">
                            <div class="h3 mb-2 fw-bold">{{ $products->count() }}</div>
                            <div>Total Products</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-primary text-white">
                        <div class="card-body text-center p-4">
                            <div class="h3 mb-2 fw-bold">
                                {{ $products->where('quantity', '>', 0)->count() }}
                            </div>
                            <div>In Stock</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-primary text-white">
                        <div class="card-body text-center p-4">
                            <div class="h3 mb-2 fw-bold">
                                {{ $products->where('quantity', 0)->count() }}
                            </div>
                            <div>Out of Stock</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-primary text-white">
                        <div class="card-body text-center p-4">
                            <div class="h3 mb-2 fw-bold">
                                {{ $products->filter(function($product) {
                                    return $product->quantity > 0 && $product->quantity <= $product->critical_quantity;
                                })->count() }}
                            </div>
                            <div>Low Stock</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Archive Confirmation Modal -->
<div class="modal fade" id="archiveModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-warning text-white border-0">
                <h5 class="modal-title">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>Archive Confirmation
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="text-center mb-3">
                    <i class="bi bi-archive text-warning" style="font-size: 3rem;"></i>
                </div>
                <h6 class="text-center mb-3">Are you sure you want to archive this <span id="archiveItemType">item</span>?</h6>
                <div class="alert alert-warning mb-0">
                    <small>
                        <i class="bi bi-info-circle me-1"></i>
                        <strong id="archiveItemName"></strong> will no longer be available for new orders.
                    </small>
                </div>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="bi bi-x me-1"></i>Cancel
                </button>
                <button type="button" class="btn btn-warning" id="confirmArchiveBtn">
                    <i class="bi bi-archive me-1"></i>Archive
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Service Modal -->
<div class="modal fade" id="serviceModal">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="serviceModalLabel">
                    <i class="bi bi-cone-striped me-2"></i>Add Service
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="serviceForm">
                <div class="modal-body">
                    <input type="hidden" id="serviceId" name="id">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Service ID</label>
                            <input type="text" class="form-control" id="serviceCode" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Service Type *</label>
                            <input type="text" class="form-control" id="serviceType" name="service_type" required placeholder="e.g., Standard Wash">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Load Size (kg) *</label>
                            <input type="number" class="form-control" id="loadCapacity" name="load_capacity_kg" step="0.1" required placeholder="e.g., 7.5">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Service Mode</label>
                            <select class="form-select" id="perLoad" name="per_load">
                                <option value="Dropoff">Drop-off</option>
                                <option value="Self-Service">Self-Service</option>
                                <option value="Pickup">Pickup</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Service Description</label>
                            <input type="text" class="form-control" id="services" name="services" placeholder="e.g., Washing, Drying, Folding, Pressing">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Price per Load *</label>
                            <div class="input-group">
                                <span class="input-group-text">₱</span>
                                <input type="number" class="form-control" id="pricePerLoad" name="price_per_load" step="0.01" required placeholder="0.00">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Available</label>
                            <select class="form-select" id="serviceAvailable" name="available">
                                <option value="1">Yes</option>
                                <option value="0">No</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x me-1"></i> Cancel
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg me-2"></i>Save Service
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Product Modal -->
<div class="modal fade" id="productModal">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="productModalLabel">
                    <i class="bi bi-box-seam me-2"></i>Add Product
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="productForm">
                <div class="modal-body">
                    <input type="hidden" id="productId" name="id">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Product ID</label>
                            <input type="text" class="form-control" id="productCode" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Product Name *</label>
                            <input type="text" class="form-control" id="productName" name="name" required placeholder="e.g., Fabric Softener">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Brand</label>
                            <input type="text" class="form-control" id="productBrand" name="brand" placeholder="e.g., Downy, Tide">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Unit</label>
                            <input type="text" class="form-control" id="productUnit" name="unit" placeholder="e.g., bottle, pack, gallon">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Quantity *</label>
                            <input type="number" class="form-control" id="productQuantity" name="quantity" required min="0">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Critical Level</label>
                            <input type="number" class="form-control" id="productCritical" name="critical_quantity" value="5" min="1">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Buy Price</label>
                            <div class="input-group">
                                <span class="input-group-text">₱</span>
                                <input type="number" class="form-control" id="productBuyPrice" name="buy_price" step="0.01" placeholder="0.00">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Sell Price *</label>
                            <div class="input-group">
                                <span class="input-group-text">₱</span>
                                <input type="number" class="form-control" id="productPrice" name="price" step="0.01" required placeholder="0.00">
                            </div>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Available</label>
                            <select class="form-select" id="productAvailable" name="available">
                                <option value="1">Yes</option>
                                <option value="0">No</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x me-1"></i> Cancel
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg me-2"></i>Save Product
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Inventory JavaScript logic remains the same
// Only styling has been updated to match the new design system
document.addEventListener('DOMContentLoaded', function() {
    const api = path => '/' + path.replace(/^\/+/, '');

    let serviceModal = null;
    let productModal = null;

    if (document.getElementById('serviceModal')) {
        serviceModal = new bootstrap.Modal(document.getElementById('serviceModal'));
    }
    if (document.getElementById('productModal')) {
        productModal = new bootstrap.Modal(document.getElementById('productModal'));
    }

    window.openServiceModal = function() {
        document.getElementById('serviceForm').reset();
        document.getElementById('serviceId').value = '';
        document.getElementById('serviceModalLabel').innerHTML = '<i class="bi bi-cone-striped me-2"></i>Add Service';
        document.getElementById('serviceCode').value = 'NEW';
        if (serviceModal) serviceModal.show();
    };

    window.openProductModal = function() {
        document.getElementById('productForm').reset();
        document.getElementById('productId').value = '';
        document.getElementById('productModalLabel').innerHTML = '<i class="bi bi-box-seam me-2"></i>Add Product';
        document.getElementById('productCode').value = '100X';
        if (productModal) productModal.show();
    };

    
    document.getElementById('serviceForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        const data = Object.fromEntries(formData);
        const id = data.id;

        const method = id ? 'put' : 'post';
        const url = id ? api(`api/services/${id}`) : api('api/services');

        axios[method](url, data)
            .then(response => {
                if (serviceModal) serviceModal.hide();
                location.reload();
            })
            .catch(error => {
                alert('Error saving service: ' + (error.response?.data?.message || error.message));
            });
    });

    // Product form submission
    document.getElementById('productForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        const data = Object.fromEntries(formData);
        const id = data.id;

        const method = id ? 'put' : 'post';
        const url = id ? api(`api/products/${id}`) : api('api/products');

        axios[method](url, data)
            .then(response => {
                if (productModal) productModal.hide();
                location.reload();
            })
            .catch(error => {
                alert('Error saving product: ' + (error.response?.data?.message || error.message));
            });
    });

   
    document.getElementById('productSearch').addEventListener('input', function(e) {
        const searchTerm = e.target.value.toLowerCase();
        const rows = document.querySelectorAll('#productsTable tr');
        
        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(searchTerm) ? '' : 'none';
        });
    });

   
    window.editService = function(id) {
        axios.get(api(`api/services/${id}`))
            .then(response => {
                const service = response.data;
                document.getElementById('serviceId').value = service.id;
                document.getElementById('serviceCode').value = service.id;
                document.getElementById('serviceType').value = service.service_type || '';
                document.getElementById('loadCapacity').value = service.load_capacity_kg || '';
                document.getElementById('perLoad').value = service.per_load || '';
                document.getElementById('services').value = service.services || '';
                document.getElementById('pricePerLoad').value = service.price_per_load || '';
                document.getElementById('serviceAvailable').value = service.available ? '1' : '0';
                
                document.getElementById('serviceModalLabel').innerHTML = '<i class="bi bi-pencil me-2"></i>Edit Service';
                if (serviceModal) serviceModal.show();
            })
            .catch(error => {
                alert('Error loading service: ' + error.message);
            });
    };

    // Edit product
    window.editProduct = function(id) {
        axios.get(api(`api/products/${id}`))
            .then(response => {
                const product = response.data;
                document.getElementById('productId').value = product.id;
                document.getElementById('productCode').value = 1000 + product.id;
                document.getElementById('productName').value = product.name || '';
                document.getElementById('productBrand').value = product.brand || '';
                document.getElementById('productUnit').value = product.unit || '';
                document.getElementById('productQuantity').value = product.quantity || '';
                document.getElementById('productBuyPrice').value = product.buy_price || '';
                document.getElementById('productPrice').value = product.price || '';
                document.getElementById('productCritical').value = product.critical_quantity || '';
                document.getElementById('productAvailable').value = product.available ? '1' : '0';
                
                document.getElementById('productModalLabel').innerHTML = '<i class="bi bi-pencil me-2"></i>Edit Product';
                if (productModal) productModal.show();
            })
            .catch(error => {
                alert('Error loading product: ' + error.message);
            });
    };

    // Archive service
    window.archiveService = function(id) {
        // Find service name from the table
        const serviceRow = document.querySelector(`button[onclick="archiveService(${id})"]`).closest('tr');
        const serviceName = serviceRow.querySelector('td:nth-child(2)').textContent.trim();
        
        // Set modal content
        document.getElementById('archiveItemType').textContent = 'service';
        document.getElementById('archiveItemName').textContent = serviceName;
        
        // Show modal
        const archiveModal = new bootstrap.Modal(document.getElementById('archiveModal'));
        archiveModal.show();
        
        // Set up confirmation button
        document.getElementById('confirmArchiveBtn').onclick = function() {
            axios.patch(api(`api/services/${id}/archive`))
                .then(() => {
                    archiveModal.hide();
                    location.reload();
                })
                .catch(error => {
                    archiveModal.hide();
                    alert('Error archiving service: ' + error.message);
                });
        };
    };

    // Archive product
    window.archiveProduct = function(id) {
        // Find product name from the table
        const productRow = document.querySelector(`button[onclick="archiveProduct(${id})"]`).closest('tr');
        const productName = productRow.querySelector('td:nth-child(2)').textContent.trim();
        
        // Set modal content
        document.getElementById('archiveItemType').textContent = 'product';
        document.getElementById('archiveItemName').textContent = productName;
        
        // Show modal
        const archiveModal = new bootstrap.Modal(document.getElementById('archiveModal'));
        archiveModal.show();
        
        // Set up confirmation button
        document.getElementById('confirmArchiveBtn').onclick = function() {
            axios.patch(api(`api/products/${id}/archive`))
                .then(() => {
                    archiveModal.hide();
                    location.reload();
                })
                .catch(error => {
                    archiveModal.hide();
                    alert('Error archiving product: ' + error.message);
                });
        };
    };
});
</script>
@endsection