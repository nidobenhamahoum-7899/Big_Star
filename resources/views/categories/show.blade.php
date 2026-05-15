@extends('layouts.app')

@section('title', $category->nom)

@section('content')
<div class="category-container">
    <!-- Category Header -->
    <div class="category-header">
        <div class="category-breadcrumb">
            <a href="{{ route('home') }}">Home</a>
            <i class="fas fa-chevron-right"></i>
            <a href="{{ route('categories.index') }}">Categories</a>
            <i class="fas fa-chevron-right"></i>
            <span>{{ $category->nom }}</span>
        </div>
        <h1>{{ $category->nom }}</h1>
        @if($category->description)
            <p class="category-description">{{ $category->description }}</p>
        @endif
        <div class="category-stats">
            <span class="product-count-badge">
                <i class="fas fa-box"></i> {{ $products->total() }} Products
            </span>
        </div>
        <div class="header-line"></div>
    </div>
    
    <!-- Products Grid -->
    @if($products->count() > 0)
        <div class="products-grid">
            @foreach($products as $product)
                <div class="product-card">
                    <div class="product-image">
                        @if($product->images && $product->images->first())
                            <img src="{{ asset('storage/' . $product->images->first()->image_path) }}" alt="{{ $product->nom_produit }}">
                        @else
                            <div class="no-image">
                                <i class="fas fa-image fa-3x"></i>
                            </div>
                        @endif
                        @if($product->nb_rest == 0)
                            <div class="stock-badge out">Out of Stock</div>
                        @elseif($product->nb_rest < 5)
                            <div class="stock-badge low">Low Stock</div>
                        @else
                            <div class="stock-badge in">In Stock</div>
                        @endif
                    </div>
                    <div class="product-details">
                        <h5 class="product-name">{{ $product->nom_produit }}</h5>
                        <p class="product-description">{{ Str::limit($product->description, 70) }}</p>
                        <div class="product-footer">
                            <span class="product-price">{{ number_format($product->prix, 2) }} DA</span>
                            <a href="{{ route('products.show', $product->id) }}" class="view-btn">
                                View Details <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        
        <!-- Pagination -->
        <div class="pagination-wrapper">
            {{ $products->links('pagination::bootstrap-5') }}
        </div>
    @else
        <div class="no-products">
            <i class="fas fa-box-open fa-4x"></i>
            <h3>No Products Found</h3>
            <p>There are no products in this category yet.</p>
            <a href="{{ route('products.index') }}" class="browse-btn">
                <i class="fas fa-shopping-bag"></i> Browse All Products
            </a>
        </div>
    @endif
</div>
@endsection

@push('styles')
<style>
    :root {
        --yellow: #FFD700;
        --orange: #FF8C00;
        --black: #0A0A0A;
        --dark-gray: #1A1A1A;
        --white: #FFFFFF;
        --text-gray: #B0B0B0;
    }
    
    .category-container {
        max-width: 1400px;
        margin: 0 auto;
        padding: 20px 0;
    }
    
    /* Breadcrumb */
    .category-breadcrumb {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 20px;
        font-size: 14px;
    }
    
    .category-breadcrumb a {
        color: var(--text-gray);
        text-decoration: none;
        transition: color 0.2s;
    }
    
    .category-breadcrumb a:hover {
        color: var(--yellow);
    }
    
    .category-breadcrumb i {
        color: var(--text-gray);
        font-size: 12px;
    }
    
    .category-breadcrumb span {
        color: var(--yellow);
    }
    
    /* Category Header */
    .category-header {
        margin-bottom: 40px;
    }
    
    .category-header h1 {
        color: var(--white);
        font-size: 36px;
        font-weight: 800;
        margin-bottom: 15px;
    }
    
    .category-description {
        color: var(--text-gray);
        font-size: 16px;
        line-height: 1.6;
        max-width: 800px;
        margin-bottom: 20px;
    }
    
    .category-stats {
        margin-bottom: 20px;
    }
    
    .product-count-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: rgba(255, 215, 0, 0.1);
        padding: 6px 16px;
        border-radius: 20px;
        color: var(--yellow);
        font-size: 14px;
        font-weight: 500;
    }
    
    .header-line {
        width: 80px;
        height: 3px;
        background: linear-gradient(90deg, var(--yellow), var(--orange));
        margin-top: 5px;
    }
    
    /* Products Grid */
    .products-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 25px;
        margin-bottom: 40px;
    }
    
    /* Product Card */
    .product-card {
        background: var(--dark-gray);
        border-radius: 16px;
        overflow: hidden;
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        border: 1px solid rgba(255, 215, 0, 0.1);
    }
    
    .product-card:hover {
        transform: translateY(-8px);
        border-color: rgba(255, 215, 0, 0.3);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
    }
    
    .product-image {
        position: relative;
        height: 220px;
        overflow: hidden;
        background: var(--black);
    }
    
    .product-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.4s ease;
    }
    
    .product-card:hover .product-image img {
        transform: scale(1.1);
    }
    
    .no-image {
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--text-gray);
        background: var(--black);
    }
    
    .stock-badge {
        position: absolute;
        top: 12px;
        right: 12px;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        z-index: 1;
    }
    
    .stock-badge.in {
        background: rgba(76, 175, 80, 0.9);
        color: white;
    }
    
    .stock-badge.low {
        background: rgba(255, 152, 0, 0.9);
        color: var(--black);
    }
    
    .stock-badge.out {
        background: rgba(244, 67, 54, 0.9);
        color: white;
    }
    
    .product-details {
        padding: 18px;
    }
    
    .product-name {
        color: var(--white);
        font-size: 16px;
        font-weight: 700;
        margin-bottom: 8px;
        line-height: 1.4;
    }
    
    .product-description {
        color: var(--text-gray);
        font-size: 13px;
        line-height: 1.5;
        margin-bottom: 15px;
    }
    
    .product-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 10px;
    }
    
    .product-price {
        color: var(--yellow);
        font-size: 18px;
        font-weight: 800;
    }
    
    .view-btn {
        background: transparent;
        border: 1px solid var(--yellow);
        color: var(--yellow);
        padding: 6px 16px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    
    .view-btn:hover {
        background: var(--yellow);
        color: var(--black);
        text-decoration: none;
    }
    
    /* Pagination */
    .pagination-wrapper {
        display: flex;
        justify-content: center;
        margin-top: 20px;
    }
    
    .pagination {
        --bs-pagination-color: var(--white);
        --bs-pagination-bg: var(--dark-gray);
        --bs-pagination-border-color: #333;
        --bs-pagination-hover-color: var(--black);
        --bs-pagination-hover-bg: var(--yellow);
        --bs-pagination-hover-border-color: var(--yellow);
        --bs-pagination-focus-color: var(--black);
        --bs-pagination-focus-bg: var(--yellow);
        --bs-pagination-active-color: var(--black);
        --bs-pagination-active-bg: var(--yellow);
        --bs-pagination-active-border-color: var(--yellow);
        --bs-pagination-disabled-color: #666;
        --bs-pagination-disabled-bg: var(--dark-gray);
    }
    
    /* No Products State */
    .no-products {
        text-align: center;
        padding: 80px 20px;
        background: var(--dark-gray);
        border-radius: 20px;
    }
    
    .no-products i {
        color: var(--yellow);
        margin-bottom: 20px;
    }
    
    .no-products h3 {
        color: var(--white);
        font-size: 24px;
        font-weight: 700;
        margin-bottom: 10px;
    }
    
    .no-products p {
        color: var(--text-gray);
        margin-bottom: 25px;
    }
    
    .browse-btn {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        background: linear-gradient(135deg, var(--yellow), var(--orange));
        color: var(--black);
        padding: 12px 28px;
        border-radius: 8px;
        font-weight: 700;
        text-decoration: none;
        transition: opacity 0.2s;
    }
    
    .browse-btn:hover {
        opacity: 0.9;
        color: var(--black);
        text-decoration: none;
    }
    
    /* Simple fade-in animation for cards */
    .product-card {
        animation: fadeInUp 0.4s ease forwards;
        opacity: 0;
    }
    
    .product-card:nth-child(1) { animation-delay: 0.03s; }
    .product-card:nth-child(2) { animation-delay: 0.06s; }
    .product-card:nth-child(3) { animation-delay: 0.09s; }
    .product-card:nth-child(4) { animation-delay: 0.12s; }
    .product-card:nth-child(5) { animation-delay: 0.15s; }
    .product-card:nth-child(6) { animation-delay: 0.18s; }
    .product-card:nth-child(7) { animation-delay: 0.21s; }
    .product-card:nth-child(8) { animation-delay: 0.24s; }
    .product-card:nth-child(9) { animation-delay: 0.27s; }
    .product-card:nth-child(10) { animation-delay: 0.30s; }
    .product-card:nth-child(11) { animation-delay: 0.33s; }
    .product-card:nth-child(12) { animation-delay: 0.36s; }
    
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    /* Responsive */
    @media (max-width: 992px) {
        .products-grid {
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
        }
        
        .category-header h1 {
            font-size: 30px;
        }
        
        .category-description {
            font-size: 15px;
        }
    }
    
    @media (max-width: 768px) {
        .category-container {
            padding: 15px;
        }
        
        .category-header h1 {
            font-size: 26px;
        }
        
        .category-description {
            font-size: 14px;
        }
        
        .products-grid {
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 15px;
        }
        
        .product-image {
            height: 180px;
        }
        
        .product-name {
            font-size: 14px;
        }
        
        .product-price {
            font-size: 16px;
        }
        
        .view-btn {
            padding: 4px 12px;
            font-size: 11px;
        }
        
        .category-breadcrumb {
            font-size: 12px;
        }
    }
    
    @media (max-width: 480px) {
        .products-grid {
            grid-template-columns: 1fr;
        }
        
        .product-card {
            max-width: 100%;
        }
    }
</style>
@endpush