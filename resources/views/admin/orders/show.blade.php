@extends('layouts.admin')

@section('title', 'Order Details')
@section('header', 'Order #' . str_pad($order->id, 6, '0', STR_PAD_LEFT))

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Order Details</h5>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <strong>Order Date:</strong><br>
                        {{ $order->created_at->format('F d, Y H:i:s') }}
                    </div>
                    <div class="col-md-6">
                        <strong>Last Updated:</strong><br>
                        {{ $order->updated_at->format('F d, Y H:i:s') }}
                    </div>
                </div>
                
                <div class="row mb-4">
                    <div class="col-md-6">
                        <strong>Order Status:</strong><br>
                        <form action="{{ route('admin.orders.update-status', $order->id) }}" method="POST" class="mt-2">
                            @csrf
                            @method('PUT')
                            <div class="input-group">
                                <select name="status" class="form-select" style="width: auto;">
                                    <option value="0" {{ $order->etat == 0 ? 'selected' : '' }}>Pending</option>
                                    <option value="1" {{ $order->etat == 1 ? 'selected' : '' }}>Processing</option>
                                    <option value="2" {{ $order->etat == 2 ? 'selected' : '' }}>Completed</option>
                                    <option value="3" {{ $order->etat == 3 ? 'selected' : '' }}>Cancelled</option>
                                </select>
                                <button type="submit" class="btn btn-primary btn-sm">Update</button>
                            </div>
                        </form>
                    </div>
                    <div class="col-md-6">
                        <strong>Delivery Status:</strong><br>
                        <form action="{{ route('admin.orders.update-delivery', $order->id) }}" method="POST" class="mt-2">
                            @csrf
                            @method('PUT')
                            <div class="input-group">
                                <select name="delivery_status" class="form-select" style="width: auto;">
                                    <option value="0" {{ $order->etat_de_livraison == 0 ? 'selected' : '' }}>Pending</option>
                                    <option value="1" {{ $order->etat_de_livraison == 1 ? 'selected' : '' }}>Shipped</option>
                                    <option value="2" {{ $order->etat_de_livraison == 2 ? 'selected' : '' }}>Delivered</option>
                                    <option value="3" {{ $order->etat_de_livraison == 3 ? 'selected' : '' }}>Returned</option>
                                </select>
                                <button type="submit" class="btn btn-primary btn-sm">Update</button>
                            </div>
                        </form>
                    </div>
                </div>
                
                <div class="row mb-4">
                    <div class="col-md-6">
                        <strong>Delivery Type:</strong><br>
                        <span class="badge bg-info">{{ ucfirst($order->type_de_livraison ?? 'Pickup') }}</span>
                    </div>
                    <div class="col-md-6">
                        <strong>Payment Status:</strong><br>
                        <span class="badge bg-success">Paid</span>
                    </div>
                </div>
                
                <h5 class="mt-4 mb-3">Order Items</h5>
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th>Product</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    @if($order->produit->images->first())
                                        <img src="{{ asset('storage/' . $order->produit->images->first()->image_path) }}" 
                                             width="50" height="50" style="object-fit: cover;" class="me-2">
                                    @endif
                                    {{ $order->produit->nom_produit ?? 'N/A' }}
                                </td>
                                <td>{{ number_format($order->produit->prix ?? 0, 2) }} DA</td>
                                <td>{{ $order->Qte }}</td>
                                <td><strong>{{ number_format(($order->produit->prix ?? 0) * $order->Qte, 2) }} DA</strong></td>
                            </tr>
                        </tbody>
                        <tfoot class="table-dark">
                            <tr>
                                <th colspan="3" class="text-end">Total:</th>
                                <th>{{ number_format(($order->produit->prix ?? 0) * $order->Qte, 2) }} DA</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
                
                @if($order->etat != 3 && $order->etat != 2)
                <div class="alert alert-info mt-3">
                    <i class="fas fa-info-circle"></i> 
                    Order can be updated while it's pending or processing.
                </div>
                @endif
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <!-- Customer Information -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Customer Information</h5>
            </div>
            <div class="card-body">
                <p><strong>Name:</strong> {{ $order->user->name ?? 'N/A' }}</p>
                <p><strong>Email:</strong> {{ $order->user->email ?? 'N/A' }}</p>
                <p><strong>Phone:</strong> {{ $order->user->tel ?? 'N/A' }}</p>
                @if($order->user->wilaya && $order->user->commune)
                    <p><strong>Location:</strong> {{ $order->user->commune->name }}, {{ $order->user->wilaya->name }}</p>
                @endif
                <hr>
                <p><strong>Total Orders:</strong> {{ $userOrders->count() }}</p>
                <a href="{{ route('admin.users.show', $order->user_id) }}" class="btn btn-sm btn-outline-primary">
                    <i class="fas fa-user"></i> View Customer Profile
                </a>
            </div>
        </div>
        
        <!-- Customer Order History -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Customer Order History</h5>
            </div>
            <div class="card-body" style="max-height: 300px; overflow-y: auto;">
                @forelse($userOrders as $userOrder)
                    <div class="border-bottom mb-2 pb-2">
                        <small>Order #{{ str_pad($userOrder->id, 6, '0', STR_PAD_LEFT) }}</small><br>
                        <small class="text-muted">{{ $userOrder->created_at->format('Y-m-d') }}</small>
                        <span class="float-end">
                            @if($userOrder->etat == 0)
                                <span class="badge bg-warning">Pending</span>
                            @elseif($userOrder->etat == 1)
                                <span class="badge bg-info">Processing</span>
                            @elseif($userOrder->etat == 2)
                                <span class="badge bg-success">Completed</span>
                            @else
                                <span class="badge bg-danger">Cancelled</span>
                            @endif
                        </span>
                        <div class="clearfix"></div>
                        <small>{{ $userOrder->produit->nom_produit ?? 'N/A' }} x {{ $userOrder->Qte }}</small>
                    </div>
                @empty
                    <p class="text-muted">No other orders</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection