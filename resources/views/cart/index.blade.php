@extends('layouts.app')

@section('title', 'Shopping Cart')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h4>Shopping Cart</h4>
            </div>
            <div class="card-body">
                @if(count($cartItems) > 0)
                    <div class="table-responsive">
                        <table class="table table-bordered">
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
                                        <td>
                                            <div class="d-flex align-items-center">
                                                @if($item['product']->images->first())
                                                    <img src="{{ asset('storage/' . $item['product']->images->first()->image_path) }}" 
                                                         width="50" height="50" class="me-2" style="object-fit: cover;">
                                                @endif
                                                <div>
                                                    <strong>{{ $item['product']->nom_produit }}</strong>
                                                    <br>
                                                    <small class="text-muted">Stock: {{ $item['product']->nb_rest }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>{{ number_format($item['product']->prix, 2) }} DA</td>
                                        <td>
                                            <form action="{{ route('cart.update', $item['product']->id) }}" method="POST" class="d-inline quantity-form">
                                                @csrf
                                                @method('PATCH')
                                                <input type="number" name="quantity" value="{{ $item['quantity'] }}" 
                                                       min="1" max="{{ $item['product']->nb_rest }}" 
                                                       class="form-control quantity-input" style="width: 80px;"
                                                       data-product-id="{{ $item['product']->id }}">
                                            </form>
                                        </td>
                                        <td>{{ number_format($item['subtotal'], 2) }} DA</td>
                                        <td>
                                            <form action="{{ route('cart.remove', $item['product']->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="mt-3">
                        <form action="{{ route('cart.clear') }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-warning" onclick="return confirm('Clear entire cart?')">
                                Clear Cart
                            </button>
                        </form>
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="fas fa-shopping-cart fa-3x text-muted mb-3"></i>
                        <h5>Your cart is empty</h5>
                        <a href="{{ route('products.index') }}" class="btn btn-primary mt-3">
                            Continue Shopping
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
    
    @if(count($cartItems) > 0)
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h4>Cart Summary</h4>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Subtotal:</span>
                        <span>{{ number_format($total, 2) }} DA</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Delivery Fee:</span>
                        <span>To be calculated</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between mb-3">
                        <strong>Total:</strong>
                        <strong class="text-primary">{{ number_format($total, 2) }} DA</strong>
                    </div>
                    <a href="{{ route('checkout.index') }}" class="btn btn-success w-100">
                        Proceed to Checkout
                    </a>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
    $('.quantity-input').on('change', function() {
        $(this).closest('form').submit();
    });
</script>
@endpush
