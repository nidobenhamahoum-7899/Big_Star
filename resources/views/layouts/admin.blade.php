<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Panel - @yield('title')</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- DataTables -->
    <link href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <!-- Toastr -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    
    <style>
        :root {
            --yellow: #FFD700;
            --orange: #FF8C00;
            --dark-orange: #FF6B00;
            --black: #0A0A0A;
            --dark-gray: #1A1A1A;
            --gray: #2A2A2A;
            --white: #FFFFFF;
            --text-gray: #B0B0B0;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        /* Sidebar */
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(180deg, var(--black) 0%, var(--dark-gray) 100%);
            border-right: 1px solid rgba(255, 215, 0, 0.1);
        }
        
        .sidebar .nav-link {
            color: var(--text-gray);
            padding: 12px 20px;
            margin: 5px 10px;
            border-radius: 10px;
            transition: all 0.3s;
        }
        
        .sidebar .nav-link:hover {
            background: rgba(255, 215, 0, 0.1);
            color: var(--yellow);
        }
        
        .sidebar .nav-link.active {
            background: linear-gradient(135deg, rgba(255, 215, 0, 0.15), rgba(255, 140, 0, 0.08));
            color: var(--yellow);
            border-left: 3px solid var(--yellow);
        }
        
        .sidebar .nav-link i {
            margin-right: 10px;
            width: 20px;
        }
        
        /* Main Content */
        .main-content {
            background: var(--black);
            min-height: 100vh;
        }
        
        /* Top Bar */
        .top-bar {
            background: var(--dark-gray);
            border-bottom: 1px solid rgba(255, 215, 0, 0.1);
            padding: 15px 20px;
        }
        
        .top-bar h4 {
            color: var(--yellow);
            font-weight: 600;
        }
        
        /* Cards */
        .card {
            background: var(--dark-gray);
            border: 1px solid rgba(255, 215, 0, 0.1);
            border-radius: 16px;
            margin-bottom: 20px;
        }
        
        .card-header {
            background: transparent;
            border-bottom: 1px solid rgba(255, 215, 0, 0.1);
            color: var(--white);
            font-weight: 600;
            padding: 15px 20px;
        }
        
        .card-header h4, .card-header h5 {
            color: var(--yellow);
            margin: 0;
        }
        
        .card-body {
            color: var(--text-gray);
            padding: 20px;
        }
        
        /* Tables */
        .table {
            color: var(--white);
        }
        
        .table thead th {
            background: var(--gray);
            color: var(--yellow);
            border-bottom: 2px solid rgba(255, 215, 0, 0.2);
            font-weight: 600;
        }
        
        .table tbody td {
            color: var(--text-gray);
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            vertical-align: middle;
        }
        
        .table tbody tr:hover {
            background: rgba(255, 215, 0, 0.05);
        }
        
        /* Buttons */
        .btn-primary {
            background: linear-gradient(135deg, var(--yellow), var(--orange));
            border: none;
            color: var(--black);
            font-weight: 600;
            padding: 8px 20px;
            border-radius: 8px;
        }
        
        .btn-primary:hover {
            opacity: 0.9;
            transform: translateY(-1px);
        }
        
        .btn-danger {
            background: #dc3545;
            border: none;
        }
        
        .btn-warning {
            background: #ffc107;
            border: none;
            color: var(--black);
        }
        
        .btn-info {
            background: #17a2b8;
            border: none;
            color: var(--white);
        }
        
        .btn-secondary {
            background: var(--gray);
            border: none;
            color: var(--white);
        }
        
        /* Form Controls */
        .form-control, .form-select {
            background: var(--black);
            border: 1px solid var(--gray);
            color: var(--white);
            border-radius: 8px;
            padding: 10px 15px;
        }
        
        .form-control:focus, .form-select:focus {
            background: var(--black);
            border-color: var(--yellow);
            color: var(--white);
            box-shadow: 0 0 0 0.2rem rgba(255, 215, 0, 0.25);
        }
        
        .form-label {
            color: var(--white);
            font-weight: 500;
            margin-bottom: 8px;
        }
        
        /* Alerts */
        .alert-success {
            background: rgba(76, 175, 80, 0.1);
            border: 1px solid #4CAF50;
            color: #4CAF50;
        }
        
        .alert-danger {
            background: rgba(244, 67, 54, 0.1);
            border: 1px solid #f44336;
            color: #f44336;
        }
        
        /* Badges */
        .badge {
            padding: 5px 10px;
            border-radius: 20px;
            font-weight: 500;
        }
        
        /* Pagination */
        .pagination {
            --bs-pagination-color: var(--white);
            --bs-pagination-bg: var(--dark-gray);
            --bs-pagination-border-color: var(--gray);
            --bs-pagination-hover-color: var(--black);
            --bs-pagination-hover-bg: var(--yellow);
            --bs-pagination-hover-border-color: var(--yellow);
            --bs-pagination-focus-color: var(--black);
            --bs-pagination-focus-bg: var(--yellow);
            --bs-pagination-active-color: var(--black);
            --bs-pagination-active-bg: var(--yellow);
            --bs-pagination-active-border-color: var(--yellow);
            --bs-pagination-disabled-color: #666;
            --bs-pagination-disabled-bg: var(--dark-gray);
        }
        
        /* Stat Cards */
        .stat-card {
            background: var(--dark-gray);
            border-radius: 16px;
            padding: 20px;
            transition: transform 0.3s;
            cursor: pointer;
            border: 1px solid rgba(255, 215, 0, 0.1);
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            border-color: var(--yellow);
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                min-height: auto;
            }
            
            .top-bar h4 {
                font-size: 18px;
            }
        }
        
        /* Toastr Override */
        .toast-success {
            background-color: var(--dark-gray) !important;
            border-left: 4px solid #4CAF50 !important;
        }
        
        .toast-error {
            background-color: var(--dark-gray) !important;
            border-left: 4px solid #f44336 !important;
        }
    </style>
    @stack('styles')
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 px-0 sidebar">
                <div class="text-center py-4">
                    <i class="fas fa-star fa-3x" style="color: var(--yellow);"></i>
                    <h4 class="mt-2" style="background: linear-gradient(135deg, var(--yellow), var(--orange)); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">BIG STAR</h4>
                    <small class="text-muted">Admin Panel</small>
                </div>
                <nav class="nav flex-column">
                    <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                        <i class="fas fa-chart-line"></i> Dashboard
                    </a>
                    <a class="nav-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}" href="{{ route('admin.products.index') }}">
                        <i class="fas fa-box"></i> Products
                    </a>
                    <a class="nav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}" href="{{ route('admin.orders.index') }}">
                        <i class="fas fa-shopping-cart"></i> Orders
                    </a>
                    <a class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}" href="{{ route('admin.categories.index') }}">
                        <i class="fas fa-tags"></i> Categories
                    </a>
                    <a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}">
                        <i class="fas fa-users"></i> Users
                    </a>
                    <a class="nav-link {{ request()->routeIs('admin.livraisons.*') ? 'active' : '' }}" href="{{ route('admin.livraisons.index') }}">
                        <i class="fas fa-truck"></i> Delivery
                    </a>
                    <hr class="bg-muted mx-3 my-2">
                    <a class="nav-link" href="{{ route('home') }}">
                        <i class="fas fa-globe"></i> View Site
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="nav-link btn btn-link text-start" style="width: 100%;">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </button>
                    </form>
                </nav>
            </div>
            
            <!-- Main Content -->
            <div class="col-md-9 col-lg-10 main-content">
                <div class="top-bar">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">@yield('header')</h4>
                        <div class="d-flex align-items-center gap-3">
                            <span class="text-muted">
                                <i class="fas fa-user-circle"></i> {{ Auth::user()->name }}
                            </span>
                            <img src="https://ui-avatars.com/api/?background=FFD700&color=000&name={{ urlencode(Auth::user()->name) }}" 
                                 class="rounded-circle" width="40" height="40">
                        </div>
                    </div>
                </div>
                
                <div class="p-4">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif
                    
                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif
                    
                    @yield('content')
                </div>
            </div>
        </div>
    </div>
    
    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.ckeditor.com/ckeditor5/38.0.1/classic/ckeditor.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    
    <script>
        // Toastr configuration
        toastr.options = {
            "closeButton": true,
            "progressBar": true,
            "positionClass": "toast-top-right",
            "timeOut": "5000",
        };
        
        @if(session('success'))
            toastr.success('{{ session('success') }}');
        @endif
        
        @if(session('error'))
            toastr.error('{{ session('error') }}');
        @endif
        
        @if(session('warning'))
            toastr.warning('{{ session('warning') }}');
        @endif
        
        @if(session('info'))
            toastr.info('{{ session('info') }}');
        @endif
    </script>
    
    @stack('scripts')
</body>
</html>