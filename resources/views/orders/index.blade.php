@extends('layouts.app')

@section('title', 'My Orders')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h4>My Orders</h4>
            </div>
            <div class="card-body">
                @if($orders->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-bordered">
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
                                        <td>#{{ $order->id }}</td>
                                        <td>{{ $order->produit->nom_produit }}</td>
                                        <td>{{ $order->Qte }}</td>
                                        <td>{{ number_format($order->Qte * $order->produit->prix, 2) }} DA</td>
                                        <td>
                                            @if($order->etat == 0)
                                                <span class="badge bg-warning">Pending</span>
                                            @elseif($order->etat == 1)
                                                <span class="badge bg-info">Processing</span>
                                            @elseif($order->etat == 2)
                                                <span class="badge bg-success">Completed</span>
                                            @else
                                                <span class="badge bg-danger">Cancelled</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($order->etat_de_livraison == 0)
                                                <span class="badge bg-secondary">Pending</span>
                                            @elseif($order->etat_de_livraison == 1)
                                                <span class="badge bg-primary">Shipped</span>
                                            @elseif($order->etat_de_livraison == 2)
                                                <span class="badge bg-success">Delivered</span>
                                            @else
                                                <span class="badge bg-danger">Returned</span>
                                            @endif
                                        </td>
                                        <td>{{ $order->created_at->format('Y-m-d') }}</td>
                                        <td>
                                            <a href="{{ route('orders.show', $order->id) }}" class="btn btn-sm btn-info">
                                                View Details
                                            </a>
                                            @if(in_array($order->etat, [0, 1]))
                                                <form action="{{ route('orders.cancel', $order->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('POST')
                                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Cancel this order?')">
                                                        Cancel
                                                    </button>
                                                </form>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="d-flex justify-content-center">
                        {{ $orders->links() }}
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
                        <h5>No orders yet</h5>
                        <a href="{{ route('products.index') }}" class="btn btn-primary mt-3">
                            Start Shopping
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection