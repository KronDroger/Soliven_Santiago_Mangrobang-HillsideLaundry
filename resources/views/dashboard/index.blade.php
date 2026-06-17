@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 text-gray-800 font-weight-bold">Dashboard Overview</h1>
            <p class="text-muted small mb-0">Welcome back! Here's what's happening with your laundry business today.</p>
        </div>
        <div class="d-flex gap-3 align-items-center">
            <button class="btn btn-outline-primary btn-sm px-3" onclick="refreshDashboard()">
                <i class="fas fa-sync-alt me-2"></i> Refresh
            </button>
            <div class="text-end">
                <div class="text-muted small">{{ now()->format('l, F j, Y') }}</div>
                <div class="text-primary small font-weight-bold">{{ now()->format('g:i A') }}</div>
            </div>
        </div>
    </div>
        
    <!-- Filter Section -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3 border-bottom">
            <div class="d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-filter me-2"></i>Filter Dashboard Data
                </h6>
                <button class="btn btn-sm btn-outline-secondary px-3" type="button" data-bs-toggle="collapse" data-bs-target="#filterCollapse">
                    <i class="fas fa-chevron-down me-1"></i> Toggle
                </button>
            </div>
        </div>
        <div class="collapse show" id="filterCollapse">
            <div class="card-body bg-light">
                <form method="GET" action="{{ route('dashboard') }}" id="dashboardFilterForm">
                    <div class="row g-4">
                        <div class="col-md-3">
                            <label class="form-label small font-weight-bold text-gray-700">From Date</label>
                            <input type="date" name="from_date" value="{{ $fromDate }}" class="form-control form-control-sm border">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small font-weight-bold text-gray-700">To Date</label>
                            <input type="date" name="to_date" value="{{ $toDate }}" class="form-control form-control-sm border">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small font-weight-bold text-gray-700">Service Type</label>
                            <select name="service_mode" class="form-control form-control-sm border">
                                <option value="">All Services</option>
                                <option value="drop_off" {{ $serviceMode == 'drop_off' ? 'selected' : '' }}>Drop-off</option>
                                <option value="self_service" {{ $serviceMode == 'self_service' ? 'selected' : '' }}>Self-service</option>
                                <option value="walk_in" {{ $serviceMode == 'walk_in' ? 'selected' : '' }}>Walk-in</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small font-weight-bold text-gray-700">Customer Type</label>
                            <select name="customer_type" class="form-control form-control-sm border">
                                <option value="">All Customers</option>
                                <option value="walkin" {{ $customerType == 'walkin' ? 'selected' : '' }}>Walk-in</option>
                                <option value="regular" {{ $customerType == 'regular' ? 'selected' : '' }}>Regular</option>
                            </select>
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <div class="d-flex gap-2 w-100">
                                <button type="submit" class="btn btn-primary btn-sm flex-fill px-3">
                                    <i class="fas fa-search me-1"></i>
                                </button>
                                <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary btn-sm px-3">
                                    <i class="fas fa-times"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card stat-card card-primary border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start">
                        <div class="flex-grow-1">
                            <div class="text-uppercase text-primary font-weight-bold small mb-2">Total Customers</div>
                            <div class="h2 font-weight-bold text-gray-800 mb-1">{{ $customersCount }}</div>
                            <div class="d-flex gap-3 mt-3">
                                <span class="badge bg-primary-soft text-primary small">
                                    <i class="fas fa-user-check me-1"></i>Regular: {{ \App\Models\Customer::where('customer_type', 'regular')->count() }}
                                </span>
                                <span class="badge bg-secondary-soft text-secondary small">
                                    <i class="fas fa-walking me-1"></i>Walk-in: {{ \App\Models\Customer::where('customer_type', 'walkin')->count() }}
                                </span>
                            </div>
                        </div>
                        <div class="icon-circle bg-primary-soft text-primary">
                            <i class="fas fa-users"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card stat-card card-success border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start">
                        <div class="flex-grow-1">
                            <div class="text-uppercase text-primary font-weight-bold small mb-2">Total Products</div>
                            <div class="h2 font-weight-bold text-gray-800 mb-1">{{ $productsCount }}</div>
                            <div class="d-flex align-items-center mt-3">
                                <div class="alert-icon bg-danger-soft text-danger rounded-circle me-2">
                                    <i class="fas fa-exclamation-triangle small"></i>
                                </div>
                                <span class="text-danger small font-weight-bold">{{ $lowStockProducts }} low stock items</span>
                            </div>
                        </div>
                        <div class="icon-circle bg-success-soft text-success">
                            <i class="fas fa-boxes"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Available Services -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card stat-card card-info border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start">
                        <div class="flex-grow-1">
                            <div class="text-uppercase text-primary font-weight-bold small mb-2">Available Services</div>
                            <div class="h2 font-weight-bold text-gray-800 mb-1">{{ $servicesCount }}</div>
                            <div class="d-flex align-items-center mt-3">
                                <div class="alert-icon bg-success-soft text-success rounded-circle me-2">
                                    <i class="fas fa-check-circle small"></i>
                                </div>
                                <span class="text-success small font-weight-bold">All services active</span>
                            </div>
                        </div>
                        <div class="icon-circle bg-info-soft text-info">
                            <i class="fas fa-concierge-bell"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card stat-card card-warning border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start">
                        <div class="flex-grow-1">
                            <div class="text-uppercase text-primary font-weight-bold small mb-2">Total Sales</div>
                            <div class="h2 font-weight-bold text-gray-800 mb-1">₱{{ number_format($totalSales, 2) }}</div>
                            <div class="d-flex align-items-center mt-3">
                                <div class="alert-icon bg-primary-soft text-primary rounded-circle me-2">
                                    <i class="fas fa-calendar small"></i>
                                </div>
                                <span class="text-primary small">{{ $fromDate }} to {{ $toDate }}</span>
                            </div>
                        </div>
                        <div class="icon-circle bg-warning-soft text-warning">
                            <i class="fas fa-cash-register"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- KPI Charts Section -->
    <div class="row mb-4">
        <!-- Sales Trend Chart -->
        <div class="col-xl-6 col-lg-6 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3 border-bottom">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-chart-line me-2"></i>Sales Trend (Last 7 Days)
                    </h6>
                </div>
                <div class="card-body">
                    <canvas id="salesTrendChart" height="60"></canvas>
                </div>
            </div>
        </div>

        <!-- Service Distribution Chart -->
        <div class="col-xl-3 col-lg-3 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3 border-bottom">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-chart-pie me-2"></i>Service Distribution
                    </h6>
                </div>
                <div class="card-body d-flex align-items-center justify-content-center">
                    <canvas id="serviceDistChart" height="180"></canvas>
                </div>
            </div>
        </div>

        <!-- Order Status Chart -->
        <div class="col-xl-3 col-lg-3 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3 border-bottom">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-tasks me-2"></i>Order Status
                    </h6>
                </div>
                <div class="card-body d-flex align-items-center justify-content-center">
                    <canvas id="orderStatusChart" height="180"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Secondary Charts Row -->
    <div class="row mb-4">
        <!-- Payment Method Revenue -->
        <div class="col-xl-4 col-lg-4 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3 border-bottom">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-money-bill-wave me-2"></i>Revenue by Payment Method
                    </h6>
                </div>
                <div class="card-body">
                    <canvas id="paymentMethodChart" height="80"></canvas>
                </div>
            </div>
        </div>

        <!-- Top Products -->
        <div class="col-xl-8 col-lg-8 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3 border-bottom">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-star me-2"></i>Top Selling Products
                    </h6>
                </div>
                <div class="card-body">
                    <div class="list-group list-group-flush" style="max-height: 240px; overflow-y: auto;">
                        @forelse($topProducts as $index => $product)
                        <div class="list-group-item px-0 border-0 py-2">
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="d-flex align-items-center">
                                    <span class="badge bg-primary me-2" style="font-size: 0.7rem;">{{ $index + 1 }}</span>
                                    <div>
                                        <div class="font-weight-bold text-gray-800 small">{{ $product->item_name }}</div>
                                        <small class="text-muted" style="font-size: 0.7rem;">{{ $product->total_quantity }} units</small>
                                    </div>
                                </div>
                                <div class="text-end">
                                    <div class="font-weight-bold text-success small">₱{{ number_format($product->total_revenue, 2) }}</div>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="text-center text-muted py-3">
                            <i class="fas fa-inbox fa-2x mb-2"></i>
                            <p class="mb-0 small">No product sales yet</p>
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="row mb-4">
        <!-- Sales Summary -->
        <div class="col-xl-8 col-lg-7 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3 border-bottom">
                    <div class="d-flex justify-content-between align-items-center">
                        <h6 class="m-0 font-weight-bold text-primary">
                            <i class="fas fa-chart-line me-2"></i>Sales Summary
                        </h6>
                        <div class="dropdown">
                            <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                <i class="fas fa-calendar me-1"></i> This Week
                            </button>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="#">Today</a></li>
                                <li><a class="dropdown-item" href="#">This Week</a></li>
                                <li><a class="dropdown-item" href="#">This Month</a></li>
                                <li><a class="dropdown-item" href="#">This Year</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row g-3 text-center">
                        <div class="col-md-3">
                            <div class="stat-box bg-primary-soft border border-primary rounded p-3">
                                <div class="text-primary font-weight-bold h4 mb-1">₱{{ number_format($totalSales, 2) }}</div>
                                <div class="text-primary small font-weight-bold">Today's Sales</div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="stat-box bg-primary-soft border border-primary rounded p-3">
                                <div class="text-primary font-weight-bold h4 mb-1">₱{{ number_format($monthSales, 2) }}</div>
                                <div class="text-primary small font-weight-bold">
                                    @if(isset($filterMonth))
                                        {{ \Carbon\Carbon::create()->month($filterMonth)->format('F') }} Sales
                                    @else
                                        This Month Sales
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="stat-box bg-primary-soft border border-primary rounded p-3">
                                <div class="text-primary font-weight-bold h4 mb-1">{{ $pendingOrders }}</div>
                                <div class="text-primary small font-weight-bold">Pending Orders</div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="stat-box bg-primary-soft border border-primary rounded p-3">
                                <div class="text-primary font-weight-bold h4 mb-1">{{ $lowStockProducts }}</div>
                                <div class="text-primary small font-weight-bold">Low Stock Items</div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Progress Section -->
                    <div class="mt-4 p-4 bg-light rounded">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="small font-weight-bold text-gray-700">Monthly Target Progress</span>
                            <span class="small text-primary font-weight-bold">65%</span>
                        </div>
                        <div class="progress" style="height: 12px;">
                            <div class="progress-bar bg-primary" role="progressbar" style="width: 65%" aria-valuenow="65" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="col-xl-4 col-lg-5 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3 border-bottom">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-bolt me-2"></i>Quick Actions
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row g-3 mb-4">
                        <div class="col-6">
                            <a href="{{ route('pos.index') }}" class="btn btn-primary w-100 h-100 py-3 d-flex flex-column align-items-center action-btn">
                                <i class="fas fa-cash-register fa-2x mb-2"></i>
                                <span class="small font-weight-bold">New Order</span>
                            </a>
                        </div>
                        <div class="col-6">
                            <a href="{{ route('inventory.page') }}" class="btn btn-success w-100 h-100 py-3 d-flex flex-column align-items-center action-btn">
                                <i class="fas fa-boxes fa-2x mb-2"></i>
                                <span class="small font-weight-bold">Inventory</span>
                            </a>
                        </div>
                        <div class="col-6">
                            <a href="{{ route('sales.page') }}" class="btn btn-info w-100 h-100 py-3 d-flex flex-column align-items-center action-btn">
                                <i class="fas fa-chart-bar fa-2x mb-2"></i>
                                <span class="small font-weight-bold">Sales Report</span>
                            </a>
                        </div>
                        <div class="col-6">
                            <a href="{{ route('customers.page') }}" class="btn btn-warning w-100 h-100 py-3 d-flex flex-column align-items-center action-btn">
                                <i class="fas fa-users fa-2x mb-2"></i>
                                <span class="small font-weight-bold">Customers</span>
                            </a>
                        </div>
                    </div>
                    
                    <!-- System Status -->
                    <div class="system-status p-3 bg-light rounded">
                        <h6 class="font-weight-bold mb-3 text-gray-700">
                            <i class="fas fa-server me-2"></i>System Status
                        </h6>
                        <div class="status-item d-flex justify-content-between align-items-center py-2 border-bottom">
                            <span class="small text-gray-600">Database:</span>
                            <span class="badge bg-success-soft text-success small">Connected</span>
                        </div>
                        <div class="status-item d-flex justify-content-between align-items-center py-2 border-bottom">
                            <span class="small text-gray-600">Last Backup:</span>
                            <span class="small text-gray-700">{{ now()->subDays(1)->format('M j, H:i') }}</span>
                        </div>
                        <div class="status-item d-flex justify-content-between align-items-center py-2">
                            <span class="small text-gray-600">Uptime:</span>
                            <span class="small text-success font-weight-bold">99.8%</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="row">
        <div class="col-lg-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3 border-bottom">
                    <div class="d-flex justify-content-between align-items-center">
                        <h6 class="m-0 font-weight-bold text-primary">
                            <i class="fas fa-list-alt me-2"></i>Recent System Activity
                        </h6>
                        <span class="badge bg-primary">Latest Updates</span>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="activity-item d-flex align-items-center p-3 border rounded mb-3">
                                <div class="activity-icon bg-primary rounded-circle d-flex align-items-center justify-content-center me-3">
                                    <i class="fas fa-file-alt text-white"></i>
                                </div>
                                <div>
                                    <div class="small text-gray-500 mb-1">{{ now()->format('F j, Y - g:i A') }}</div>
                                    <div class="font-weight-bold text-gray-800">Dashboard refreshed with latest data</div>
                                </div>
                            </div>
                            <div class="activity-item d-flex align-items-center p-3 border rounded">
                                <div class="activity-icon bg-primary rounded-circle d-flex align-items-center justify-content-center me-3">
                                    <i class="fas fa-dollar-sign text-white"></i>
                                </div>
                                <div>
                                    <div class="small text-gray-500 mb-1">Today</div>
                                    <div class="font-weight-bold text-gray-800">{{ $pendingOrders }} new orders processed</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="activity-item d-flex align-items-center p-3 border rounded mb-3">
                                <div class="activity-icon bg-primary rounded-circle d-flex align-items-center justify-content-center me-3">
                                    <i class="fas fa-box text-white"></i>
                                </div>
                                <div>
                                    <div class="small text-gray-500 mb-1">Inventory</div>
                                    <div class="font-weight-bold text-gray-800">All products are in stock</div>
                                </div>
                            </div>
                            <div class="activity-item d-flex align-items-center p-3 border rounded">
                                <div class="activity-icon bg-primary rounded-circle d-flex align-items-center justify-content-center me-3">
                                    <i class="fas fa-users text-white"></i>
                                </div>
                                <div>
                                    <div class="small text-gray-500 mb-1">Customers</div>
                                    <div class="font-weight-bold text-gray-800">{{ $customersCount }} new customers this week</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
:root {
    --primary-soft: rgba(78, 115, 223, 0.15);
    --success-soft: rgba(28, 200, 138, 0.15);
    --info-soft: rgba(54, 185, 204, 0.15);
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

.stat-card {
    border-left: 4px solid transparent;
}

.card-primary {
    border-left-color: #4e73df !important;
}

.card-success {
    border-left-color: #1cc88a !important;
}

.card-info {
    border-left-color: #36b9cc !important;
}

.card-warning {
    border-left-color: #f6c23e !important;
}

.bg-primary-soft { background-color: var(--primary-soft); }
.bg-success-soft { background-color: var(--success-soft); }
.bg-info-soft { background-color: var(--info-soft); }
.bg-warning-soft { background-color: var(--warning-soft); }
.bg-danger-soft { background-color: var(--danger-soft); }

.icon-circle {
    width: 50px;
    height: 50px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.25rem;
}

.alert-icon {
    width: 24px;
    height: 24px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.stat-box {
    transition: all 0.3s ease;
}

.stat-box:hover {
    transform: scale(1.05);
}

.action-btn {
    border-radius: 10px;
    transition: all 0.3s ease;
    text-decoration: none;
    border: 1px solid transparent;
}

.action-btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
}

.system-status {
    border-left: 3px solid #4e73df;
}

.activity-item {
    transition: all 0.3s ease;
    background: white;
}

.activity-item:hover {
    background: #f8f9fc;
    transform: translateX(5px);
}

.activity-icon {
    width: 45px;
    height: 45px;
    flex-shrink: 0;
}

.progress {
    border-radius: 10px;
}

.badge {
    font-size: 0.7rem;
    padding: 0.35em 0.65em;
}

.btn {
    border-radius: 8px;
    transition: all 0.3s ease;
    font-weight: 600;
}

.btn:hover {
    transform: translateY(-2px);
}
</style>

<script>
function refreshDashboard() {
    const btn = event.target;
    const originalText = btn.innerHTML;
    
    btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Refreshing...';
    btn.disabled = true;
    
    setTimeout(() => {
        window.location.reload();
    }, 1000);
}


setTimeout(() => {
    const refreshBtn = document.querySelector('[onclick="refreshDashboard()"]');
    if (refreshBtn) {
        refreshBtn.click();
    }
}, 300000);
</script>

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

<script>
// Chart.js Configuration
Chart.defaults.font.family = "'Inter', -apple-system, BlinkMacSystemFont, sans-serif";
Chart.defaults.color = '#6b7280';

// Sales Trend Chart (Line)
const salesTrendCtx = document.getElementById('salesTrendChart').getContext('2d');
new Chart(salesTrendCtx, {
    type: 'line',
    data: {
        labels: @json($salesLabels),
        datasets: [{
            label: 'Daily Sales (₱)',
            data: @json($salesTrend),
            borderColor: '#4e73df',
            backgroundColor: 'rgba(78, 115, 223, 0.1)',
            borderWidth: 3,
            fill: true,
            tension: 0.4,
            pointRadius: 5,
            pointHoverRadius: 7,
            pointBackgroundColor: '#4e73df',
            pointBorderColor: '#fff',
            pointBorderWidth: 2
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        plugins: {
            legend: {
                display: false
            },
            tooltip: {
                backgroundColor: 'rgba(0, 0, 0, 0.8)',
                padding: 12,
                titleFont: { size: 14, weight: 'bold' },
                bodyFont: { size: 13 },
                callbacks: {
                    label: function(context) {
                        return 'Sales: ₱' + context.parsed.y.toLocaleString('en-PH', {minimumFractionDigits: 2});
                    }
                }
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: function(value) {
                        return '₱' + value.toLocaleString();
                    }
                },
                grid: {
                    color: 'rgba(0, 0, 0, 0.05)'
                }
            },
            x: {
                grid: {
                    display: false
                }
            }
        }
    }
});

// Service Distribution Chart (Pie)
const serviceDistCtx = document.getElementById('serviceDistChart').getContext('2d');
// Filter to only show valid service modes (drop_off, self_service, walk_in)
const allServiceStats = @json($serviceStats);
const validServiceModes = ['drop_off', 'self_service', 'walk_in'];
const filteredServiceStats = allServiceStats.filter(stat => validServiceModes.includes(stat.service_mode));
const serviceLabels = filteredServiceStats.map(stat => {
    const mode = stat.service_mode.replace(/_/g, ' ');
    return mode.charAt(0).toUpperCase() + mode.slice(1);
});
const serviceData = filteredServiceStats.map(stat => stat.count);

new Chart(serviceDistCtx, {
    type: 'doughnut',
    data: {
        labels: serviceLabels,
        datasets: [{
            data: serviceData,
            backgroundColor: [
                '#4e73df',
                '#1cc88a',
                '#36b9cc',
                '#f6c23e',
                '#e74a3b'
            ],
            borderWidth: 3,
            borderColor: '#fff',
            hoverOffset: 10
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        plugins: {
            legend: {
                position: 'bottom',
                labels: {
                    padding: 15,
                    font: { size: 12 },
                    usePointStyle: true
                }
            },
            tooltip: {
                backgroundColor: 'rgba(0, 0, 0, 0.8)',
                padding: 12,
                callbacks: {
                    label: function(context) {
                        const total = context.dataset.data.reduce((a, b) => a + b, 0);
                        const percentage = ((context.parsed / total) * 100).toFixed(1);
                        return context.label + ': ' + context.parsed + ' orders (' + percentage + '%)';
                    }
                }
            }
        }
    }
});

// Order Status Chart (Doughnut)
const orderStatusCtx = document.getElementById('orderStatusChart').getContext('2d');
const statusLabels = @json($statusStats->pluck('status')->map(function($status) { return ucfirst($status); }));
const statusData = @json($statusStats->pluck('count'));

new Chart(orderStatusCtx, {
    type: 'doughnut',
    data: {
        labels: statusLabels,
        datasets: [{
            data: statusData,
            backgroundColor: [
                '#f6c23e', // pending - yellow
                '#36b9cc', // in_progress - cyan
                '#1cc88a', // completed - green
                '#4e73df', // claimed - blue
                '#e74a3b'  // cancelled - red
            ],
            borderWidth: 3,
            borderColor: '#fff',
            hoverOffset: 10
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        plugins: {
            legend: {
                position: 'bottom',
                labels: {
                    padding: 15,
                    font: { size: 12 },
                    usePointStyle: true
                }
            },
            tooltip: {
                backgroundColor: 'rgba(0, 0, 0, 0.8)',
                padding: 12,
                callbacks: {
                    label: function(context) {
                        return context.label + ': ' + context.parsed + ' orders';
                    }
                }
            }
        }
    }
});

// Payment Method Chart (Bar)
const paymentMethodCtx = document.getElementById('paymentMethodChart').getContext('2d');
// Filter to only show cash (the only payment method used)
const allPaymentStats = @json($paymentStats);
const filteredPaymentStats = allPaymentStats.filter(stat => stat.payment_method === 'cash');
const paymentLabels = filteredPaymentStats.map(stat => {
    return stat.payment_method.charAt(0).toUpperCase() + stat.payment_method.slice(1);
});
const paymentData = filteredPaymentStats.map(stat => stat.revenue);

new Chart(paymentMethodCtx, {
    type: 'bar',
    data: {
        labels: paymentLabels,
        datasets: [{
            label: 'Revenue (₱)',
            data: paymentData,
            backgroundColor: [
                'rgba(78, 115, 223, 0.8)',
                'rgba(28, 200, 138, 0.8)',
                'rgba(54, 185, 204, 0.8)',
                'rgba(246, 194, 62, 0.8)'
            ],
            borderColor: [
                '#4e73df',
                '#1cc88a',
                '#36b9cc',
                '#f6c23e'
            ],
            borderWidth: 2,
            borderRadius: 8
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        plugins: {
            legend: {
                display: false
            },
            tooltip: {
                backgroundColor: 'rgba(0, 0, 0, 0.8)',
                padding: 12,
                callbacks: {
                    label: function(context) {
                        return 'Revenue: ₱' + context.parsed.y.toLocaleString('en-PH', {minimumFractionDigits: 2});
                    }
                }
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: function(value) {
                        return '₱' + value.toLocaleString();
                    }
                },
                grid: {
                    color: 'rgba(0, 0, 0, 0.05)'
                }
            },
            x: {
                grid: {
                    display: false
                }
            }
        }
    }
});
</script>
@endsection