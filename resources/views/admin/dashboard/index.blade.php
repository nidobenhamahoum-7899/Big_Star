@extends('layouts.admin')

@section('title', 'Dashboard')
@section('header', 'Dashboard')

@section('content')
<div class="row">
    <div class="col-md-3 mb-4">
        <div class="card stat-card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="mb-0">Total Orders</h6>
                        <h2 class="mt-2">{{ $totalOrders }}</h2>
                    </div>
                    <i class="fas fa-shopping-cart fa-3x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-4">
        <div class="card stat-card bg-warning text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="mb-0">Pending Orders</h6>
                        <h2 class="mt-2">{{ $pendingOrders }}</h2>
                    </div>
                    <i class="fas fa-clock fa-3x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-4">
        <div class="card stat-card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="mb-0">Completed Orders</h6>
                        <h2 class="mt-2">{{ $completedOrders }}</h2>
                    </div>
                    <i class="fas fa-check-circle fa-3x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-4">
        <div class="card stat-card bg-info text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="mb-0">Total Revenue</h6>
                        <h2 class="mt-2">{{ number_format($totalRevenue, 0) }} DA</h2>
                    </div>
                    <i class="fas fa-dollar-sign fa-3x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5>Recent Orders</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Order ID</th>
                                <th>Customer</th>
                                <th>Product</th>
                                <th>Total</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentOrders as $order)
                            <tr>
                                <td>#{{ $order->id }}</td>
                                <td>{{ $order->user->name ?? 'N/A' }}</td>
                                <td>{{ $order->produit->nom_produit ?? 'N/A' }}</td>
                                <td>{{ number_format($order->Qte * ($order->produit->prix ?? 0), 2) }} DA</td>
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
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-primary">View All Orders</a>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5>Top Selling Products</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Orders</th>
                                <th>Stock</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($topProducts as $product)
                            <tr>
                                <td>{{ $product->nom_produit }}</td>
                                <td>{{ $product->commandes_count }}</td>
                                <td>
                                    @if($product->nb_rest < 5)
                                        <span class="badge bg-danger">Low Stock ({{ $product->nb_rest }})</span>
                                    @else
                                        <span class="badge bg-success">{{ $product->nb_rest }}</span>
                                    @endif
                                 </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <a href="{{ route('admin.products.index') }}" class="btn btn-sm btn-primary">Manage Products</a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-4 mb-4">
        <div class="card">
            <div class="card-body text-center">
                <i class="fas fa-box fa-2x text-primary mb-2"></i>
                <h5 class="mb-0">{{ $totalProducts }}</h5>
                <p class="text-muted">Total Products</p>
                <a href="{{ route('admin.products.index') }}" class="btn btn-sm btn-outline-primary">Manage</a>
            </div>
        </div>
    </div>
    
    <div class="col-md-4 mb-4">
        <div class="card">
            <div class="card-body text-center">
                <i class="fas fa-exclamation-triangle fa-2x text-warning mb-2"></i>
                <h5 class="mb-0">{{ $lowStockProducts }}</h5>
                <p class="text-muted">Low Stock Products</p>
                <a href="{{ route('admin.products.index', ['stock' => 'low']) }}" class="btn btn-sm btn-outline-warning">View</a>
            </div>
        </div>
    </div>
    
    <div class="col-md-4 mb-4">
        <div class="card">
            <div class="card-body text-center">
                <i class="fas fa-users fa-2x text-info mb-2"></i>
                <h5 class="mb-0">{{ $totalUsers }}</h5>
                <p class="text-muted">Total Customers</p>
                <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-outline-info">Manage</a>
            </div>
        </div>
    </div>
</div>
@endsection