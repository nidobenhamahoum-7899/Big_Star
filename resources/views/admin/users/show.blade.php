@extends('layouts.admin')

@section('title', 'User Details')
@section('header', 'User Profile: ' . $user->name)

@section('content')
<div class="row">
    <div class="col-md-4">
        <div class="card">
            <div class="card-body text-center">
                <i class="fas fa-user-circle fa-5x text-primary mb-3"></i>
                <h4>{{ $user->name }}</h4>
                <p class="text-muted">{{ $user->email }}</p>
                <p class="text-muted">{{ $user->tel }}</p>
                <hr>
                <p><strong>Member since:</strong> {{ $user->created_at->format('F d, Y') }}</p>
                <p><strong>Total Orders:</strong> {{ $user->commandes->count() }}</p>
                <p><strong>Total Reviews:</strong> {{ $user->stars->count() }}</p>
                <a href="{{ route('admin.orders.index', ['search' => $user->email]) }}" class="btn btn-primary">
                    View All Orders
                </a>
            </div>
        </div>
    </div>
    
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5>Recent Orders</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table">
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
                                <td>#{{ $order->id }}</td>
                                <td>{{ $order->produit->nom_produit ?? 'N/A' }}</td>
                                <td>{{ $order->Qte }}</td>
                                <td>{{ number_format(($order->produit->prix ?? 0) * $order->Qte, 2) }} DA</td>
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
                                <td>{{ $order->created_at->format('Y-m-d') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                {{ $orders->links() }}
            </div>
        </div>
    </div>
</div>
@endsection