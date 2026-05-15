@extends('layouts.admin')

@section('title', 'Orders Management')
@section('header', 'Orders')

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">All Orders</h5>
    </div>
    <div class="card-body">
        <!-- Filters -->
        <div class="row mb-4">
            <div class="col-md-12">
                <form method="GET" action="{{ route('admin.orders.index') }}" class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">Order Status</label>
                        <select name="status" class="form-select">
                            <option value="">All Statuses</option>
                            <option value="0" {{ request('status') == '0' ? 'selected' : '' }}>Pending</option>
                            <option value="1" {{ request('status') == '1' ? 'selected' : '' }}>Processing</option>
                            <option value="2" {{ request('status') == '2' ? 'selected' : '' }}>Completed</option>
                            <option value="3" {{ request('status') == '3' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                    </div>
                    
                    <div class="col-md-3">
                        <label class="form-label">Delivery Status</label>
                        <select name="delivery_status" class="form-select">
                            <option value="">All</option>
                            <option value="0" {{ request('delivery_status') == '0' ? 'selected' : '' }}>Pending</option>
                            <option value="1" {{ request('delivery_status') == '1' ? 'selected' : '' }}>Shipped</option>
                            <option value="2" {{ request('delivery_status') == '2' ? 'selected' : '' }}>Delivered</option>
                            <option value="3" {{ request('delivery_status') == '3' ? 'selected' : '' }}>Returned</option>
                        </select>
                    </div>
                    
                    <div class="col-md-3">
                        <label class="form-label">Date From</label>
                        <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
                    </div>
                    
                    <div class="col-md-3">
                        <label class="form-label">Date To</label>
                        <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
                    </div>
                    
                    <div class="col-md-6">
                        <label class="form-label">Search</label>
                        <input type="text" name="search" class="form-control" placeholder="Order ID or Customer name..." value="{{ request('search') }}">
                    </div>
                    
                    <div class="col-md-6 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary me-2">
                            <i class="fas fa-filter"></i> Filter
                        </button>
                        <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary">
                            <i class="fas fa-sync"></i> Reset
                        </a>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card bg-warning text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h6>Pending</h6>
                                <h3 class="mb-0">{{ $pendingCount }}</h3>
                            </div>
                            <i class="fas fa-clock fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-info text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h6>Processing</h6>
                                <h3 class="mb-0">{{ $processingCount }}</h3>
                            </div>
                            <i class="fas fa-spinner fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-success text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h6>Completed</h6>
                                <h3 class="mb-0">{{ $completedCount }}</h3>
                            </div>
                            <i class="fas fa-check-circle fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-danger text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h6>Cancelled</h6>
                                <h3 class="mb-0">{{ $cancelledCount }}</h3>
                            </div>
                            <i class="fas fa-ban fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Orders Table -->
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Order #</th>
                        <th>Customer</th>
                        <th>Product</th>
                        <th>Quantity</th>
                        <th>Total</th>
                        <th>Order Status</th>
                        <th>Delivery Status</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                    <tr>
                        <td>{{ $order->id }}</td>
                        <td>#{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</td>
                        <td>
                            <strong>{{ $order->user->name ?? 'N/A' }}</strong><br>
                            <small class="text-muted">{{ $order->user->email ?? 'N/A' }}</small>
                        </td>
                        <td>{{ $order->produit->nom_produit ?? 'N/A' }}</td>
                        <td>{{ $order->Qte }}</td>
                        <td><strong>{{ number_format($order->Qte * ($order->produit->prix ?? 0), 2) }} DA</strong></td>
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
                        <td>{{ $order->created_at->format('Y-m-d H:i') }}</td>
                        <td>
                            <a href="{{ route('admin.orders.show', $order->id) }}" class="btn btn-sm btn-info">
                                <i class="fas fa-eye"></i> View
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="10" class="text-center">No orders found</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        <div class="d-flex justify-content-center mt-3">
            {{ $orders->appends(request()->query())->links() }}
        </div>
    </div>
</div>
@endsection