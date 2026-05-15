@extends('layouts.admin')

@section('title', 'User Details')
@section('header', 'User Profile: ' . $user->name)

@section('content')
<div class="user-details-container">
    <div class="row g-4">
        <!-- User Info Card -->
        <div class="col-md-4">
            <div class="profile-card">
                <div class="profile-header">
                    <div class="profile-avatar">
                        <img src="https://ui-avatars.com/api/?background=FFD700&color=000&size=120&name={{ urlencode($user->name) }}" 
                             alt="{{ $user->name }}">
                    </div>
                    <h3 class="profile-name">{{ $user->name }}</h3>
                    <p class="profile-email">{{ $user->email }}</p>
                    <p class="profile-phone">{{ $user->tel ?? 'No phone number' }}</p>
                </div>
                
                <div class="profile-stats">
                    <div class="stat-item">
                        <i class="fas fa-calendar-alt"></i>
                        <div>
                            <span class="stat-label">Member since</span>
                            <span class="stat-value">{{ $user->created_at->format('F d, Y') }}</span>
                        </div>
                    </div>
                    <div class="stat-item">
                        <i class="fas fa-shopping-cart"></i>
                        <div>
                            <span class="stat-label">Total Orders</span>
                            <span class="stat-value">{{ $user->commandes->count() }}</span>
                        </div>
                    </div>
                    <div class="stat-item">
                        <i class="fas fa-star"></i>
                        <div>
                            <span class="stat-label">Total Reviews</span>
                            <span class="stat-value">{{ $user->stars->count() }}</span>
                        </div>
                    </div>
                    <div class="stat-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <div>
                            <span class="stat-label">Location</span>
                            <span class="stat-value">
                                @if($user->commune && $user->wilaya)
                                    {{ $user->commune->name }}, {{ $user->wilaya->name }}
                                @else
                                    Not set
                                @endif
                            </span>
                        </div>
                    </div>
                    <div class="stat-item">
                        <i class="fas fa-shield-alt"></i>
                        <div>
                            <span class="stat-label">Admin Status</span>
                            <span class="stat-value">
                                @if($user->is_admin)
                                    <span class="admin-badge yes">Administrator</span>
                                @else
                                    <span class="admin-badge no">Regular User</span>
                                @endif
                            </span>
                        </div>
                    </div>
                </div>
                
                <div class="profile-actions">
                    <a href="{{ route('admin.users.edit', $user->id) }}" class="btn-edit-profile">
                        <i class="fas fa-edit"></i> Edit Profile
                    </a>
                    @if(!$user->is_admin || $user->id != auth()->id())
                        <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" class="delete-form">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-delete-user" onclick="return confirm('Delete this user? This will delete all their orders and reviews too!')">
                                <i class="fas fa-trash-alt"></i> Delete User
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
        
        <!-- Recent Orders Card -->
        <div class="col-md-8">
            <div class="orders-card">
                <div class="card-header-custom">
                    <h5><i class="fas fa-history"></i> Recent Orders</h5>
                    <a href="{{ route('admin.orders.index', ['search' => $user->email]) }}" class="view-all-link">
                        View All Orders <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
                <div class="card-body-custom">
                    @if($orders->count() > 0)
                        <div class="table-wrapper">
                            <table class="orders-table">
                                <thead>
                                    <tr>
                                        <th>Order #</th>
                                        <th>Product</th>
                                        <th>Quantity</th>
                                        <th>Total</th>
                                        <th>Status</th>
                                        <th>Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($orders as $order)
                                    <tr>
                                        <td data-label="Order #">
                                            <span class="order-id">#{{ $order->id }}</span>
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
                                        <td data-label="Quantity">
                                            <span class="quantity-badge">x{{ $order->Qte }}</span>
                                        </td>
                                        <td data-label="Total">
                                            <span class="total-price">{{ number_format(($order->produit->prix ?? 0) * $order->Qte, 2) }} DA</span>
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
                                        <td data-label="Date">
                                            <span class="order-date">{{ $order->created_at->format('Y-m-d') }}</span>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="pagination-wrapper">
                            {{ $orders->links() }}
                        </div>
                    @else
                        <div class="empty-orders">
                            <i class="fas fa-box-open fa-3x"></i>
                            <p>No orders found for this user.</p>
                        </div>
                    @endif
                </div>
            </div>
            
            <!-- User Reviews Section -->
            <div class="reviews-card mt-4">
                <div class="card-header-custom">
                    <h5><i class="fas fa-star"></i> User Reviews</h5>
                </div>
                <div class="card-body-custom">
                    @if(isset($reviews) && $reviews->count() > 0)
                        <div class="reviews-list">
                            @foreach($reviews as $review)
                                <div class="review-item">
                                    <div class="review-header">
                                        <div class="review-product">
                                            <strong>{{ $review->produit->nom_produit ?? 'N/A' }}</strong>
                                            <div class="review-stars">
                                                @for($i = 1; $i <= 5; $i++)
                                                    <i class="fas fa-star {{ $i <= $review->value ? 'star-active' : 'star-inactive' }}"></i>
                                                @endfor
                                            </div>
                                        </div>
                                        <small class="review-date">{{ $review->created_at->diffForHumans() }}</small>
                                    </div>
                                    @if($review->comment)
                                        <p class="review-comment">{{ $review->comment }}</p>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="empty-reviews">
                            <i class="fas fa-comment fa-3x"></i>
                            <p>No reviews from this user yet.</p>
                        </div>
                    @endif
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
    
    .user-details-container {
        max-width: 1400px;
        margin: 0 auto;
    }
    
    /* Profile Card */
    .profile-card {
        background: var(--dark-gray);
        border-radius: 20px;
        border: 1px solid rgba(255, 215, 0, 0.1);
        overflow: hidden;
    }
    
    .profile-header {
        text-align: center;
        padding: 30px;
        border-bottom: 1px solid rgba(255, 215, 0, 0.1);
    }
    
    .profile-avatar img {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        border: 3px solid var(--yellow);
        margin-bottom: 15px;
    }
    
    .profile-name {
        color: var(--white);
        font-size: 22px;
        font-weight: 700;
        margin-bottom: 5px;
    }
    
    .profile-email {
        color: var(--yellow);
        font-size: 14px;
        margin-bottom: 5px;
    }
    
    .profile-phone {
        color: var(--text-gray);
        font-size: 13px;
    }
    
    .profile-stats {
        padding: 20px;
        border-bottom: 1px solid rgba(255, 215, 0, 0.1);
    }
    
    .stat-item {
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 12px 0;
        border-bottom: 1px solid rgba(255, 255, 255, 0.05);
    }
    
    .stat-item:last-child {
        border-bottom: none;
    }
    
    .stat-item i {
        width: 35px;
        height: 35px;
        background: rgba(255, 215, 0, 0.1);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--yellow);
        font-size: 16px;
    }
    
    .stat-item div {
        flex: 1;
    }
    
    .stat-label {
        display: block;
        color: var(--text-gray);
        font-size: 11px;
        margin-bottom: 2px;
    }
    
    .stat-value {
        display: block;
        color: var(--white);
        font-size: 14px;
        font-weight: 500;
    }
    
    .admin-badge {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
    }
    
    .admin-badge.yes {
        background: rgba(76, 175, 80, 0.2);
        color: var(--success);
    }
    
    .admin-badge.no {
        background: rgba(158, 158, 158, 0.2);
        color: #9E9E9E;
    }
    
    .profile-actions {
        padding: 20px;
        display: flex;
        flex-direction: column;
        gap: 10px;
    }
    
    .btn-edit-profile {
        background: linear-gradient(135deg, var(--yellow), var(--orange));
        color: var(--black);
        padding: 12px;
        border-radius: 10px;
        text-decoration: none;
        font-size: 14px;
        font-weight: 600;
        text-align: center;
        transition: all 0.2s;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }
    
    .btn-edit-profile:hover {
        opacity: 0.9;
        transform: translateY(-2px);
        color: var(--black);
    }
    
    .btn-delete-user {
        background: rgba(244, 67, 54, 0.2);
        border: 1px solid var(--danger);
        color: var(--danger);
        padding: 12px;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        width: 100%;
    }
    
    .btn-delete-user:hover {
        background: var(--danger);
        color: white;
    }
    
    .delete-form {
        width: 100%;
    }
    
    /* Orders Card */
    .orders-card, .reviews-card {
        background: var(--dark-gray);
        border-radius: 20px;
        border: 1px solid rgba(255, 215, 0, 0.1);
        overflow: hidden;
    }
    
    .card-header-custom {
        padding: 18px 20px;
        border-bottom: 1px solid rgba(255, 215, 0, 0.1);
        background: rgba(255, 215, 0, 0.03);
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
    }
    
    .card-header-custom h5 {
        color: var(--yellow);
        font-size: 16px;
        font-weight: 700;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .view-all-link {
        color: var(--yellow);
        text-decoration: none;
        font-size: 13px;
        transition: opacity 0.2s;
    }
    
    .view-all-link:hover {
        opacity: 0.8;
        color: var(--yellow);
    }
    
    .card-body-custom {
        padding: 20px;
    }
    
    /* Orders Table */
    .table-wrapper {
        overflow-x: auto;
    }
    
    .orders-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 600px;
    }
    
    .orders-table thead th {
        padding: 12px;
        text-align: left;
        color: var(--yellow);
        font-size: 12px;
        font-weight: 600;
        border-bottom: 1px solid rgba(255, 215, 0, 0.2);
    }
    
    .orders-table tbody td {
        padding: 12px;
        color: var(--white);
        font-size: 13px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.05);
    }
    
    .order-id {
        color: var(--yellow);
        font-weight: 600;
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
    
    .order-date {
        color: var(--text-gray);
        font-size: 12px;
    }
    
    /* Reviews */
    .reviews-list {
        display: flex;
        flex-direction: column;
        gap: 15px;
    }
    
    .review-item {
        padding: 15px;
        background: rgba(255, 215, 0, 0.03);
        border-radius: 12px;
        border: 1px solid rgba(255, 215, 0, 0.1);
    }
    
    .review-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 10px;
    }
    
    .review-product strong {
        color: var(--white);
        font-size: 14px;
    }
    
    .review-stars {
        margin-top: 5px;
    }
    
    .review-stars i {
        font-size: 12px;
    }
    
    .star-active {
        color: var(--yellow);
    }
    
    .star-inactive {
        color: #444;
    }
    
    .review-date {
        color: var(--text-gray);
        font-size: 11px;
    }
    
    .review-comment {
        color: var(--text-gray);
        font-size: 13px;
        line-height: 1.5;
        margin: 0;
    }
    
    /* Empty States */
    .empty-orders, .empty-reviews {
        text-align: center;
        padding: 40px;
    }
    
    .empty-orders i, .empty-reviews i {
        color: var(--text-gray);
        margin-bottom: 10px;
    }
    
    .empty-orders p, .empty-reviews p {
        color: var(--text-gray);
        margin: 0;
    }
    
    /* Pagination */
    .pagination-wrapper {
        margin-top: 20px;
        display: flex;
        justify-content: center;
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
    @media (max-width: 768px) {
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
        
        .card-header-custom {
            flex-direction: column;
            align-items: flex-start;
        }
    }
</style>
@endsection