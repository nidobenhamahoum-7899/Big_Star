@extends('layouts.admin')

@section('title', 'Dashboard')
@section('header', 'Dashboard')

@section('content')
<div class="dashboard-container">
    <!-- Stats Cards -->
    <div class="stats-grid">
        <div class="stat-card total-orders">
            <div class="stat-icon">
                <i class="fas fa-shopping-cart"></i>
            </div>
            <div class="stat-info">
                <h3>{{ $totalOrders }}</h3>
                <p>Total Orders</p>
            </div>
        </div>
        
        <div class="stat-card pending-orders">
            <div class="stat-icon">
                <i class="fas fa-clock"></i>
            </div>
            <div class="stat-info">
                <h3>{{ $pendingOrders }}</h3>
                <p>Pending Orders</p>
            </div>
        </div>
        
        <div class="stat-card completed-orders">
            <div class="stat-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="stat-info">
                <h3>{{ $completedOrders }}</h3>
                <p>Completed Orders</p>
            </div>
        </div>
        
        <div class="stat-card revenue">
            <div class="stat-icon">
                <i class="fas fa-dollar-sign"></i>
            </div>
            <div class="stat-info">
                <h3>{{ number_format($totalRevenue, 0) }} DA</h3>
                <p>Total Revenue</p>
            </div>
        </div>
    </div>
    
    <!-- Charts Row -->
    <div class="charts-row">
        <div class="chart-card">
            <div class="chart-header">
                <h5>Recent Orders</h5>
                <a href="{{ route('admin.orders.index') }}" class="view-link">View All →</a>
            </div>
            <div class="chart-body">
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Order ID</th>
                                <th>Customer</th>
                                <th>Product</th>
                                <th>Total</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentOrders as $order)
                            <tr>
                                <td><span class="order-id">#{{ $order->id }}</span></td>
                                <td>{{ $order->user->name ?? 'N/A' }}</td>
                                <td>{{ $order->produit->nom_produit ?? 'N/A' }}</td>
                                <td class="price">{{ number_format($order->Qte * ($order->produit->prix ?? 0), 2) }} DA</td>
                                <td>
                                    @if($order->etat == 0)
                                        <span class="status-badge status-pending">Pending</span>
                                    @elseif($order->etat == 1)
                                        <span class="status-badge status-processing">Processing</span>
                                    @elseif($order->etat == 2)
                                        <span class="status-badge status-completed">Completed</span>
                                    @else
                                        <span class="status-badge status-cancelled">Cancelled</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center">No orders found</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
        <div class="chart-card">
            <div class="chart-header">
                <h5>Top Selling Products</h5>
                <a href="{{ route('admin.products.index') }}" class="view-link">Manage →</a>
            </div>
            <div class="chart-body">
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Orders</th>
                                <th>Stock</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($topProducts as $product)
                            <tr>
                                <td>
                                    <div class="product-cell">
                                        @if($product->images->first())
                                            <img src="{{ asset('storage/' . $product->images->first()->image_path) }}" 
                                                 class="product-thumb" alt="{{ $product->nom_produit }}">
                                        @endif
                                        <span>{{ $product->nom_produit }}</span>
                                    </div>
                                </td>
                                <td>{{ $product->commandes_count ?? 0 }}</td>
                                <td>
                                    @if($product->nb_rest < 5)
                                        <span class="stock-badge stock-low">Low Stock ({{ $product->nb_rest }})</span>
                                    @else
                                        <span class="stock-badge stock-good">{{ $product->nb_rest }}</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="text-center">No products found</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Summary Cards -->
    <div class="summary-grid">
        <div class="summary-card">
            <div class="summary-icon">
                <i class="fas fa-box"></i>
            </div>
            <div class="summary-info">
                <h4>{{ $totalProducts }}</h4>
                <p>Total Products</p>
                <a href="{{ route('admin.products.index') }}" class="summary-link">Manage Products →</a>
            </div>
        </div>
        
        <div class="summary-card warning">
            <div class="summary-icon">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
            <div class="summary-info">
                <h4>{{ $lowStockProducts }}</h4>
                <p>Low Stock Products</p>
                <a href="{{ route('admin.products.index', ['stock' => 'low']) }}" class="summary-link">View →</a>
            </div>
        </div>
        
        <div class="summary-card info">
            <div class="summary-icon">
                <i class="fas fa-users"></i>
            </div>
            <div class="summary-info">
                <h4>{{ $totalUsers }}</h4>
                <p>Total Customers</p>
                <a href="{{ route('admin.users.index') }}" class="summary-link">Manage Users →</a>
            </div>
        </div>
    </div>
</div>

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
        --success: #4CAF50;
        --warning: #FF9800;
        --danger: #f44336;
        --info: #2196F3;
    }
    
    .dashboard-container {
        padding: 0;
    }
    
    /* Stats Grid */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }
    
    .stat-card {
        background: var(--dark-gray);
        border-radius: 20px;
        padding: 20px;
        display: flex;
        align-items: center;
        gap: 20px;
        border: 1px solid rgba(255, 215, 0, 0.1);
        transition: all 0.3s ease;
    }
    
    .stat-card:hover {
        transform: translateY(-5px);
        border-color: var(--yellow);
    }
    
    .stat-icon {
        width: 60px;
        height: 60px;
        background: rgba(255, 215, 0, 0.1);
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .stat-icon i {
        font-size: 28px;
        color: var(--yellow);
    }
    
    .stat-info h3 {
        color: var(--white);
        font-size: 28px;
        font-weight: 800;
        margin: 0;
    }
    
    .stat-info p {
        color: var(--text-gray);
        font-size: 14px;
        margin: 5px 0 0;
    }
    
    /* Charts Row */
    .charts-row {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
        gap: 25px;
        margin-bottom: 30px;
    }
    
    .chart-card {
        background: var(--dark-gray);
        border-radius: 20px;
        border: 1px solid rgba(255, 215, 0, 0.1);
        overflow: hidden;
    }
    
    .chart-header {
        padding: 18px 20px;
        border-bottom: 1px solid rgba(255, 215, 0, 0.1);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    
    .chart-header h5 {
        color: var(--yellow);
        font-size: 16px;
        font-weight: 700;
        margin: 0;
    }
    
    .view-link {
        color: var(--yellow);
        text-decoration: none;
        font-size: 13px;
        transition: opacity 0.2s;
    }
    
    .view-link:hover {
        opacity: 0.8;
        color: var(--yellow);
    }
    
    .chart-body {
        padding: 20px;
    }
    
    /* Data Tables */
    .data-table {
        width: 100%;
        border-collapse: collapse;
    }
    
    .data-table thead th {
        text-align: left;
        padding: 10px 8px;
        color: var(--text-gray);
        font-size: 12px;
        font-weight: 600;
        border-bottom: 1px solid #333;
    }
    
    .data-table tbody td {
        padding: 12px 8px;
        color: var(--white);
        font-size: 13px;
        border-bottom: 1px solid #2a2a2a;
    }
    
    .data-table tbody tr:hover {
        background: rgba(255, 215, 0, 0.03);
    }
    
    .order-id {
        color: var(--yellow);
        font-weight: 600;
    }
    
    .price {
        color: var(--yellow);
        font-weight: 600;
    }
    
    /* Status Badges */
    .status-badge {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
    }
    
    .status-pending {
        background: rgba(255, 152, 0, 0.2);
        color: var(--warning);
        border: 1px solid var(--warning);
    }
    
    .status-processing {
        background: rgba(33, 150, 243, 0.2);
        color: var(--info);
        border: 1px solid var(--info);
    }
    
    .status-completed {
        background: rgba(76, 175, 80, 0.2);
        color: var(--success);
        border: 1px solid var(--success);
    }
    
    .status-cancelled {
        background: rgba(244, 67, 54, 0.2);
        color: var(--danger);
        border: 1px solid var(--danger);
    }
    
    /* Product Cell */
    .product-cell {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .product-thumb {
        width: 32px;
        height: 32px;
        object-fit: cover;
        border-radius: 6px;
    }
    
    /* Stock Badges */
    .stock-badge {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
    }
    
    .stock-good {
        background: rgba(76, 175, 80, 0.2);
        color: var(--success);
    }
    
    .stock-low {
        background: rgba(244, 67, 54, 0.2);
        color: var(--danger);
    }
    
    /* Summary Grid */
    .summary-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 20px;
    }
    
    .summary-card {
        background: var(--dark-gray);
        border-radius: 20px;
        padding: 20px;
        display: flex;
        align-items: center;
        gap: 20px;
        border: 1px solid rgba(255, 215, 0, 0.1);
        transition: all 0.3s ease;
    }
    
    .summary-card:hover {
        transform: translateY(-5px);
        border-color: var(--yellow);
    }
    
    .summary-icon {
        width: 55px;
        height: 55px;
        background: rgba(255, 215, 0, 0.1);
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .summary-icon i {
        font-size: 24px;
        color: var(--yellow);
    }
    
    .summary-info h4 {
        color: var(--white);
        font-size: 24px;
        font-weight: 800;
        margin: 0;
    }
    
    .summary-info p {
        color: var(--text-gray);
        font-size: 13px;
        margin: 5px 0 8px;
    }
    
    .summary-link {
        color: var(--yellow);
        text-decoration: none;
        font-size: 12px;
        font-weight: 500;
        transition: opacity 0.2s;
    }
    
    .summary-link:hover {
        opacity: 0.8;
        color: var(--yellow);
    }
    
    .summary-card.warning .summary-icon i {
        color: var(--warning);
    }
    
    .summary-card.info .summary-icon i {
        color: var(--info);
    }
    
    /* Responsive */
    @media (max-width: 992px) {
        .charts-row {
            grid-template-columns: 1fr;
        }
    }
    
    @media (max-width: 768px) {
        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
        }
        
        .stat-card {
            padding: 15px;
        }
        
        .stat-icon {
            width: 50px;
            height: 50px;
        }
        
        .stat-icon i {
            font-size: 22px;
        }
        
        .stat-info h3 {
            font-size: 22px;
        }
        
        .summary-grid {
            grid-template-columns: 1fr;
        }
    }
    
    @media (max-width: 480px) {
        .stats-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endsection