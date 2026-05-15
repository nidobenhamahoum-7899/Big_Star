@extends('layouts.app')

@section('title', 'My Orders')

@section('content')
<div class="orders-container">
    <div class="orders-header">
        <h2>My Orders</h2>
        <div class="header-line"></div>
    </div>
    
    @if($orders->count() > 0)
        <div class="orders-table-wrapper">
            <table class="orders-table">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Product</th>
                        <th>Quantity</th>
                        <th>Total Price</th>
                        <th>Status</th>
                        <th>Delivery Status</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                        <tr>
                            <td data-label="Order ID">
                                <span class="order-id">#{{ $order->id }}</span>
                            </td>
                            <td data-label="Product">
                                <div class="product-info">
                                    @if($order->produit && $order->produit->images->first())
                                        <img src="{{ asset('storage/' . $order->produit->images->first()->image_path) }}" 
                                             alt="{{ $order->produit->nom_produit }}" class="product-thumb">
                                    @else
                                        <div class="product-thumb-placeholder">
                                            <i class="fas fa-image"></i>
                                        </div>
                                    @endif
                                    <span>{{ $order->produit->nom_produit ?? 'N/A' }}</span>
                                </div>
                            </td>
                            <td data-label="Quantity">
                                <span class="quantity-badge">x{{ $order->Qte }}</span>
                            </td>
                            <td data-label="Total Price">
                                <span class="total-price">{{ number_format($order->Qte * ($order->produit->prix ?? 0), 2) }} DA</span>
                            </td>
                            <td data-label="Status">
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
                            <td data-label="Delivery Status">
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
                                <span class="order-date">{{ $order->created_at->format('Y-m-d') }}</span>
                            </td>
                            <td data-label="Action">
                                <div class="action-buttons">
                                    <a href="{{ route('orders.show', $order->id) }}" class="btn-view">
                                        <i class="fas fa-eye"></i> View
                                    </a>
                                    @if(in_array($order->etat, [0, 1]))
                                        <form action="{{ route('orders.cancel', $order->id) }}" method="POST" class="cancel-form">
                                            @csrf
                                            @method('POST')
                                            <button type="submit" class="btn-cancel" onclick="return confirm('Are you sure you want to cancel this order?')">
                                                <i class="fas fa-times"></i> Cancel
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        <div class="pagination-wrapper">
            {{ $orders->links('pagination::bootstrap-5') }}
        </div>
    @else
        <div class="empty-orders">
            <div class="empty-icon">
                <i class="fas fa-box-open"></i>
            </div>
            <h3>No Orders Yet</h3>
            <p>You haven't placed any orders yet. Start shopping to see your orders here!</p>
            <a href="{{ route('products.index') }}" class="shop-now-btn">
                <i class="fas fa-shopping-bag"></i> Start Shopping
            </a>
        </div>
    @endif
</div>
@endsection

@push('styles')
<style>
    :root {
        --yellow: #FFD700;
        --orange: #FF8C00;
        --black: #0A0A0A;
        --dark-gray: #1A1A1A;
        --white: #FFFFFF;
        --text-gray: #B0B0B0;
    }
    
    .orders-container {
        max-width: 1400px;
        margin: 0 auto;
    }
    
    /* Header */
    .orders-header {
        margin-bottom: 30px;
    }
    
    .orders-header h2 {
        color: var(--white);
        font-size: 28px;
        font-weight: 700;
        margin-bottom: 10px;
    }
    
    .header-line {
        width: 60px;
        height: 3px;
        background: linear-gradient(90deg, var(--yellow), var(--orange));
    }
    
    /* Table Wrapper */
    .orders-table-wrapper {
        background: var(--dark-gray);
        border-radius: 16px;
        overflow-x: auto;
        margin-bottom: 30px;
    }
    
    /* Table Styles */
    .orders-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 800px;
    }
    
    .orders-table thead th {
        padding: 16px 20px;
        text-align: left;
        color: var(--yellow);
        font-weight: 600;
        font-size: 14px;
        border-bottom: 2px solid #333;
    }
    
    .orders-table tbody tr {
        border-bottom: 1px solid #2a2a2a;
        transition: background 0.2s;
    }
    
    .orders-table tbody tr:hover {
        background: rgba(255, 215, 0, 0.05);
    }
    
    .orders-table tbody td {
        padding: 16px 20px;
        color: var(--white);
        font-size: 14px;
    }
    
    /* Product Info */
    .product-info {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    
    .product-thumb {
        width: 50px;
        height: 50px;
        object-fit: cover;
        border-radius: 8px;
    }
    
    .product-thumb-placeholder {
        width: 50px;
        height: 50px;
        background: var(--black);
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--text-gray);
    }
    
    /* Order ID */
    .order-id {
        color: var(--yellow);
        font-weight: 600;
    }
    
    /* Quantity Badge */
    .quantity-badge {
        display: inline-block;
        background: rgba(255, 215, 0, 0.1);
        padding: 4px 12px;
        border-radius: 20px;
        font-weight: 600;
        color: var(--yellow);
    }
    
    /* Total Price */
    .total-price {
        color: var(--yellow);
        font-weight: 700;
        font-size: 16px;
    }
    
    /* Status Badges */
    .status-badge {
        display: inline-block;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }
    
    .status-pending {
        background: rgba(255, 152, 0, 0.2);
        color: #FF9800;
        border: 1px solid #FF9800;
    }
    
    .status-processing {
        background: rgba(33, 150, 243, 0.2);
        color: #2196F3;
        border: 1px solid #2196F3;
    }
    
    .status-completed {
        background: rgba(76, 175, 80, 0.2);
        color: #4CAF50;
        border: 1px solid #4CAF50;
    }
    
    .status-cancelled {
        background: rgba(244, 67, 54, 0.2);
        color: #f44336;
        border: 1px solid #f44336;
    }
    
    /* Delivery Badges */
    .delivery-badge {
        display: inline-block;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }
    
    .delivery-pending {
        background: rgba(158, 158, 158, 0.2);
        color: #9E9E9E;
        border: 1px solid #9E9E9E;
    }
    
    .delivery-shipped {
        background: rgba(33, 150, 243, 0.2);
        color: #2196F3;
        border: 1px solid #2196F3;
    }
    
    .delivery-delivered {
        background: rgba(76, 175, 80, 0.2);
        color: #4CAF50;
        border: 1px solid #4CAF50;
    }
    
    .delivery-returned {
        background: rgba(244, 67, 54, 0.2);
        color: #f44336;
        border: 1px solid #f44336;
    }
    
    /* Order Date */
    .order-date {
        color: var(--text-gray);
        font-size: 13px;
    }
    
    /* Action Buttons */
    .action-buttons {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }
    
    .btn-view {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        background: transparent;
        border: 1px solid var(--yellow);
        color: var(--yellow);
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 500;
        text-decoration: none;
        transition: all 0.2s;
    }
    
    .btn-view:hover {
        background: var(--yellow);
        color: var(--black);
        text-decoration: none;
    }
    
    .btn-cancel {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        background: transparent;
        border: 1px solid #f44336;
        color: #f44336;
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.2s;
    }
    
    .btn-cancel:hover {
        background: #f44336;
        color: var(--white);
    }
    
    .cancel-form {
        margin: 0;
    }
    
    /* Pagination */
    .pagination-wrapper {
        display: flex;
        justify-content: center;
        margin-top: 30px;
    }
    
    .pagination {
        --bs-pagination-color: var(--white);
        --bs-pagination-bg: var(--dark-gray);
        --bs-pagination-border-color: #333;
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
    
    /* Empty State */
    .empty-orders {
        text-align: center;
        padding: 60px 20px;
        background: var(--dark-gray);
        border-radius: 16px;
    }
    
    .empty-icon {
        width: 80px;
        height: 80px;
        background: rgba(255, 215, 0, 0.1);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
    }
    
    .empty-icon i {
        font-size: 40px;
        color: var(--yellow);
    }
    
    .empty-orders h3 {
        color: var(--white);
        font-size: 24px;
        font-weight: 700;
        margin-bottom: 10px;
    }
    
    .empty-orders p {
        color: var(--text-gray);
        margin-bottom: 25px;
    }
    
    .shop-now-btn {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        background: linear-gradient(135deg, var(--yellow), var(--orange));
        color: var(--black);
        padding: 12px 28px;
        border-radius: 8px;
        font-weight: 700;
        text-decoration: none;
        transition: opacity 0.2s;
    }
    
    .shop-now-btn:hover {
        opacity: 0.9;
        color: var(--black);
        text-decoration: none;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .orders-header h2 {
            font-size: 24px;
        }
        
        .orders-table thead {
            display: none;
        }
        
        .orders-table tbody tr {
            display: block;
            margin-bottom: 15px;
            border-radius: 12px;
            overflow: hidden;
        }
        
        .orders-table tbody td {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 15px;
            border-bottom: 1px solid #2a2a2a;
        }
        
        .orders-table tbody td::before {
            content: attr(data-label);
            font-weight: 600;
            color: var(--yellow);
            font-size: 12px;
        }
        
        .action-buttons {
            width: 100%;
            justify-content: flex-end;
        }
        
        .empty-orders h3 {
            font-size: 20px;
        }
        
        .empty-icon {
            width: 60px;
            height: 60px;
        }
        
        .empty-icon i {
            font-size: 30px;
        }
    }
    
    @media (max-width: 480px) {
        .action-buttons {
            flex-direction: column;
            width: 100%;
        }
        
        .btn-view, .btn-cancel {
            justify-content: center;
        }
    }
</style>
@endpush