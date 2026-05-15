@extends('layouts.app')

@section('title', 'Order #' . $order->id)

@section('content')
<div class="order-details-container">
    <div class="order-header">
        <h2>Order Details</h2>
        <div class="header-line"></div>
    </div>
    
    <div class="order-content">
        <div class="order-main">
            <!-- Order Info Card -->
            <div class="info-card">
                <h4>Order Information</h4>
                <div class="info-grid">
                    <div class="info-item">
                        <span class="info-label">Order ID</span>
                        <span class="info-value order-id">#{{ $order->id }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Order Date</span>
                        <span class="info-value">{{ $order->created_at->format('F d, Y H:i') }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Order Status</span>
                        <div class="info-value">
                            @if($order->etat == 0)
                                <span class="status-badge status-pending">Pending</span>
                            @elseif($order->etat == 1)
                                <span class="status-badge status-processing">Processing</span>
                            @elseif($order->etat == 2)
                                <span class="status-badge status-completed">Completed</span>
                            @else
                                <span class="status-badge status-cancelled">Cancelled</span>
                            @endif
                        </div>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Delivery Status</span>
                        <div class="info-value">
                            @if($order->etat_de_livraison == 0)
                                <span class="delivery-badge delivery-pending">Pending</span>
                            @elseif($order->etat_de_livraison == 1)
                                <span class="delivery-badge delivery-shipped">Shipped</span>
                            @elseif($order->etat_de_livraison == 2)
                                <span class="delivery-badge delivery-delivered">Delivered</span>
                            @else
                                <span class="delivery-badge delivery-returned">Returned</span>
                            @endif
                        </div>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Delivery Type</span>
                        <span class="info-value">{{ ucfirst($order->type_de_livraison ?? 'Pickup') }}</span>
                    </div>
                </div>
            </div>
            
            <!-- Order Items Card -->
            <div class="items-card">
                <h4>Order Items</h4>
                <div class="items-table-wrapper">
                    <table class="items-table">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td data-label="Product">
                                    <div class="product-cell">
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
                                <td data-label="Price">
                                    <span class="price">{{ number_format($order->produit->prix ?? 0, 2) }} DA</span>
                                </td>
                                <td data-label="Quantity">
                                    <span class="quantity">x{{ $order->Qte }}</span>
                                </td>
                                <td data-label="Total">
                                    <span class="total">{{ number_format(($order->produit->prix ?? 0) * $order->Qte, 2) }} DA</span>
                                </td>
                            </tr>
                        </tbody>
                        <tfoot>
                            <tr class="grand-total">
                                <td colspan="3" class="text-right"><strong>Grand Total</strong></td>
                                <td><strong>{{ number_format(($order->produit->prix ?? 0) * $order->Qte, 2) }} DA</strong></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
            
            <!-- Cancel Order Button -->
            @if(in_array($order->etat, [0, 1]))
                <div class="cancel-section">
                    <form action="{{ route('orders.cancel', $order->id) }}" method="POST">
                        @csrf
                        @method('POST')
                        <button type="submit" class="cancel-order-btn" onclick="return confirm('Are you sure you want to cancel this order? This action cannot be undone.')">
                            <i class="fas fa-ban"></i> Cancel Order
                        </button>
                    </form>
                    <p class="cancel-note">⚠️ Only pending or processing orders can be cancelled.</p>
                </div>
            @endif
        </div>
        
        <!-- Sidebar -->
        <div class="order-sidebar">
            <!-- Customer Info Card -->
            <div class="customer-card">
                <h5>Customer Information</h5>
                <div class="customer-info">
                    <div class="customer-detail">
                        <i class="fas fa-user"></i>
                        <div>
                            <span class="detail-label">Name</span>
                            <span class="detail-value">{{ $order->user->name ?? 'N/A' }}</span>
                        </div>
                    </div>
                    <div class="customer-detail">
                        <i class="fas fa-envelope"></i>
                        <div>
                            <span class="detail-label">Email</span>
                            <span class="detail-value">{{ $order->user->email ?? 'N/A' }}</span>
                        </div>
                    </div>
                    <div class="customer-detail">
                        <i class="fas fa-phone"></i>
                        <div>
                            <span class="detail-label">Phone</span>
                            <span class="detail-value">{{ $order->user->tel ?? 'N/A' }}</span>
                        </div>
                    </div>
                    @if($order->user->wilaya && $order->user->commune)
                    <div class="customer-detail">
                        <i class="fas fa-map-marker-alt"></i>
                        <div>
                            <span class="detail-label">Location</span>
                            <span class="detail-value">{{ $order->user->commune->name }}, {{ $order->user->wilaya->name }}</span>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
            
            <!-- Order Summary Card -->
            <div class="summary-card">
                <h5>Order Summary</h5>
                <div class="summary-item">
                    <span>Subtotal</span>
                    <span>{{ number_format(($order->produit->prix ?? 0) * $order->Qte, 2) }} DA</span>
                </div>
                <div class="summary-item">
                    <span>Delivery Fee</span>
                    <span>{{ $order->type_de_livraison == 'delivery' ? '500 DA' : 'Free' }}</span>
                </div>
                <div class="summary-divider"></div>
                <div class="summary-item total">
                    <span><strong>Total</strong></span>
                    <span><strong class="total-amount">{{ number_format(($order->produit->prix ?? 0) * $order->Qte + ($order->type_de_livraison == 'delivery' ? 500 : 0), 2) }} DA</strong></span>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Back Button -->
    <div class="back-button-container">
        <a href="{{ route('orders.index') }}" class="back-btn">
            <i class="fas fa-arrow-left"></i> Back to My Orders
        </a>
    </div>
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
    
    .order-details-container {
        max-width: 1400px;
        margin: 0 auto;
    }
    
    /* Header */
    .order-header {
        margin-bottom: 30px;
    }
    
    .order-header h2 {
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
    
    /* Content Layout */
    .order-content {
        display: grid;
        grid-template-columns: 1fr 350px;
        gap: 25px;
    }
    
    /* Cards Common Styles */
    .info-card, .items-card, .customer-card, .summary-card {
        background: var(--dark-gray);
        border-radius: 16px;
        padding: 24px;
        margin-bottom: 25px;
    }
    
    .info-card h4, .items-card h4, .customer-card h5, .summary-card h5 {
        color: var(--yellow);
        font-size: 18px;
        font-weight: 700;
        margin-bottom: 20px;
        padding-bottom: 10px;
        border-bottom: 2px solid rgba(255, 215, 0, 0.2);
    }
    
    /* Info Grid */
    .info-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
    }
    
    .info-item {
        display: flex;
        flex-direction: column;
        gap: 5px;
    }
    
    .info-label {
        color: var(--text-gray);
        font-size: 12px;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    
    .info-value {
        color: var(--white);
        font-size: 15px;
        font-weight: 500;
    }
    
    .order-id {
        color: var(--yellow);
        font-weight: 700;
    }
    
    /* Status Badges */
    .status-badge, .delivery-badge {
        display: inline-block;
        padding: 4px 12px;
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
    
    /* Items Table */
    .items-table-wrapper {
        overflow-x: auto;
    }
    
    .items-table {
        width: 100%;
        border-collapse: collapse;
    }
    
    .items-table thead th {
        text-align: left;
        padding: 12px;
        color: var(--text-gray);
        font-weight: 600;
        font-size: 13px;
        border-bottom: 1px solid #333;
    }
    
    .items-table tbody td {
        padding: 16px 12px;
        border-bottom: 1px solid #2a2a2a;
        color: var(--white);
    }
    
    .product-cell {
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
    
    .price, .total {
        color: var(--yellow);
        font-weight: 600;
    }
    
    .quantity {
        color: var(--white);
    }
    
    .items-table tfoot td {
        padding: 16px 12px;
    }
    
    .grand-total {
        background: rgba(255, 215, 0, 0.05);
    }
    
    .grand-total td {
        font-size: 16px;
        font-weight: 700;
        color: var(--yellow);
    }
    
    .text-right {
        text-align: right;
    }
    
    /* Cancel Section */
    .cancel-section {
        background: var(--dark-gray);
        border-radius: 16px;
        padding: 24px;
        text-align: center;
        margin-top: 0;
    }
    
    .cancel-order-btn {
        background: rgba(244, 67, 54, 0.2);
        border: 2px solid #f44336;
        color: #f44336;
        padding: 12px 30px;
        border-radius: 8px;
        font-size: 16px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.2s;
    }
    
    .cancel-order-btn:hover {
        background: #f44336;
        color: var(--white);
    }
    
    .cancel-note {
        color: var(--text-gray);
        font-size: 12px;
        margin-top: 12px;
    }
    
    /* Customer Card */
    .customer-info {
        display: flex;
        flex-direction: column;
        gap: 15px;
    }
    
    .customer-detail {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    
    .customer-detail i {
        width: 35px;
        height: 35px;
        background: rgba(255, 215, 0, 0.1);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--yellow);
        font-size: 14px;
    }
    
    .customer-detail div {
        flex: 1;
        display: flex;
        flex-direction: column;
        gap: 3px;
    }
    
    .detail-label {
        color: var(--text-gray);
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    
    .detail-value {
        color: var(--white);
        font-size: 14px;
        font-weight: 500;
    }
    
    /* Summary Card */
    .summary-item {
        display: flex;
        justify-content: space-between;
        margin-bottom: 12px;
        color: var(--text-gray);
    }
    
    .summary-divider {
        height: 1px;
        background: #333;
        margin: 15px 0;
    }
    
    .summary-item.total {
        color: var(--white);
        font-size: 18px;
    }
    
    .total-amount {
        color: var(--yellow);
        font-size: 20px;
    }
    
    /* Back Button */
    .back-button-container {
        margin-top: 30px;
    }
    
    .back-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: transparent;
        border: 1px solid var(--yellow);
        color: var(--yellow);
        padding: 10px 20px;
        border-radius: 8px;
        text-decoration: none;
        font-size: 14px;
        font-weight: 500;
        transition: all 0.2s;
    }
    
    .back-btn:hover {
        background: var(--yellow);
        color: var(--black);
        text-decoration: none;
    }
    
    /* Responsive */
    @media (max-width: 992px) {
        .order-content {
            grid-template-columns: 1fr;
        }
        
        .order-sidebar {
            order: -1;
        }
    }
    
    @media (max-width: 768px) {
        .info-grid {
            grid-template-columns: 1fr;
            gap: 15px;
        }
        
        .info-card, .items-card, .customer-card, .summary-card {
            padding: 18px;
        }
        
        .order-header h2 {
            font-size: 24px;
        }
        
        .items-table thead {
            display: none;
        }
        
        .items-table tbody tr {
            display: block;
            margin-bottom: 15px;
            border: 1px solid #333;
            border-radius: 12px;
            overflow: hidden;
        }
        
        .items-table tbody td {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 15px;
            border-bottom: 1px solid #2a2a2a;
        }
        
        .items-table tbody td::before {
            content: attr(data-label);
            font-weight: 600;
            color: var(--yellow);
            font-size: 12px;
        }
        
        .product-cell {
            width: 100%;
        }
        
        .grand-total td {
            display: flex;
            justify-content: space-between;
        }
    }
</style>
@endpush