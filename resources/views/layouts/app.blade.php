<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Hillside Laundry</title>
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    :root {
      --primary: #2563eb;
      --primary-dark: #1d4ed8;
      --primary-light: #dbeafe;
      --gray-50: #f9fafb;
      --gray-100: #f3f4f6;
      --gray-200: #e5e7eb;
      --gray-300: #d1d5db;
      --gray-400: #9ca3af;
      --gray-500: #6b7280;
      --gray-600: #4b5563;
      --gray-700: #374151;
      --gray-800: #1f2937;
      --gray-900: #111827;
    }

    body { 
      min-height: 100vh;
      background-color: var(--gray-50);
      font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
    }

    .sidebar { 
      width: 280px; 
      background: var(--gray-800);
      color: white; 
      min-height: 100vh;
      transition: all 0.3s ease;
      box-shadow: 2px 0 8px rgba(0,0,0,0.1);
    }

    .sidebar a { 
      color: var(--gray-300); 
      display: block; 
      padding: 12px 16px; 
      text-decoration: none; 
      border-radius: 8px;
      margin: 4px 12px;
      transition: all 0.3s ease;
      font-weight: 500;
    }

    .sidebar a:hover, 
    .sidebar a.active { 
      background: var(--primary);
      color: white;
      transform: translateX(4px);
    }

    .sidebar a i {
      width: 20px;
      text-align: center;
      margin-right: 12px;
    }

    .user-info { 
      background: var(--gray-700); 
      padding: 16px;
      margin: -16px -16px 20px -16px;
      border-bottom: 1px solid var(--gray-600);
    }

    .main-content {
      background: var(--gray-50);
      min-height: 100vh;
    }

    /* Typography */
    h1, h2, h3, h4, h5, h6 {
      color: var(--gray-800);
      font-weight: 600;
    }

    .text-muted {
      color: var(--gray-500) !important;
    }

    /* Cards */
    .card {
      border: none;
      border-radius: 12px;
      box-shadow: 0 1px 3px rgba(0,0,0,0.1);
      background: white;
      transition: all 0.3s ease;
    }

    .card:hover {
      box-shadow: 0 4px 12px rgba(0,0,0,0.15);
      transform: translateY(-2px);
    }

    .card-header {
      background: white;
      border-bottom: 1px solid var(--gray-200);
      padding: 16px 20px;
      font-weight: 600;
      color: var(--gray-800);
    }

    /* Buttons */
    .btn {
      border-radius: 8px;
      font-weight: 500;
      transition: all 0.3s ease;
      border: none;
    }

    .btn-primary {
      background: var(--primary);
    }

    .btn-primary:hover {
      background: var(--primary-dark);
      transform: translateY(-1px);
      box-shadow: 0 4px 8px rgba(37, 99, 235, 0.3);
    }

    .btn-outline-primary {
      border: 2px solid var(--primary);
      color: var(--primary);
      background: transparent;
    }

    .btn-outline-primary:hover {
      background: var(--primary);
      color: white;
    }

    /* Forms */
    .form-control, .form-select {
      border: 2px solid var(--gray-200);
      border-radius: 8px;
      padding: 10px 12px;
      transition: all 0.3s ease;
      background: white;
    }

    .form-control:focus, .form-select:focus {
      border-color: var(--primary);
      box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
      background: white;
    }

    .form-label {
      font-weight: 500;
      color: var(--gray-700);
      margin-bottom: 6px;
    }

    /* Tables */
    .table {
      color: var(--gray-700);
    }

    .table th {
      background: var(--gray-50);
      border-bottom: 2px solid var(--gray-200);
      font-weight: 600;
      color: var(--gray-800);
      padding: 12px 16px;
    }

    .table td {
      padding: 12px 16px;
      border-color: var(--gray-200);
      vertical-align: middle;
    }

    .table-hover tbody tr:hover {
      background: var(--primary-light);
    }

    /* Badges */
    .badge {
      border-radius: 6px;
      font-weight: 500;
      padding: 6px 10px;
    }

    .bg-primary { background: var(--primary) !important; }
    .bg-success { background: #10b981 !important; }
    .bg-warning { background: #f59e0b !important; }
    .bg-danger { background: #ef4444 !important; }
    .bg-secondary { background: var(--gray-400) !important; }

    /* Navigation */
    .navbar {
      background: white;
      border-bottom: 1px solid var(--gray-200);
      padding: 12px 0;
    }

    /* Utility Classes */
    .border-radius-8 { border-radius: 8px; }
    .shadow-sm { box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
    .shadow-md { box-shadow: 0 4px 6px rgba(0,0,0,0.1); }

    /* Status Indicators */
    .status-badge {
      padding: 6px 12px;
      border-radius: 20px;
      font-size: 0.75rem;
      font-weight: 500;
    }

    .status-pending { background: #fef3c7; color: #d97706; }
    .status-completed { background: #d1fae5; color: #059669; }
    .status-in-progress { background: #dbeafe; color: #2563eb; }

    /* Loading States */
    .loading {
      opacity: 0.7;
      pointer-events: none;
    }

    /* Responsive */
    @media (max-width: 768px) {
      .sidebar {
        width: 100%;
        position: fixed;
        z-index: 1000;
        transform: translateX(-100%);
      }
      
      .sidebar.show {
        transform: translateX(0);
      }
      
      .main-content {
        margin-left: 0;
      }
    }

    /* Focus States for Accessibility */
    button:focus,
    .form-control:focus,
    .form-select:focus {
      outline: 2px solid var(--primary);
      outline-offset: 2px;
    }

    /* Custom Scrollbar */
    ::-webkit-scrollbar {
      width: 6px;
    }

    ::-webkit-scrollbar-track {
      background: var(--gray-100);
    }

    ::-webkit-scrollbar-thumb {
      background: var(--gray-300);
      border-radius: 3px;
    }

    ::-webkit-scrollbar-thumb:hover {
      background: var(--gray-400);
    }
  </style>
</head>
<body>
<div class="d-flex">
  <aside class="sidebar p-3">
    <div class="d-flex align-items-center mb-4">
      <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
        <i class="bi bi-droplet"></i>
      </div>
      <h5 class="mb-0 text-white">Hillside Laundry</h5>
    </div>
    
    <div class="user-info">
      <div class="d-flex align-items-center">
        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 36px; height: 36px;">
          <i class="bi bi-person"></i>
        </div>
        <div>
          <div class="small text-white">{{ Auth::user()->name }}</div>
          <div class="small text-gray-300">{{ ucfirst(Auth::user()->role) }}</div>
        </div>
      </div>
    </div>

    <nav class="mt-3">
      <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
        <i class="bi bi-speedometer2"></i> Dashboard
      </a>
      <a href="{{ route('pos.index') }}" class="{{ request()->routeIs('pos.*') ? 'active' : '' }}">
        <i class="bi bi-calculator"></i> Point of Sale
      </a>
      <a href="{{ route('inventory.page') }}" class="{{ request()->routeIs('inventory.*') ? 'active' : '' }}">
        <i class="bi bi-box-seam"></i> Inventory
      </a>
      <a href="{{ route('customers.page') }}" class="{{ request()->routeIs('customers.*') ? 'active' : '' }}">
        <i class="bi bi-people"></i> Customers
      </a>
      <a href="{{ route('sales.page') }}" class="{{ request()->routeIs('sales.*') ? 'active' : '' }}">
        <i class="bi bi-graph-up"></i> Sales Reports
      </a>
    </nav>

    <div class="mt-auto pt-4">
      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="btn btn-outline-light w-100 d-flex align-items-center justify-content-center">
          <i class="bi bi-box-arrow-right me-2"></i> Logout
        </button>
      </form>
    </div>
  </aside>

  <main class="main-content flex-grow-1 p-4">
    @yield('content')
  </main>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script>
axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
axios.defaults.headers.common['X-CSRF-TOKEN'] = document.querySelector('meta[name="csrf-token"]').content;

// Mobile sidebar toggle
function toggleSidebar() {
  document.querySelector('.sidebar').classList.toggle('show');
}

// Add loading states
function setLoading(element, isLoading) {
  if (isLoading) {
    element.classList.add('loading');
    element.disabled = true;
  } else {
    element.classList.remove('loading');
    element.disabled = false;
  }
}
</script>
</body>
</html>