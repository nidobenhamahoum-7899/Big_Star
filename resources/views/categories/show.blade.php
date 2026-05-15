@extends('layouts.app')

@section('title', $category->nom)

@section('content')
<div class="row">
    <div class="col-md-12">
        <!-- Category Header -->
        <div class="mb-4">
            <h1>{{ $category->nom }}</h1>
            @if($category->description)
                <p class="text-muted">{{ $category->description }}</p>
            @endif
            <p class="text-info">Total Products: {{ $products->total() }}</p>
            <hr>
        </div>
        
        <!-- Products Grid -->
        <div class="row">
            @forelse($products as $product)
                <div class="col-md-3 mb-4">
                    <div class="card h-100 product-card">
                        @if($product->images && $product->images->first())
                            <img src="{{ asset('storage/' . $product->images->first()->image_path) }}" 
                                 class="card-img-top" alt="{{ $product->nom_produit }}"
                                 style="height: 200px; object-fit: cover;">
                        @else
                            <div class="bg-secondary text-white d-flex align-items-center justify-content-center" 
                                 style="height: 200px;">
                                <i class="fas fa-image fa-3x"></i>
                            </div>
                        @endif
                        
                        <div class="card-body">
                            <h5 class="card-title">{{ $product->nom_produit }}</h5>
                            <p class="card-text text-primary fw-bold">{{ number_format($product->prix, 2) }} DA</p>
                            <p class="card-text small text-muted">{{ Str::limit($product->description, 80) }}</p>
                            
                            @if($product->nb_rest > 0)
                                <span class="badge bg-success">In Stock ({{ $product->nb_rest }})</span>
                            @else
                                <span class="badge bg-danger">Out of Stock</span>
                            @endif
                        </div>
                        
                        <div class="card-footer bg-white">
                            <a href="{{ route('products.show', $product->id) }}" class="btn btn-primary w-100">
                                View Details
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-info text-center">
                        <i class="fas fa-box-open fa-3x mb-3 d-block"></i>
                        <h5>No products found in this category.</h5>
                        <a href="{{ route('products.index') }}" class="btn btn-primary mt-3">
                            Browse All Products
                        </a>
                    </div>
                </div>
            @endforelse
        </div>
        
        <!-- Pagination -->
        <div class="d-flex justify-content-center mt-4">
            {{ $products->links() }}
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .product-card {
        transition: transform 0.3s, box-shadow 0.3s;
    }
    
    .product-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }
    
    .card-img-top {
        transition: transform 0.3s;
    }
    
    .product-card:hover .card-img-top {
        transform: scale(1.05);
    }
</style>
@endpush