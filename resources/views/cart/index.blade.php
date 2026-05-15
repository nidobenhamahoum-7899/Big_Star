@extends('layouts.app')

@section('title', 'Shopping Cart')

@section('content')
<div class="cart-container">
    <div class="cart-header">
        <h2>Shopping Cart</h2>
        <div class="header-line"></div>
    </div>
    
    @if(count($cartItems) > 0)
        <div class="cart-content">
            <div class="cart-items">
                <div class="cart-table-wrapper">
                    <table class="cart-table">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th>Subtotal</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($cartItems as $item)
                            <tr>
                                <td data-label="Product">
                                    <div class="product-cell">
                                        @if($item['product']->images->first())
                                            <img src="{{ asset('storage/' . $item['product']->images->first()->image_path) }}" 
                                                 alt="{{ $item['product']->nom_produit }}" class="product-thumb">
                                        @else
                                            <div class="product-thumb-placeholder">
                                                <i class="fas fa-image"></i>
                                            </div>
                                        @endif
                                        <div class="product-details">
                                            <h6>{{ $item['product']->nom_produit }}</h6>
                                            <span class="stock-text @if($item['product']->nb_rest < 5) low-stock @endif">
                                                Stock: {{ $item['product']->nb_rest }}
                                            </span>
                                        </div>
                                    </div>
                                </td>
                                <td data-label="Price">
                                    <span class="price">{{ number_format($item['product']->prix, 2) }} DA</span>
                                </td>
                                <td data-label="Quantity">
                                    <form action="{{ route('cart.update', $item['product']->id) }}" method="POST" class="quantity-form">
                                        @csrf
                                        @method('PATCH')
                                        <input type="number" name="quantity" value="{{ $item['quantity'] }}" 
                                               min="1" max="{{ $item['product']->nb_rest }}" 
                                               class="quantity-input"
                                               data-product-id="{{ $item['product']->id }}">
                                    </form>
                                </td>
                                <td data-label="Subtotal">
                                    <span class="subtotal">{{ number_format($item['subtotal'], 2) }} DA</span>
                                </td>
                                <td data-label="Action">
                                    <form action="{{ route('cart.remove', $item['product']->id) }}" method="POST" class="remove-form">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="remove-btn" onclick="return confirm('Remove this item from cart?')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                <div class="cart-actions">
                    <form action="{{ route('cart.clear') }}" method="POST" class="clear-form">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="clear-cart-btn" onclick="return confirm('Clear entire cart? This action cannot be undone.')">
                            <i class="fas fa-trash-alt"></i> Clear Cart
                        </button>
                    </form>
                    <a href="{{ route('products.index') }}" class="continue-shopping">
                        <i class="fas fa-arrow-left"></i> Continue Shopping
                    </a>
                </div>
            </div>
            
            <div class="cart-summary">
                <h4>Order Summary</h4>
                <div class="summary-details">
                    <div class="summary-row">
                        <span>Subtotal</span>
                        <span>{{ number_format($total, 2) }} DA</span>
                    </div>
                    <div class="summary-row">
                        <span>Delivery Fee</span>
                        <span>Calculated at checkout</span>
                    </div>
                    <div class="summary-divider"></div>
                    <div class="summary-row total">
                        <span><strong>Total</strong></span>
                        <span><strong class="total-amount">{{ number_format($total, 2) }} DA</strong></span>
                    </div>
                </div>
                <a href="{{ route('checkout.index') }}" class="checkout-btn">
                    <i class="fas fa-credit-card"></i> Proceed to Checkout
                </a>
            </div>
        </div>
    @else
        <div class="empty-cart">
            <div class="empty-icon">
                <i class="fas fa-shopping-cart"></i>
            </div>
            <h3>Your Cart is Empty</h3>
            <p>Looks like you haven't added any items to your cart yet.</p>
            <a href="{{ route('products.index') }}" class="shop-now-btn">
                <i class="fas fa-shopping-bag"></i> Start Shopping
            </a>
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
    // Auto-submit quantity change
    $('.quantity-input').on('change', function() {
        var form = $(this).closest('form');
        var quantity = $(this).val();
        var max = parseInt($(this).attr('max'));
        
        if (quantity < 1) {
            $(this).val(1);
            alert('Quantity cannot be less than 1');
            return false;
        }
        
        if (quantity > max) {
            $(this).val(max);
            alert('Not enough stock available. Maximum quantity is ' + max);
            return false;
        }
        
        form.submit();
    });
    
    // Add loading effect on form submit
    $('.quantity-form').on('submit', function() {
        var btn = $(this).find('.quantity-input');
        btn.css('opacity', '0.5');
    });
    
    $('.remove-btn, .clear-cart-btn').on('click', function() {
        $(this).html('<i class="fas fa-spinner fa-spin"></i>');
    });
</script>
@endpush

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
    
    .cart-container {
        max-width: 1400px;
        margin: 0 auto;
    }
    
    /* Header */
    .cart-header {
        margin-bottom: 30px;
    }
    
    .cart-header h2 {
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
    
    /* Cart Content Layout */
    .cart-content {
        display: grid;
        grid-template-columns: 1fr 380px;
        gap: 25px;
    }
    
    /* Cart Items Table */
    .cart-items {
        background: var(--dark-gray);
        border-radius: 16px;
        overflow: hidden;
    }
    
    .cart-table-wrapper {
        overflow-x: auto;
    }
    
    .cart-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 600px;
    }
    
    .cart-table thead th {
        padding: 16px 20px;
        text-align: left;
        color: var(--yellow);
        font-weight: 600;
        font-size: 14px;
        border-bottom: 2px solid #333;
        background: var(--dark-gray);
    }
    
    .cart-table tbody tr {
        border-bottom: 1px solid #2a2a2a;
        transition: background 0.2s;
    }
    
    .cart-table tbody tr:hover {
        background: rgba(255, 215, 0, 0.03);
    }
    
    .cart-table tbody td {
        padding: 16px 20px;
        color: var(--white);
        font-size: 14px;
        vertical-align: middle;
    }
    
    /* Product Cell */
    .product-cell {
        display: flex;
        align-items: center;
        gap: 15px;
    }
    
    .product-thumb {
        width: 60px;
        height: 60px;
        object-fit: cover;
        border-radius: 8px;
    }
    
    .product-thumb-placeholder {
        width: 60px;
        height: 60px;
        background: var(--black);
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--text-gray);
    }
    
    .product-details h6 {
        color: var(--white);
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 4px;
    }
    
    .stock-text {
        font-size: 12px;
        color: #4CAF50;
    }
    
    .stock-text.low-stock {
        color: #FF9800;
    }
    
    /* Price */
    .price {
        color: var(--yellow);
        font-weight: 600;
        font-size: 15px;
    }
    
    /* Quantity Input */
    .quantity-form {
        display: inline-block;
    }
    
    .quantity-input {
        width: 80px;
        padding: 8px 10px;
        background: var(--black);
        border: 1px solid #333;
        border-radius: 6px;
        color: var(--white);
        font-size: 14px;
        text-align: center;
    }
    
    .quantity-input:focus {
        outline: none;
        border-color: var(--yellow);
    }
    
    /* Subtotal */
    .subtotal {
        color: var(--white);
        font-weight: 600;
        font-size: 15px;
    }
    
    /* Remove Button */
    .remove-btn {
        background: rgba(244, 67, 54, 0.2);
        border: 1px solid #f44336;
        color: #f44336;
        width: 32px;
        height: 32px;
        border-radius: 6px;
        cursor: pointer;
        transition: all 0.2s;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .remove-btn:hover {
        background: #f44336;
        color: var(--white);
    }
    
    /* Cart Actions */
    .cart-actions {
        padding: 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        border-top: 1px solid #2a2a2a;
    }
    
    .clear-cart-btn {
        background: rgba(255, 152, 0, 0.2);
        border: 1px solid #FF9800;
        color: #FF9800;
        padding: 10px 20px;
        border-radius: 6px;
        font-size: 14px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.2s;
    }
    
    .clear-cart-btn:hover {
        background: #FF9800;
        color: var(--black);
    }
    
    .continue-shopping {
        color: var(--yellow);
        text-decoration: none;
        font-size: 14px;
        font-weight: 500;
        transition: opacity 0.2s;
    }
    
    .continue-shopping:hover {
        opacity: 0.8;
        color: var(--yellow);
        text-decoration: none;
    }
    
    /* Cart Summary */
    .cart-summary {
        background: var(--dark-gray);
        border-radius: 16px;
        padding: 24px;
        height: fit-content;
        position: sticky;
        top: 90px;
    }
    
    .cart-summary h4 {
        color: var(--yellow);
        font-size: 18px;
        font-weight: 700;
        margin-bottom: 20px;
        padding-bottom: 10px;
        border-bottom: 2px solid rgba(255, 215, 0, 0.2);
    }
    
    .summary-details {
        margin-bottom: 25px;
    }
    
    .summary-row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 12px;
        color: var(--text-gray);
        font-size: 14px;
    }
    
    .summary-divider {
        height: 1px;
        background: #333;
        margin: 15px 0;
    }
    
    .summary-row.total {
        color: var(--white);
        font-size: 16px;
        margin-top: 10px;
    }
    
    .total-amount {
        color: var(--yellow);
        font-size: 20px;
    }
    
    .checkout-btn {
        display: block;
        background: linear-gradient(135deg, var(--yellow), var(--orange));
        color: var(--black);
        text-align: center;
        padding: 14px;
        border-radius: 8px;
        font-weight: 700;
        font-size: 16px;
        text-decoration: none;
        transition: opacity 0.2s;
        width: 100%;
    }
    
    .checkout-btn:hover {
        opacity: 0.9;
        color: var(--black);
        text-decoration: none;
    }
    
    /* Empty Cart */
    .empty-cart {
        text-align: center;
        padding: 60px 20px;
        background: var(--dark-gray);
        border-radius: 16px;
    }
    
    .empty-icon {
        width: 100px;
        height: 100px;
        background: rgba(255, 215, 0, 0.1);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
    }
    
    .empty-icon i {
        font-size: 50px;
        color: var(--yellow);
    }
    
    .empty-cart h3 {
        color: var(--white);
        font-size: 24px;
        font-weight: 700;
        margin-bottom: 10px;
    }
    
    .empty-cart p {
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
    @media (max-width: 992px) {
        .cart-content {
            grid-template-columns: 1fr;
        }
        
        .cart-summary {
            position: static;
        }
    }
    
    @media (max-width: 768px) {
        .cart-header h2 {
            font-size: 24px;
        }
        
        .cart-table thead {
            display: none;
        }
        
        .cart-table tbody tr {
            display: block;
            margin-bottom: 15px;
            border: 1px solid #333;
            border-radius: 12px;
            overflow: hidden;
        }
        
        .cart-table tbody td {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 15px;
            border-bottom: 1px solid #2a2a2a;
        }
        
        .cart-table tbody td::before {
            content: attr(data-label);
            font-weight: 600;
            color: var(--yellow);
            font-size: 12px;
        }
        
        .product-cell {
            width: 100%;
        }
        
        .cart-actions {
            flex-direction: column-reverse;
        }
        
        .clear-cart-btn, .continue-shopping {
            width: 100%;
            text-align: center;
        }
        
        .empty-cart h3 {
            font-size: 20px;
        }
        
        .empty-icon {
            width: 70px;
            height: 70px;
        }
        
        .empty-icon i {
            font-size: 35px;
        }
    }
</style>
@endpush