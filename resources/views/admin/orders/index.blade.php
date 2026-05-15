@extends('layouts.admin')

@section('title', 'Orders Management')
@section('header', 'Orders')

@section('content')
<div class="orders-container">
    <!-- Filters Card -->
    <div class="filters-card">
        <div class="filters-header">
            <h5><i class="fas fa-filter"></i> Filter Orders</h5>
        </div>
        <div class="filters-body">
            <form method="GET" action="{{ route('admin.orders.index') }}" class="filters-form">
                <div class="filters-grid">
                    <div class="filter-group">
                        <label class="filter-label">Order Status</label>
                        <select name="status" class="filter-select">
                            <option value="">All Statuses</option>
                            <option value="0" {{ request('status') == '0' ? 'selected' : '' }}>Pending</option>
                            <option value="1" {{ request('status') == '1' ? 'selected' : '' }}>Processing</option>
                            <option value="2" {{ request('status') == '2' ? 'selected' : '' }}>Completed</option>
                            <option value="3" {{ request('status') == '3' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                    </div>
                    
                    <div class="filter-group">
                        <label class="filter-label">Delivery Status</label>
                        <select name="delivery_status" class="filter-select">
                            <option value="">All</option>
                            <option value="0" {{ request('delivery_status') == '0' ? 'selected' : '' }}>Pending</option>
                            <option value="1" {{ request('delivery_status') == '1' ? 'selected' : '' }}>Shipped</option>
                            <option value="2" {{ request('delivery_status') == '2' ? 'selected' : '' }}>Delivered</option>
                            <option value="3" {{ request('delivery_status') == '3' ? 'selected' : '' }}>Returned</option>
                        </select>
                    </div>
                    
                    <div class="filter-group">
                        <label class="filter-label">Date From</label>
                        <input type="date" name="date_from" class="filter-input" value="{{ request('date_from') }}">
                    </div>
                    
                    <div class="filter-group">
                        <label class="filter-label">Date To</label>
                        <input type="date" name="date_to" class="filter-input" value="{{ request('date_to') }}">
                    </div>
                    
                    <div class="filter-group full-width">
                        <label class="filter-label">Search</label>
                        <input type="text" name="search" class="filter-input" placeholder="Order ID or Customer name..." value="{{ request('search') }}">
                    </div>
                    
                    <div class="filter-actions">
                        <button type="submit" class="btn-filter">
                            <i class="fas fa-search"></i> Filter
                        </button>
                        <a href="{{ route('admin.orders.index') }}" class="btn-reset">
                            <i class="fas fa-sync-alt"></i> Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Statistics Cards -->
    <div class="stats-grid">
        <div class="stat-card warning">
            <div class="stat-icon">
                <i class="fas fa-clock"></i>
            </div>
            <div class="stat-info">
                <h3>{{ $pendingCount }}</h3>
                <p>Pending Orders</p>
            </div>
        </div>
        
        <div class="stat-card info">
            <div class="stat-icon">
                <i class="fas fa-spinner"></i>
            </div>
            <div class="stat-info">
                <h3>{{ $processingCount }}</h3>
                <p>Processing</p>
            </div>
        </div>
        
        <div class="stat-card success">
            <div class="stat-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="stat-info">
                <h3>{{ $completedCount }}</h3>
                <p>Completed</p>
            </div>
        </div>
        
        <div class="stat-card danger">
            <div class="stat-icon">
                <i class="fas fa-ban"></i>
            </div>
            <div class="stat-info">
                <h3>{{ $cancelledCount }}</h3>
                <p>Cancelled</p>
            </div>
        </div>
    </div>
    
    <!-- Orders Table -->
    <div class="orders-card">
        <div class="table-wrapper">
            <table class="orders-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Order #</th>
                        <th>Customer</th>
                        <th>Product</th>
                        <th>Qty</th>
                        <th>Total</th>
                        <th>Order Status</th>
                        <th>Delivery</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                    <tr>
                        <td data-label="ID">
                            <span class="order-id">{{ $order->id }}</span>
                        </td>
                        <td data-label="Order #">
                            <span class="order-number">#{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</span>
                        </td>
                        <td data-label="Customer">
                            <div class="customer-info">
                                <strong>{{ $order->user->name ?? 'N/A' }}</strong>
                                <small>{{ $order->user->email ?? 'N/A' }}</small>
                            </div>
                        </td>
                        <td data-label="Product">
                            <div class="product-info">
                                @if($order->produit && $order->produit->images->first())
                                    <img src="{{ asset('storage/' . $order->produit->images->first()->image_path) }}" 
                                         class="product-thumb" alt="{{ $order->produit->nom_produit }}">
                                @else
                                    <div class="product-thumb-placeholder">
                                        <i class="fas fa-image"></i>
                                    </div>
                                @endif
                                <span>{{ $order->produit->nom_produit ?? 'N/A' }}</span>
                            </div>
                        </td>
                        <td data-label="Qty">
                            <span class="quantity-badge">x{{ $order->Qte }}</span>
                        </td>
                        <td data-label="Total">
                            <span class="total-price">{{ number_format($order->Qte * ($order->produit->prix ?? 0), 2) }} DA</span>
                        </td>
                        <td data-label="Order Status">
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
                        <td data-label="Delivery">
                            @if($order->etat_de_livraison == 0)
                                <span class="delivery-badge delivery-pending">Pending</span>
                            @elseif($order->etat_de_livraison == 1)
                                <span class="delivery-badge delivery-shipped">Shipped</span>
                            @elseif($order->etat_de_livraison == 2)
                                <span class="delivery-badge delivery-delivered">Delivered</span>
                            @else
                                <span class="delivery-badge delivery-returned">Returned</span>
                            @endif
                        </td>
                        <td data-label="Date">
                            <span class="order-date">{{ $order->created_at->format('Y-m-d H:i') }}</span>
                        </td>
                        <td data-label="Actions">
                            <a href="{{ route('admin.orders.show', $order->id) }}" class="btn-view" title="View Order">
                                <i class="fas fa-eye"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="empty-state">
                                <i class="fas fa-shopping-cart fa-3x"></i>
                                <p>No orders found</p>
                             </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        <div class="pagination-wrapper">
            {{ $orders->appends(request()->query())->links() }}
        </div>
    </div>
</div>

<style>
    :root {
        --yellow: #FFD700;
        --orange: #FF8C00;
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
    
    .orders-container {
        max-width: 1400px;
        margin: 0 auto;
    }
    
    /* Filters Card */
    .filters-card {
        background: var(--dark-gray);
        border-radius: 20px;
        border: 1px solid rgba(255, 215, 0, 0.1);
        margin-bottom: 25px;
        overflow: hidden;
    }
    
    .filters-header {
        padding: 15px 20px;
        border-bottom: 1px solid rgba(255, 215, 0, 0.1);
        background: rgba(255, 215, 0, 0.03);
    }
    
    .filters-header h5 {
        color: var(--yellow);
        font-size: 16px;
        font-weight: 700;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .filters-body {
        padding: 20px;
    }
    
    .filters-form {
        width: 100%;
    }
    
    .filters-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 15px;
    }
    
    .filter-group {
        display: flex;
        flex-direction: column;
        gap: 5px;
    }
    
    .filter-group.full-width {
        grid-column: span 2;
    }
    
    .filter-label {
        color: var(--text-gray);
        font-size: 12px;
        font-weight: 500;
    }
    
    .filter-select, .filter-input {
        padding: 8px 12px;
        background: var(--black);
        border: 1px solid #333;
        border-radius: 8px;
        color: var(--white);
        font-size: 13px;
    }
    
    .filter-select:focus, .filter-input:focus {
        outline: none;
        border-color: var(--yellow);
    }
    
    .filter-actions {
        display: flex;
        align-items: flex-end;
        gap: 10px;
    }
    
    .btn-filter {
        background: linear-gradient(135deg, var(--yellow), var(--orange));
        color: var(--black);
        border: none;
        padding: 8px 20px;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    
    .btn-reset {
        background: transparent;
        border: 1px solid #333;
        color: var(--text-gray);
        padding: 8px 20px;
        border-radius: 8px;
        text-decoration: none;
        font-size: 13px;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    
    .btn-reset:hover {
        border-color: var(--yellow);
        color: var(--yellow);
    }
    
    /* Stats Grid */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
        margin-bottom: 25px;
    }
    
    .stat-card {
        background: var(--dark-gray);
        border-radius: 16px;
        padding: 18px;
        display: flex;
        align-items: center;
        gap: 15px;
        border-left: 4px solid;
    }
    
    .stat-card.warning {
        border-left-color: var(--warning);
    }
    
    .stat-card.info {
        border-left-color: var(--info);
    }
    
    .stat-card.success {
        border-left-color: var(--success);
    }
    
    .stat-card.danger {
        border-left-color: var(--danger);
    }
    
    .stat-icon {
        width: 50px;
        height: 50px;
        background: rgba(255, 215, 0, 0.1);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .stat-icon i {
        font-size: 22px;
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
        font-size: 12px;
        margin: 5px 0 0;
    }
    
    /* Orders Card */
    .orders-card {
        background: var(--dark-gray);
        border-radius: 20px;
        border: 1px solid rgba(255, 215, 0, 0.1);
        overflow: hidden;
    }
    
    .table-wrapper {
        overflow-x: auto;
    }
    
    .orders-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 1000px;
    }
    
    .orders-table thead th {
        padding: 15px;
        text-align: left;
        color: var(--yellow);
        font-size: 13px;
        font-weight: 600;
        border-bottom: 2px solid rgba(255, 215, 0, 0.2);
        background: rgba(255, 215, 0, 0.03);
    }
    
    .orders-table tbody tr {
        border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        transition: background 0.2s;
    }
    
    .orders-table tbody tr:hover {
        background: rgba(255, 215, 0, 0.03);
    }
    
    .orders-table tbody td {
        padding: 12px 15px;
        color: var(--white);
        font-size: 13px;
        vertical-align: middle;
    }
    
    .order-id {
        color: var(--yellow);
        font-weight: 600;
    }
    
    .order-number {
        color: var(--yellow);
        font-weight: 600;
    }
    
    .customer-info {
        display: flex;
        flex-direction: column;
    }
    
    .customer-info strong {
        color: var(--white);
    }
    
    .customer-info small {
        color: var(--text-gray);
        font-size: 11px;
    }
    
    .product-info {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .product-thumb {
        width: 40px;
        height: 40px;
        object-fit: cover;
        border-radius: 8px;
    }
    
    .product-thumb-placeholder {
        width: 40px;
        height: 40px;
        background: var(--black);
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--text-gray);
    }
    
    .quantity-badge {
        display: inline-block;
        padding: 4px 8px;
        background: rgba(255, 215, 0, 0.1);
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        color: var(--yellow);
    }
    
    .total-price {
        color: var(--yellow);
        font-weight: 600;
    }
    
    /* Status Badges */
    .status-badge, .delivery-badge {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
    }
    
    .status-pending {
        background: rgba(255, 152, 0, 0.2);
        color: var(--warning);
    }
    
    .status-processing {
        background: rgba(33, 150, 243, 0.2);
        color: var(--info);
    }
    
    .status-completed {
        background: rgba(76, 175, 80, 0.2);
        color: var(--success);
    }
    
    .status-cancelled {
        background: rgba(244, 67, 54, 0.2);
        color: var(--danger);
    }
    
    .delivery-pending {
        background: rgba(158, 158, 158, 0.2);
        color: #9E9E9E;
    }
    
    .delivery-shipped {
        background: rgba(33, 150, 243, 0.2);
        color: var(--info);
    }
    
    .delivery-delivered {
        background: rgba(76, 175, 80, 0.2);
        color: var(--success);
    }
    
    .delivery-returned {
        background: rgba(244, 67, 54, 0.2);
        color: var(--danger);
    }
    
    .order-date {
        color: var(--text-gray);
        font-size: 12px;
    }
    
    .btn-view {
        background: rgba(33, 150, 243, 0.2);
        border: 1px solid var(--info);
        color: var(--info);
        width: 32px;
        height: 32px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        transition: all 0.2s;
    }
    
    .btn-view:hover {
        background: var(--info);
        color: white;
    }
    
    .empty-state {
        text-align: center;
        padding: 60px !important;
    }
    
    .empty-state i {
        color: var(--text-gray);
        margin-bottom: 15px;
    }
    
    .empty-state p {
        color: var(--text-gray);
    }
    
    /* Pagination */
    .pagination-wrapper {
        padding: 20px;
        display: flex;
        justify-content: center;
        border-top: 1px solid rgba(255, 215, 0, 0.1);
    }
    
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
    
    /* Responsive */
    @media (max-width: 992px) {
        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }
    
    @media (max-width: 768px) {
        .stats-grid {
            grid-template-columns: 1fr;
        }
        
        .filters-grid {
            grid-template-columns: 1fr;
        }
        
        .filter-group.full-width {
            grid-column: span 1;
        }
        
        .filter-actions {
            justify-content: stretch;
        }
        
        .btn-filter, .btn-reset {
            flex: 1;
            justify-content: center;
        }
        
        .orders-table thead {
            display: none;
        }
        
        .orders-table tbody tr {
            display: block;
            margin-bottom: 15px;
            border: 1px solid rgba(255, 215, 0, 0.1);
            border-radius: 12px;
            overflow: hidden;
        }
        
        .orders-table tbody td {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 12px;
        }
        
        .orders-table tbody td::before {
            content: attr(data-label);
            font-weight: 600;
            color: var(--yellow);
            font-size: 11px;
        }
    }
</style>
@endsection