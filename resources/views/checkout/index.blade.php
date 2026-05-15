@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
<div class="checkout-container">
    <div class="checkout-header">
        <h2>Checkout</h2>
        <div class="header-line"></div>
    </div>
    
    <div class="checkout-content">
        <div class="checkout-form">
            <div class="form-card">
                <h4>Contact Information</h4>
                <div class="form-grid">
                    <div class="form-field">
                        <label class="form-label">Full Name</label>
                        <input type="text" class="form-input" value="{{ $user->name }}" readonly>
                    </div>
                    <div class="form-field">
                        <label class="form-label">Email Address</label>
                        <input type="email" class="form-input" value="{{ $user->email }}" readonly>
                    </div>
                    <div class="form-field full-width">
                        <label class="form-label">Phone Number</label>
                        <input type="tel" class="form-input" value="{{ $user->tel }}" readonly>
                    </div>
                </div>
            </div>
            
            <div class="form-card">
                <h4>Delivery Options</h4>
                <div class="delivery-options">
                    <label class="delivery-option">
                        <input type="radio" name="delivery_type" value="pickup" checked>
                        <div class="option-content">
                            <i class="fas fa-store"></i>
                            <div>
                                <strong>Pickup from Store</strong>
                                <small>Free - Collect from our store</small>
                            </div>
                        </div>
                    </label>
                    <label class="delivery-option">
                        <input type="radio" name="delivery_type" value="delivery">
                        <div class="option-content">
                            <i class="fas fa-truck"></i>
                            <div>
                                <strong>Home Delivery</strong>
                                <small>Delivery fee calculated at checkout</small>
                            </div>
                        </div>
                    </label>
                </div>
                
                <div id="deliveryAddress" class="delivery-address" style="display: none;">
                    <div class="form-grid">
                        <div class="form-field">
                            <label class="form-label">Wilaya</label>
                            <select name="wilaya_id" id="wilaya_id" class="form-select">
                                <option value="">Select Wilaya</option>
                                @foreach($wilayas as $wilaya)
                                    <option value="{{ $wilaya->id }}">{{ $wilaya->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-field">
                            <label class="form-label">Commune</label>
                            <select name="commune_id" id="commune_id" class="form-select">
                                <option value="">Select Commune</option>
                            </select>
                        </div>
                        <div class="form-field full-width">
                            <label class="form-label">Full Address</label>
                            <textarea name="address" class="form-textarea" rows="3" placeholder="Street name, building number, apartment number..."></textarea>
                        </div>
                    </div>
                </div>
            </div>
            
            <button type="submit" form="checkoutForm" class="place-order-btn">
                <i class="fas fa-check-circle"></i> Place Order
            </button>
        </div>
        
        <div class="order-summary">
            <h4>Order Summary</h4>
            <div class="summary-items">
                @foreach($cartItems as $item)
                    <div class="summary-item">
                        <div class="item-info">
                            @if($item['product']->images->first())
                                <img src="{{ asset('storage/' . $item['product']->images->first()->image_path) }}" 
                                     alt="{{ $item['product']->nom_produit }}" class="item-thumb">
                            @else
                                <div class="item-thumb-placeholder">
                                    <i class="fas fa-image"></i>
                                </div>
                            @endif
                            <div class="item-details">
                                <span class="item-name">{{ $item['product']->nom_produit }}</span>
                                <span class="item-quantity">Quantity: {{ $item['quantity'] }}</span>
                            </div>
                        </div>
                        <span class="item-price">{{ number_format($item['subtotal'], 2) }} DA</span>
                    </div>
                @endforeach
            </div>
            
            <div class="summary-totals">
                <div class="total-row">
                    <span>Subtotal</span>
                    <span>{{ number_format($total, 2) }} DA</span>
                </div>
                <div class="total-row">
                    <span>Delivery Fee</span>
                    <span id="delivery-fee">To be calculated</span>
                </div>
                <div class="total-divider"></div>
                <div class="total-row grand-total">
                    <span><strong>Total</strong></span>
                    <span><strong class="total-amount" id="grand-total">{{ number_format($total, 2) }} DA</strong></span>
                </div>
            </div>
            
            <div class="payment-methods">
                <p class="payment-label">Secure Payment</p>
                <div class="payment-icons">
                    <i class="fab fa-cc-visa"></i>
                    <i class="fab fa-cc-mastercard"></i>
                    <i class="fab fa-cc-amex"></i>
                    <i class="fas fa-money-bill-wave"></i>
                </div>
                <p class="secure-note">
                    <i class="fas fa-lock"></i> Your payment information is secure
                </p>
            </div>
        </div>
    </div>
</div>

<form action="{{ route('checkout.process') }}" method="POST" id="checkoutForm">
    @csrf
    <input type="hidden" name="delivery_type" id="delivery_type_input" value="pickup">
    <input type="hidden" name="wilaya_id" id="wilaya_id_input">
    <input type="hidden" name="commune_id" id="commune_id_input">
    <input type="hidden" name="address" id="address_input">
</form>
@endsection

@push('scripts')
<script>
    // Handle delivery option change
    $('input[name="delivery_type"]').change(function() {
        var value = $(this).val();
        $('#delivery_type_input').val(value);
        
        if (value === 'delivery') {
            $('#deliveryAddress').slideDown(300);
        } else {
            $('#deliveryAddress').slideUp(300);
            $('#delivery-fee').text('Free');
            updateTotal();
        }
    });
    
    // Load communes based on wilaya
    $('#wilaya_id').change(function() {
        var wilayaId = $(this).val();
        $('#wilaya_id_input').val(wilayaId);
        
        if (wilayaId) {
            $.get('/api/communes/' + wilayaId, function(data) {
                $('#commune_id').empty().append('<option value="">Select Commune</option>');
                $.each(data, function(key, value) {
                    $('#commune_id').append('<option value="' + value.id + '">' + value.name + '</option>');
                });
            });
        }
    });
    
    // Update commune input
    $('#commune_id').change(function() {
        $('#commune_id_input').val($(this).val());
    });
    
    // Update address input
    $('textarea[name="address"]').on('input', function() {
        $('#address_input').val($(this).val());
    });
    
    // Calculate delivery fee based on wilaya
    function updateDeliveryFee() {
        var wilayaId = $('#wilaya_id').val();
        if (wilayaId && $('#delivery_type_input').val() === 'delivery') {
            // You can implement API call to get delivery fee based on wilaya
            $.get('/api/delivery-fee/' + wilayaId, function(data) {
                $('#delivery-fee').text(data.fee + ' DA');
                updateTotal();
            }).fail(function() {
                $('#delivery-fee').text('500 DA');
                updateTotal();
            });
        } else if ($('#delivery_type_input').val() === 'delivery') {
            $('#delivery-fee').text('To be calculated');
        }
    }
    
    // Update grand total
    function updateTotal() {
        var subtotal = {{ $total }};
        var deliveryFeeText = $('#delivery-fee').text();
        var deliveryFee = parseInt(deliveryFeeText) || 0;
        var grandTotal = subtotal + deliveryFee;
        $('#grand-total').text(grandTotal.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2}) + ' DA');
    }
    
    // Submit form handler
    $('.place-order-btn').on('click', function(e) {
        e.preventDefault();
        
        // Validate delivery address if delivery is selected
        if ($('#delivery_type_input').val() === 'delivery') {
            if (!$('#wilaya_id').val()) {
                alert('Please select your wilaya');
                return false;
            }
            if (!$('#commune_id').val()) {
                alert('Please select your commune');
                return false;
            }
            if (!$('textarea[name="address"]').val()) {
                alert('Please enter your full address');
                return false;
            }
        }
        
        $('#checkoutForm').submit();
    });
    
    // Initialize
    $(document).ready(function() {
        $('#delivery_type_input').val('pickup');
        $('#delivery-fee').text('Free');
        
        // If there's a stored address, you can pre-fill here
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
        --success: #4CAF50;
    }
    
    .checkout-container {
        max-width: 1400px;
        margin: 0 auto;
    }
    
    /* Header */
    .checkout-header {
        margin-bottom: 30px;
    }
    
    .checkout-header h2 {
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
    
    /* Checkout Layout */
    .checkout-content {
        display: grid;
        grid-template-columns: 1fr 400px;
        gap: 25px;
    }
    
    /* Form Cards */
    .form-card {
        background: var(--dark-gray);
        border-radius: 16px;
        padding: 24px;
        margin-bottom: 25px;
    }
    
    .form-card h4 {
        color: var(--yellow);
        font-size: 18px;
        font-weight: 700;
        margin-bottom: 20px;
        padding-bottom: 10px;
        border-bottom: 2px solid rgba(255, 215, 0, 0.2);
    }
    
    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
    }
    
    .form-field {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }
    
    .form-field.full-width {
        grid-column: span 2;
    }
    
    .form-label {
        color: var(--text-gray);
        font-size: 13px;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .form-input, .form-select, .form-textarea {
        background: var(--black);
        border: 1px solid #333;
        border-radius: 8px;
        padding: 12px 15px;
        color: var(--white);
        font-size: 14px;
        transition: all 0.2s;
    }
    
    .form-input:focus, .form-select:focus, .form-textarea:focus {
        outline: none;
        border-color: var(--yellow);
    }
    
    .form-input[readonly] {
        opacity: 0.7;
        cursor: not-allowed;
    }
    
    /* Delivery Options */
    .delivery-options {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }
    
    .delivery-option {
        display: flex;
        align-items: center;
        padding: 15px;
        background: var(--black);
        border: 2px solid #333;
        border-radius: 12px;
        cursor: pointer;
        transition: all 0.2s;
    }
    
    .delivery-option:hover {
        border-color: var(--yellow);
    }
    
    .delivery-option input[type="radio"] {
        margin-right: 15px;
        accent-color: var(--yellow);
        width: 18px;
        height: 18px;
    }
    
    .option-content {
        display: flex;
        align-items: center;
        gap: 15px;
        flex: 1;
    }
    
    .option-content i {
        font-size: 24px;
        color: var(--yellow);
    }
    
    .option-content div {
        display: flex;
        flex-direction: column;
    }
    
    .option-content strong {
        color: var(--white);
        font-size: 15px;
    }
    
    .option-content small {
        color: var(--text-gray);
        font-size: 12px;
    }
    
    .delivery-address {
        margin-top: 20px;
        padding-top: 20px;
        border-top: 1px solid #333;
    }
    
    /* Place Order Button */
    .place-order-btn {
        width: 100%;
        background: linear-gradient(135deg, var(--yellow), var(--orange));
        color: var(--black);
        border: none;
        padding: 16px;
        border-radius: 12px;
        font-size: 18px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.2s;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
    }
    
    .place-order-btn:hover {
        opacity: 0.9;
        transform: translateY(-2px);
    }
    
    /* Order Summary */
    .order-summary {
        background: var(--dark-gray);
        border-radius: 16px;
        padding: 24px;
        height: fit-content;
        position: sticky;
        top: 90px;
    }
    
    .order-summary h4 {
        color: var(--yellow);
        font-size: 18px;
        font-weight: 700;
        margin-bottom: 20px;
        padding-bottom: 10px;
        border-bottom: 2px solid rgba(255, 215, 0, 0.2);
    }
    
    .summary-items {
        max-height: 400px;
        overflow-y: auto;
        margin-bottom: 20px;
    }
    
    .summary-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 12px 0;
        border-bottom: 1px solid #2a2a2a;
    }
    
    .item-info {
        display: flex;
        align-items: center;
        gap: 12px;
        flex: 1;
    }
    
    .item-thumb {
        width: 50px;
        height: 50px;
        object-fit: cover;
        border-radius: 8px;
    }
    
    .item-thumb-placeholder {
        width: 50px;
        height: 50px;
        background: var(--black);
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--text-gray);
    }
    
    .item-details {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }
    
    .item-name {
        color: var(--white);
        font-size: 14px;
        font-weight: 500;
    }
    
    .item-quantity {
        color: var(--text-gray);
        font-size: 12px;
    }
    
    .item-price {
        color: var(--yellow);
        font-weight: 600;
        font-size: 14px;
    }
    
    .summary-totals {
        margin-top: 20px;
        padding-top: 15px;
        border-top: 1px solid #333;
    }
    
    .total-row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 12px;
        color: var(--text-gray);
        font-size: 14px;
    }
    
    .total-divider {
        height: 1px;
        background: #333;
        margin: 15px 0;
    }
    
    .total-row.grand-total {
        color: var(--white);
        font-size: 18px;
        margin-top: 10px;
    }
    
    .total-amount {
        color: var(--yellow);
        font-size: 20px;
    }
    
    /* Payment Methods */
    .payment-methods {
        margin-top: 25px;
        padding-top: 20px;
        border-top: 1px solid #333;
        text-align: center;
    }
    
    .payment-label {
        color: var(--text-gray);
        font-size: 12px;
        margin-bottom: 10px;
    }
    
    .payment-icons {
        display: flex;
        justify-content: center;
        gap: 15px;
        margin-bottom: 15px;
    }
    
    .payment-icons i {
        font-size: 32px;
        color: var(--text-gray);
        transition: color 0.2s;
    }
    
    .payment-icons i:hover {
        color: var(--yellow);
    }
    
    .secure-note {
        color: var(--success);
        font-size: 12px;
    }
    
    .secure-note i {
        margin-right: 5px;
    }
    
    /* Responsive */
    @media (max-width: 992px) {
        .checkout-content {
            grid-template-columns: 1fr;
        }
        
        .order-summary {
            position: static;
        }
    }
    
    @media (max-width: 768px) {
        .checkout-header h2 {
            font-size: 24px;
        }
        
        .form-grid {
            grid-template-columns: 1fr;
        }
        
        .form-field.full-width {
            grid-column: span 1;
        }
        
        .form-card {
            padding: 18px;
        }
        
        .delivery-option {
            padding: 12px;
        }
        
        .option-content i {
            font-size: 20px;
        }
        
        .place-order-btn {
            font-size: 16px;
            padding: 14px;
        }
        
        .summary-item {
            flex-direction: column;
            align-items: flex-start;
            gap: 10px;
        }
        
        .item-price {
            align-self: flex-end;
        }
    }
</style>
@endpush