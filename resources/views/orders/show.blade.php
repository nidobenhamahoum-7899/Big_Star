@extends('layouts.app')

@section('title', 'Order #' . $order->id)

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h4>Order Details #{{ $order->id }}</h4>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <strong>Order Date:</strong><br>
                        {{ $order->created_at->format('F d, Y H:i') }}
                    </div>
                    <div class="col-md-6">
                        <strong>Order Status:</strong><br>
                        @if($order->etat == 0)
                            <span class="badge bg-warning">Pending</span>
                        @elseif($order->etat == 1)
                            <span class="badge bg-info">Processing</span>
                        @elseif($order->etat == 2)
                            <span class="badge bg-success">Completed</span>
                        @else
                            <span class="badge bg-danger">Cancelled</span>
                        @endif
                    </div>
                </div>
                
                <div class="row mb-4">
                    <div class="col-md-6">
                        <strong>Delivery Status:</strong><br>
                        @if($order->etat_de_livraison == 0)
                            <span class="badge bg-secondary">Pending</span>
                        @elseif($order->etat_de_livraison == 1)
                            <span class="badge bg-primary">Shipped</span>
                        @elseif($order->etat_de_livraison == 2)
                            <span class="badge bg-success">Delivered</span>
                        @else
                            <span class="badge bg-danger">Returned</span>
                        @endif
                    </div>
                    <div class="col-md-6">
                        <strong>Delivery Type:</strong><br>
                        {{ ucfirst($order->type_de_livraison ?? 'Pickup') }}
                    </div>
                </div>
                
                <table class="table table-bordered">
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
                            <td>{{ $order->produit->nom_produit ?? 'N/A' }}</td>
                            <td>{{ number_format($order->produit->prix ?? 0, 2) }} DA</td>
                            <td>{{ $order->Qte }}</td>
                            <td>{{ number_format(($order->produit->prix ?? 0) * $order->Qte, 2) }} DA</td>
                        </tr>
                    </tbody>
                </table>
                
                @if(in_array($order->etat, [0, 1]))
                    <form action="{{ route('orders.cancel', $order->id) }}" method="POST" class="mt-3">
                        @csrf
                        @method('POST')
                        <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to cancel this order?')">
                            Cancel Order
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5>Customer Information</h5>
            </div>
            <div class="card-body">
                <p><strong>Name:</strong> {{ $order->user->name ?? 'N/A' }}</p>
                <p><strong>Email:</strong> {{ $order->user->email ?? 'N/A' }}</p>
                <p><strong>Phone:</strong> {{ $order->user->tel ?? 'N/A' }}</p>
            </div>
        </div>
    </div>
</div>
@endsection