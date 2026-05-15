@extends('layouts.admin')

@section('title', 'Order Details')
@section('header', 'Order #' . str_pad($order->id, 6, '0', STR_PAD_LEFT))

@section('content')
<div class="order-details-container">
    <div class="row g-4">
        <!-- Main Content -->
        <div class="col-lg-8">
            <!-- Order Info Card -->
            <div class="info-card">
                <div class="card-header-custom">
                    <h5><i class="fas fa-info-circle"></i> Order Information</h5>
                </div>
                <div class="card-body-custom">
                    <div class="info-grid">
                        <div class="info-item">
                            <span class="info-label">Order Date</span>
                            <span class="info-value">{{ $order->created_at->format('F d, Y H:i:s') }}</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Last Updated</span>
                            <span class="info-value">{{ $order->updated_at->format('F d, Y H:i:s') }}</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Status Update Card -->
            <div class="status-card">
                <div class="card-header-custom">
                    <h5><i class="fas fa-tasks"></i> Update Status</h5>
                </div>
                <div class="card-body-custom">
                    <div class="status-grid">
                        <div class="status-item">
                            <label class="status-label">Order Status</label>
                            <form action="{{ route('admin.orders.update-status', $order->id) }}" method="POST" class="status-form">
                                @csrf
                                @method('PUT')
                                <div class="status-select-wrapper">
                                    <select name="status" class="status-select">
                                        <option value="0" {{ $order->etat == 0 ? 'selected' : '' }}>Pending</option>
                                        <option value="1" {{ $order->etat == 1 ? 'selected' : '' }}>Processing</option>
                                        <option value="2" {{ $order->etat == 2 ? 'selected' : '' }}>Completed</option>
                                        <option value="3" {{ $order->etat == 3 ? 'selected' : '' }}>Cancelled</option>
                                    </select>
                                    <button type="submit" class="update-btn">
                                        <i class="fas fa-save"></i> Update
                                    </button>
                                </div>
                            </form>
                        </div>
                        <div class="status-item">
                            <label class="status-label">Delivery Status</label>
                            <form action="{{ route('admin.orders.update-delivery', $order->id) }}" method="POST" class="status-form">
                                @csrf
                                @method('PUT')
                                <div class="status-select-wrapper">
                                    <select name="delivery_status" class="status-select">
                                        <option value="0" {{ $order->etat_de_livraison == 0 ? 'selected' : '' }}>Pending</option>
                                        <option value="1" {{ $order->etat_de_livraison == 1 ? 'selected' : '' }}>Shipped</option>
                                        <option value="2" {{ $order->etat_de_livraison == 2 ? 'selected' : '' }}>Delivered</option>
                                        <option value="3" {{ $order->etat_de_livraison == 3 ? 'selected' : '' }}>Returned</option>
                                    </select>
                                    <button type="submit" class="update-btn">
                                        <i class="fas fa-save"></i> Update
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                    
                    <div class="info-badges">
                        <div class="badge-item">
                            <span class="badge-label">Delivery Type</span>
                            <span class="badge-value delivery-badge">{{ ucfirst($order->type_de_livraison ?? 'Pickup') }}</span>
                        </div>
                        <div class="badge-item">
                            <span class="badge-label">Payment Status</span>
                            <span class="badge-value payment-badge">Paid</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Order Items Card -->
            <div class="items-card">
                <div class="card-header-custom">
                    <h5><i class="fas fa-box"></i> Order Items</h5>
                </div>
                <div class="card-body-custom">
                    <div class="table-wrapper">
                        <table class="items-table">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Price</th>
                                    <th>Quantity</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td data-label="Product">
                                        <div class="product-cell">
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
                                    <td data-label="Price">
                                        <span class="price">{{ number_format($order->produit->prix ?? 0, 2) }} DA</span>
                                    </td>
                                    <td data-label="Quantity">
                                        <span class="quantity">x{{ $order->Qte }}</span>
                                    </td>
                                    <td data-label="Subtotal">
                                        <span class="subtotal">{{ number_format(($order->produit->prix ?? 0) * $order->Qte, 2) }} DA</span>
                                    </td>
                                </tr>
                            </tbody>
                            <tfoot>
                                <tr class="total-row">
                                    <td colspan="3" class="text-right"><strong>Total</strong></td>
                                    <td><strong class="grand-total">{{ number_format(($order->produit->prix ?? 0) * $order->Qte, 2) }} DA</strong></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
            
            <!-- Info Alert -->
            @if($order->etat != 3 && $order->etat != 2)
                <div class="info-alert">
                    <i class="fas fa-info-circle"></i> 
                    Order can be updated while it's pending or processing.
                </div>
            @endif
        </div>
        
        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Customer Information -->
            <div class="customer-card">
                <div class="card-header-custom">
                    <h5><i class="fas fa-user"></i> Customer Information</h5>
                </div>
                <div class="card-body-custom">
                    <div class="customer-details">
                        <div class="detail-row">
                            <i class="fas fa-user"></i>
                            <div>
                                <span class="detail-label">Name</span>
                                <span class="detail-value">{{ $order->user->name ?? 'N/A' }}</span>
                            </div>
                        </div>
                        <div class="detail-row">
                            <i class="fas fa-envelope"></i>
                            <div>
                                <span class="detail-label">Email</span>
                                <span class="detail-value">{{ $order->user->email ?? 'N/A' }}</span>
                            </div>
                        </div>
                        <div class="detail-row">
                            <i class="fas fa-phone"></i>
                            <div>
                                <span class="detail-label">Phone</span>
                                <span class="detail-value">{{ $order->user->tel ?? 'N/A' }}</span>
                            </div>
                        </div>
                        @if($order->user->wilaya && $order->user->commune)
                            <div class="detail-row">
                                <i class="fas fa-map-marker-alt"></i>
                                <div>
                                    <span class="detail-label">Location</span>
                                    <span class="detail-value">{{ $order->user->commune->name }}, {{ $order->user->wilaya->name }}</span>
                                </div>
                            </div>
                        @endif
                    </div>
                    <div class="customer-stats">
                        <div class="stat">
                            <span class="stat-number">{{ $userOrders->count() }}</span>
                            <span class="stat-label">Total Orders</span>
                        </div>
                    </div>
                    <a href="{{ route('admin.users.show', $order->user_id) }}" class="view-profile-btn">
                        <i class="fas fa-external-link-alt"></i> View Customer Profile
                    </a>
                </div>
            </div>
            
            <!-- Order History -->
            <div class="history-card">
                <div class="card-header-custom">
                    <h5><i class="fas fa-history"></i> Order History</h5>
                </div>
                <div class="card-body-custom history-list">
                    @forelse($userOrders as $userOrder)
                        <div class="history-item">
                            <div class="history-header">
                                <span class="history-order">#{{ str_pad($userOrder->id, 6, '0', STR_PAD_LEFT) }}</span>
                                <span class="history-status">
                                    @if($userOrder->etat == 0)
                                        <span class="badge-pending">Pending</span>
                                    @elseif($userOrder->etat == 1)
                                        <span class="badge-processing">Processing</span>
                                    @elseif($userOrder->etat == 2)
                                        <span class="badge-completed">Completed</span>
                                    @else
                                        <span class="badge-cancelled">Cancelled</span>
                                    @endif
                                </span>
                            </div>
                            <div class="history-details">
                                <small>{{ $userOrder->created_at->format('Y-m-d') }}</small>
                                <small>{{ $userOrder->produit->nom_produit ?? 'N/A' }} x {{ $userOrder->Qte }}</small>
                            </div>
                        </div>
                    @empty
                        <div class="empty-history">
                            <i class="fas fa-inbox"></i>
                            <p>No other orders</p>
                        </div>
                    @endforelse
                </div>
            </div>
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
    
    .order-details-container {
        max-width: 1400px;
        margin: 0 auto;
    }
    
    /* Cards */
    .info-card, .status-card, .items-card, .customer-card, .history-card {
        background: var(--dark-gray);
        border-radius: 16px;
        border: 1px solid rgba(255, 215, 0, 0.1);
        overflow: hidden;
        margin-bottom: 20px;
    }
    
    .card-header-custom {
        padding: 15px 20px;
        border-bottom: 1px solid rgba(255, 215, 0, 0.1);
        background: rgba(255, 215, 0, 0.03);
    }
    
    .card-header-custom h5 {
        color: var(--yellow);
        font-size: 15px;
        font-weight: 700;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .card-body-custom {
        padding: 20px;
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
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .info-value {
        color: var(--white);
        font-size: 14px;
        font-weight: 500;
    }
    
    /* Status Grid */
    .status-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
        margin-bottom: 20px;
    }
    
    .status-item {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }
    
    .status-label {
        color: var(--text-gray);
        font-size: 12px;
        font-weight: 500;
    }
    
    .status-select-wrapper {
        display: flex;
        gap: 10px;
        align-items: center;
    }
    
    .status-select {
        flex: 1;
        padding: 8px 12px;
        background: var(--black);
        border: 1px solid #333;
        border-radius: 8px;
        color: var(--white);
        font-size: 13px;
    }
    
    .status-select:focus {
        outline: none;
        border-color: var(--yellow);
    }
    
    .update-btn {
        background: linear-gradient(135deg, var(--yellow), var(--orange));
        color: var(--black);
        border: none;
        padding: 8px 16px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }
    
    .update-btn:hover {
        opacity: 0.9;
    }
    
    /* Info Badges */
    .info-badges {
        display: flex;
        gap: 20px;
        padding-top: 15px;
        border-top: 1px solid rgba(255, 255, 255, 0.05);
    }
    
    .badge-item {
        display: flex;
        flex-direction: column;
        gap: 5px;
    }
    
    .badge-label {
        color: var(--text-gray);
        font-size: 11px;
    }
    
    .badge-value {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }
    
    .delivery-badge {
        background: rgba(33, 150, 243, 0.2);
        color: var(--info);
    }
    
    .payment-badge {
        background: rgba(76, 175, 80, 0.2);
        color: var(--success);
    }
    
    /* Items Table */
    .table-wrapper {
        overflow-x: auto;
    }
    
    .items-table {
        width: 100%;
        border-collapse: collapse;
    }
    
    .items-table thead th {
        padding: 12px;
        text-align: left;
        color: var(--yellow);
        font-size: 12px;
        font-weight: 600;
        border-bottom: 1px solid rgba(255, 215, 0, 0.2);
    }
    
    .items-table tbody td {
        padding: 12px;
        color: var(--white);
        font-size: 13px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.05);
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
    
    .price, .subtotal {
        color: var(--yellow);
        font-weight: 500;
    }
    
    .quantity {
        color: var(--white);
    }
    
    .total-row {
        background: rgba(255, 215, 0, 0.05);
    }
    
    .total-row td {
        padding: 12px;
        font-weight: 600;
    }
    
    .grand-total {
        color: var(--yellow);
        font-size: 16px;
    }
    
    .text-right {
        text-align: right;
    }
    
    /* Info Alert */
    .info-alert {
        background: rgba(33, 150, 243, 0.1);
        border: 1px solid var(--info);
        color: var(--info);
        padding: 12px 15px;
        border-radius: 10px;
        font-size: 13px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    /* Customer Details */
    .customer-details {
        margin-bottom: 20px;
    }
    
    .detail-row {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 10px 0;
        border-bottom: 1px solid rgba(255, 255, 255, 0.05);
    }
    
    .detail-row i {
        width: 30px;
        color: var(--yellow);
    }
    
    .detail-row div {
        flex: 1;
        display: flex;
        flex-direction: column;
        gap: 2px;
    }
    
    .detail-label {
        color: var(--text-gray);
        font-size: 10px;
        text-transform: uppercase;
    }
    
    .detail-value {
        color: var(--white);
        font-size: 13px;
        font-weight: 500;
    }
    
    .customer-stats {
        text-align: center;
        padding: 15px;
        background: rgba(255, 215, 0, 0.05);
        border-radius: 10px;
        margin: 15px 0;
    }
    
    .stat-number {
        display: block;
        font-size: 28px;
        font-weight: 800;
        color: var(--yellow);
    }
    
    .stat-label {
        font-size: 12px;
        color: var(--text-gray);
    }
    
    .view-profile-btn {
        display: block;
        text-align: center;
        background: transparent;
        border: 1px solid var(--yellow);
        color: var(--yellow);
        padding: 10px;
        border-radius: 8px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 500;
        transition: all 0.2s;
    }
    
    .view-profile-btn:hover {
        background: var(--yellow);
        color: var(--black);
    }
    
    /* Order History */
    .history-list {
        max-height: 350px;
        overflow-y: auto;
    }
    
    .history-item {
        padding: 12px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.05);
    }
    
    .history-item:last-child {
        border-bottom: none;
    }
    
    .history-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 8px;
    }
    
    .history-order {
        color: var(--yellow);
        font-weight: 600;
        font-size: 13px;
    }
    
    .history-details {
        display: flex;
        justify-content: space-between;
        color: var(--text-gray);
        font-size: 11px;
    }
    
    .badge-pending, .badge-processing, .badge-completed, .badge-cancelled {
        padding: 2px 8px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 600;
    }
    
    .badge-pending {
        background: rgba(255, 152, 0, 0.2);
        color: var(--warning);
    }
    
    .badge-processing {
        background: rgba(33, 150, 243, 0.2);
        color: var(--info);
    }
    
    .badge-completed {
        background: rgba(76, 175, 80, 0.2);
        color: var(--success);
    }
    
    .badge-cancelled {
        background: rgba(244, 67, 54, 0.2);
        color: var(--danger);
    }
    
    .empty-history {
        text-align: center;
        padding: 30px;
    }
    
    .empty-history i {
        font-size: 40px;
        color: var(--text-gray);
        margin-bottom: 10px;
    }
    
    .empty-history p {
        color: var(--text-gray);
    }
    
    /* Responsive */
    @media (max-width: 992px) {
        .status-grid {
            grid-template-columns: 1fr;
        }
        
        .info-grid {
            grid-template-columns: 1fr;
            gap: 15px;
        }
    }
    
    @media (max-width: 768px) {
        .items-table thead {
            display: none;
        }
        
        .items-table tbody tr {
            display: block;
            margin-bottom: 15px;
            border: 1px solid rgba(255, 215, 0, 0.1);
            border-radius: 12px;
            overflow: hidden;
        }
        
        .items-table tbody td {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 12px;
        }
        
        .items-table tbody td::before {
            content: attr(data-label);
            font-weight: 600;
            color: var(--yellow);
            font-size: 11px;
        }
        
        .status-select-wrapper {
            flex-direction: column;
        }
        
        .update-btn {
            width: 100%;
            justify-content: center;
        }
        
        .info-badges {
            flex-direction: column;
            gap: 10px;
        }
    }
</style>
@endsection