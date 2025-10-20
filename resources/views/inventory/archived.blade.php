@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 text-gray-800 font-weight-bold">Archived Inventory</h1>
            <p class="text-muted small mb-0">View and manage archived services and products</p>
        </div>
        <div class="text-end">
            <a href="{{ route('inventory.page') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-arrow-left me-1"></i> Back to Inventory
            </a>
        </div>
    </div>

    <!-- Archived Services -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-gradient-warning text-white py-3">
            <div class="d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center">
                    <i class="fas fa-archive me-2"></i>
                    <h5 class="mb-0 font-weight-bold">Archived Services</h5>
                </div>
                <span class="badge bg-light text-dark">{{ $archivedServices->count() }} archived</span>
            </div>
        </div>
        <div class="card-body">
            @if($archivedServices->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="bg-light">
                        <tr>
                            <th class="small font-weight-bold text-gray-700">Service Type</th>
                            <th class="small font-weight-bold text-gray-700">Load Size</th>
                            <th class="small font-weight-bold text-gray-700">Service Type</th>
                            <th class="small font-weight-bold text-gray-700">Price/Load</th>
                            <th class="small font-weight-bold text-gray-700">Archived Date</th>
                            <th class="small font-weight-bold text-gray-700 text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($archivedServices as $service)
                        <tr class="bg-warning-soft">
                            <td class="font-weight-bold text-gray-800">{{ $service->service_type }}</td>
                            <td>
                                <span class="badge bg-primary-soft text-primary">
                                    {{ $service->load_capacity_kg }} kg
                                </span>
                            </td>
                            <td>
                                <span class="badge bg-info-soft text-info">{{ $service->per_load }}</span>
                            </td>
                            <td class="font-weight-bold text-success">₱{{ number_format($service->price_per_load, 2) }}</td>
                            <td class="small text-muted">{{ $service->updated_at->format('M d, Y H:i') }}</td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sm" role="group">
                                    <button class="btn text-success" onclick="restoreService({{ $service->id }})">
                                        <i class="bi bi-arrow-clockwise"></i>
                                    </button>
                                    <button class="btn text-danger" onclick="deleteService({{ $service->id }})">
                                        <i class="bi bi-trash"></i> 
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <div class="text-center py-5">
                <i class="fas fa-archive fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">No Archived Services</h5>
                <p class="text-muted small">Services that are archived will appear here</p>
            </div>
            @endif
        </div>
    </div>

    <!-- Archived Products -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-gradient-secondary text-white py-3">
            <div class="d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center">
                    <i class="fas fa-archive me-2"></i>
                    <h5 class="mb-0 font-weight-bold">Archived Products</h5>
                </div>
                <span class="badge bg-light text-dark">{{ $archivedProducts->count() }} archived</span>
            </div>
        </div>
        <div class="card-body">
            @if($archivedProducts->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="bg-light">
                        <tr>
                            <th class="small font-weight-bold text-gray-700">Name</th>
                            <th class="small font-weight-bold text-gray-700">Brand</th>
                            <th class="small font-weight-bold text-gray-700">Unit</th>
                            <th class="small font-weight-bold text-gray-700">Stock</th>
                            <th class="small font-weight-bold text-gray-700">Price</th>
                            <th class="small font-weight-bold text-gray-700">Archived Date</th>
                            <th class="small font-weight-bold text-gray-700 text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($archivedProducts as $product)
                        <tr class="bg-secondary-soft">
                            <td class="font-weight-bold text-gray-800">{{ $product->name }}</td>
                            <td>
                                <span class="badge bg-secondary-soft text-secondary">{{ $product->brand ?: 'Generic' }}</span>
                            </td>
                            <td>
                                <span class="badge bg-info-soft text-info">{{ $product->unit ?: 'Unit' }}</span>
                            </td>
                            <td>
                                <span class="font-weight-bold text-danger">{{ $product->quantity }}</span>
                            </td>
                            <td class="font-weight-bold text-success">₱{{ number_format($product->price, 2) }}</td>
                            <td class="small text-muted">{{ $product->updated_at->format('M d, Y H:i') }}</td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sm" role="group">
                                    <button class="btn text-success" onclick="restoreProduct({{ $product->id }})">
                                        <i class="bi bi-arrow-clockwise"></i>
                                    </button>
                                    <button class="btn text-danger" onclick="deleteProduct({{ $product->id }})">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <div class="text-center py-5">
                <i class="fas fa-archive fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">No Archived Products</h5>
                <p class="text-muted small">Products that are archived will appear here</p>
            </div>
            @endif
        </div>
    </div>
</div>

<style>
.bg-warning-soft { background-color: rgba(246, 194, 62, 0.1); }
.bg-secondary-soft { background-color: rgba(108, 117, 125, 0.1); }
</style>

<script>
const api = path => '/' + path.replace(/^\/+/, '');

// Archive functions
function archiveService(id) {
    if (confirm('Are you sure you want to archive this service? It will no longer be available for new orders.')) {
        axios.patch(api(`api/services/${id}/archive`))
            .then(() => {
                showNotification('Service archived successfully!', 'success');
                setTimeout(() => location.reload(), 1000);
            })
            .catch(error => {
                alert('Error archiving service: ' + error.message);
            });
    }
}

function archiveProduct(id) {
    if (confirm('Are you sure you want to archive this product? It will no longer be available for new orders.')) {
        axios.patch(api(`api/products/${id}/archive`))
            .then(() => {
                showNotification('Product archived successfully!', 'success');
                setTimeout(() => location.reload(), 1000);
            })
            .catch(error => {
                alert('Error archiving product: ' + error.message);
            });
    }
}

// Restore functions
function restoreService(id) {
    if (confirm('Restore this service? It will be available for new orders again.')) {
        axios.patch(api(`api/services/${id}/restore`))
            .then(() => {
                showNotification('Service restored successfully!', 'success');
                setTimeout(() => location.reload(), 1000);
            })
            .catch(error => {
                alert('Error restoring service: ' + error.message);
            });
    }
}

function restoreProduct(id) {
    if (confirm('Restore this product? It will be available for new orders again.')) {
        axios.patch(api(`api/products/${id}/restore`))
            .then(() => {
                showNotification('Product restored successfully!', 'success');
                setTimeout(() => location.reload(), 1000);
            })
            .catch(error => {
                alert('Error restoring product: ' + error.message);
            });
    }
}

// Delete functions (permanent)
function deleteService(id) {
    if (confirm('Permanently delete this service? This action cannot be undone.')) {
        axios.delete(api(`api/services/${id}`))
            .then(() => {
                showNotification('Service permanently deleted!', 'success');
                setTimeout(() => location.reload(), 1000);
            })
            .catch(error => {
                alert('Error deleting service: ' + error.message);
            });
    }
}

function deleteProduct(id) {
    if (confirm('Permanently delete this product? This action cannot be undone.')) {
        axios.delete(api(`api/products/${id}`))
            .then(() => {
                showNotification('Product permanently deleted!', 'success');
                setTimeout(() => location.reload(), 1000);
            })
            .catch(error => {
                alert('Error deleting product: ' + error.message);
            });
    }
}

function showNotification(message, type = 'success') {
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
}
</script>
@endsection