@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h4>Checkout Information</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('checkout.process') }}" method="POST" id="checkoutForm">
                    @csrf
                    
                    <h5>Contact Information</h5>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Name</label>
                            <input type="text" class="form-control" value="{{ $user->name }}" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" value="{{ $user->email }}" readonly>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Phone</label>
                        <input type="tel" class="form-control" value="{{ $user->tel }}" readonly>
                    </div>
                    
                    <h5 class="mt-4">Delivery Options</h5>
                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="delivery_type" id="pickup" value="pickup" checked>
                            <label class="form-check-label" for="pickup">
                                Pickup from Store (Free)
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="delivery_type" id="delivery" value="delivery">
                            <label class="form-check-label" for="delivery">
                                Home Delivery
                            </label>
                        </div>
                    </div>
                    
                    <div id="deliveryAddress" style="display: none;">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Wilaya</label>
                                <select name="wilaya_id" class="form-select" id="wilaya_id">
                                    <option value="">Select Wilaya</option>
                                    @foreach($wilayas as $wilaya)
                                        <option value="{{ $wilaya->id }}">{{ $wilaya->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Commune</label>
                                <select name="commune_id" class="form-select" id="commune_id">
                                    <option value="">Select Commune</option>
                                </select>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Full Address</label>
                            <textarea name="address" class="form-control" rows="3" placeholder="Street, building, apartment number..."></textarea>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-success btn-lg w-100 mt-3">
                        Place Order
                    </button>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h4>Order Summary</h4>
            </div>
            <div class="card-body">
                @foreach($cartItems as $item)
                    <div class="d-flex justify-content-between mb-2">
                        <span>{{ $item['product']->nom_produit }} x {{ $item['quantity'] }}</span>
                        <span>{{ number_format($item['subtotal'], 2) }} DA</span>
                    </div>
                @endforeach
                <hr>
                <div class="d-flex justify-content-between">
                    <strong>Total:</strong>
                    <strong class="text-primary">{{ number_format($total, 2) }} DA</strong>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $('input[name="delivery_type"]').change(function() {
        if ($(this).val() === 'delivery') {
            $('#deliveryAddress').show();
        } else {
            $('#deliveryAddress').hide();
        }
    });
    
    $('#wilaya_id').change(function() {
        var wilayaId = $(this).val();
        if (wilayaId) {
            $.get('/api/communes/' + wilayaId, function(data) {
                $('#commune_id').empty().append('<option value="">Select Commune</option>');
                $.each(data, function(key, value) {
                    $('#commune_id').append('<option value="' + value.id + '">' + value.name + '</option>');
                });
            });
        }
    });
</script>
@endpush