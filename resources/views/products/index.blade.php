@extends('layouts.app')

@section('title', 'Our Products')

@section('content')
<div class="row">
    <!-- Sidebar Filters -->
    <div class="col-md-3">
        <div class="glass-card p-4 mb-4">
            <h5 class="fw-bold mb-3" style="color: var(--primary);">Filters</h5>
            <form method="GET" action="{{ route('products.index') }}">
                <!-- Categories -->
                <div class="mb-4">
                    <label class="form-label fw-bold text-white">Categories</label>
                    <select name="category" class="form-select filter-select" onchange="this.form.submit()">
                        <option value="">All Categories</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                {{ $category->nom }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <!-- Price Range -->
                <div class="mb-4">
                    <label class="form-label fw-bold text-white">Price Range (DA)</label>
                    <div class="row g-2">
                        <div class="col-6">
                            <input type="number" name="min_price" class="form-control filter-input" placeholder="Min" value="{{ request('min_price') }}">
                        </div>
                        <div class="col-6">
                            <input type="number" name="max_price" class="form-control filter-input" placeholder="Max" value="{{ request('max_price') }}">
                        </div>
                    </div>
                </div>
                
                <!-- Sort By -->
                <div class="mb-4">
                    <label class="form-label fw-bold text-white">Sort By</label>
                    <select name="sort" class="form-select filter-select" onchange="this.form.submit()">
                        <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Latest</option>
                        <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Price: Low to High</option>
                        <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Price: High to Low</option>
                        <option value="popular" {{ request('sort') == 'popular' ? 'selected' : '' }}>Most Popular</option>
                    </select>
                </div>
                
                <button type="submit" class="btn btn-primary-custom w-100">
                    <i class="fas fa-filter me-2"></i>Apply Filters
                </button>
                <a href="{{ route('products.index') }}" class="btn btn-outline-custom w-100 mt-2">
                    <i class="fas fa-sync-alt me-2"></i>Reset
                </a>
            </form>
        </div>
    </div>
    
    <!-- Products Grid -->
    <div class="col-md-9">
        <!-- Results count -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <p class="text-muted mb-0">Showing {{ $products->firstItem() ?? 0 }} - {{ $products->lastItem() ?? 0 }} of {{ $products->total() }} products</p>
        </div>
        
        <div class="row g-4">
            @forelse($products as $product)
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="{{ $loop->index * 50 }}">
                    <div class="product-card">
                        <div class="product-image">
                            @if($product->images->first())
                                <img src="{{ asset('storage/' . $product->images->first()->image_path) }}" alt="{{ $product->nom_produit }}">
                            @else
                                <img src="https://placehold.co/400x500/1a1a1a/FFD700?text=BIG+STAR" alt="{{ $product->nom_produit }}">
                            @endif
                            @if($product->nb_rest < 5 && $product->nb_rest > 0)
                                <div class="product-badge bg-warning">Low Stock</div>
                            @elseif($product->nb_rest == 0)
                                <div class="product-badge bg-danger">Out of Stock</div>
                            @else
                                <div class="product-badge bg-primary">In Stock</div>
                            @endif
                        </div>
                        <div class="product-info">
                            <h6 class="product-title">{{ $product->nom_produit }}</h6>
                            <p class="product-description">{{ Str::limit($product->description, 80) }}</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="product-price">{{ number_format($product->prix, 2) }} DA</span>
                                @if($product->nb_rest > 0)
                                    <form action="{{ route('cart.add', $product->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <input type="hidden" name="quantity" value="1">
                                        <button type="submit" class="btn btn-add-cart">
                                            <i class="fas fa-shopping-cart"></i>
                                        </button>
                                    </form>
                                @else
                                    <button class="btn btn-disabled" disabled>
                                        <i class="fas fa-ban"></i>
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="glass-card text-center p-5">
                        <i class="fas fa-box-open fa-4x text-muted mb-3"></i>
                        <h4 class="text-muted">No products found</h4>
                        <p class="text-muted">Try adjusting your filters or search criteria.</p>
                        <a href="{{ route('products.index') }}" class="btn btn-primary-custom mt-3">
                            <i class="fas fa-sync-alt me-2"></i>Clear Filters
                        </a>
                    </div>
                </div>
            @endforelse
        </div>
        
        <!-- Pagination -->
        <div class="d-flex justify-content-center mt-5">
            {{ $products->appends(request()->query())->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    :root {
        --primary: #FFD700;
        --primary-dark: #FF8C00;
        --dark: #0A0A0A;
        --gray: #1A1A1A;
        --white: #FFFFFF;
    }
    
    /* Glass Card */
    .glass-card {
        background: rgba(26, 26, 26, 0.9);
        backdrop-filter: blur(12px);
        border-radius: 20px;
        border: 1px solid rgba(255, 215, 0, 0.15);
        transition: all 0.3s ease;
    }
    
    .glass-card:hover {
        border-color: rgba(255, 215, 0, 0.3);
    }
    
    /* Filter Inputs */
    .filter-select, .filter-input {
        background: var(--gray);
        border: 1px solid rgba(255, 215, 0, 0.2);
        color: var(--white);
        border-radius: 12px;
        padding: 10px 15px;
        transition: all 0.3s ease;
    }
    
    .filter-select:focus, .filter-input:focus {
        background: var(--gray);
        border-color: var(--primary);
        color: var(--white);
        box-shadow: 0 0 10px rgba(255, 215, 0, 0.2);
        outline: none;
    }
    
    .filter-select option {
        background: var(--dark);
        color: var(--white);
    }
    
    /* Product Card */
    .product-card {
        background: var(--gray);
        border-radius: 16px;
        overflow: hidden;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        cursor: pointer;
        height: 100%;
        display: flex;
        flex-direction: column;
    }
    
    .product-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
    }
    
    .product-image {
        height: 260px;
        overflow: hidden;
        position: relative;
        background: var(--dark);
    }
    
    .product-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }
    
    .product-card:hover .product-image img {
        transform: scale(1.1);
    }
    
    .product-badge {
        position: absolute;
        top: 12px;
        right: 12px;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 0.7rem;
        font-weight: 700;
        color: var(--dark);
        z-index: 1;
    }
    
    .product-badge.bg-primary {
        background: linear-gradient(135deg, var(--primary), var(--primary-dark));
        color: var(--dark);
    }
    
    .product-badge.bg-warning {
        background: #FF9800;
        color: var(--dark);
    }
    
    .product-badge.bg-danger {
        background: #f44336;
        color: white;
    }
    
    .product-info {
        padding: 20px;
        flex: 1;
        display: flex;
        flex-direction: column;
    }
    
    .product-title {
        font-size: 1rem;
        font-weight: 700;
        margin-bottom: 8px;
        color: var(--white);
        line-height: 1.4;
    }
    
    .product-description {
        font-size: 0.8rem;
        color: #B0B0B0;
        margin-bottom: 15px;
        line-height: 1.5;
        flex: 1;
    }
    
    .product-price {
        font-size: 1.2rem;
        font-weight: 800;
        background: linear-gradient(135deg, var(--primary), var(--primary-dark));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }
    
    /* Buttons */
    .btn-primary-custom {
        background: linear-gradient(135deg, var(--primary), var(--primary-dark));
        color: var(--dark);
        font-weight: 700;
        padding: 10px 20px;
        border-radius: 12px;
        border: none;
        transition: all 0.3s ease;
    }
    
    .btn-primary-custom:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(255, 215, 0, 0.3);
        color: var(--dark);
    }
    
    .btn-outline-custom {
        background: transparent;
        border: 2px solid var(--primary);
        color: var(--primary);
        font-weight: 700;
        padding: 10px 20px;
        border-radius: 12px;
        transition: all 0.3s ease;
    }
    
    .btn-outline-custom:hover {
        background: linear-gradient(135deg, var(--primary), var(--primary-dark));
        color: var(--dark);
        border-color: transparent;
    }
    
    .btn-add-cart {
        background: linear-gradient(135deg, var(--primary), var(--primary-dark));
        color: var(--dark);
        width: 38px;
        height: 38px;
        border-radius: 50%;
        border: none;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .btn-add-cart:hover {
        transform: scale(1.1);
        box-shadow: 0 5px 15px rgba(255, 215, 0, 0.3);
    }
    
    .btn-disabled {
        background: #333;
        color: #666;
        width: 38px;
        height: 38px;
        border-radius: 50%;
        border: none;
        cursor: not-allowed;
    }
    
    /* Pagination */
    .pagination {
        --bs-pagination-color: var(--white);
        --bs-pagination-bg: var(--gray);
        --bs-pagination-border-color: rgba(255, 215, 0, 0.2);
        --bs-pagination-hover-color: var(--dark);
        --bs-pagination-hover-bg: var(--primary);
        --bs-pagination-hover-border-color: var(--primary);
        --bs-pagination-focus-color: var(--dark);
        --bs-pagination-focus-bg: var(--primary);
        --bs-pagination-active-color: var(--dark);
        --bs-pagination-active-bg: linear-gradient(135deg, var(--primary), var(--primary-dark));
        --bs-pagination-active-border-color: var(--primary);
        --bs-pagination-disabled-color: #666;
        --bs-pagination-disabled-bg: var(--gray);
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .product-image {
            height: 200px;
        }
        .product-title {
            font-size: 0.9rem;
        }
        .product-price {
            font-size: 1rem;
        }
    }
</style>
@endpush

@push('scripts')
<script>
    AOS.init({
        duration: 800,
        once: true
    });
    
    // Add to cart with animation
    $('.btn-add-cart').on('click', function(e) {
        e.preventDefault();
        var form = $(this).closest('form');
        var button = $(this);
        
        button.html('<i class="fas fa-spinner fa-spin"></i>');
        
        $.ajax({
            url: form.attr('action'),
            method: 'POST',
            data: form.serialize(),
            success: function(response) {
                button.html('<i class="fas fa-check"></i>');
                setTimeout(function() {
                    button.html('<i class="fas fa-shopping-cart"></i>');
                }, 1000);
                
                // Update cart count
                $.get('/cart/count', function(data) {
                    $('#cartCount').text(data.count);
                });
            },
            error: function() {
                button.html('<i class="fas fa-exclamation-triangle"></i>');
                setTimeout(function() {
                    button.html('<i class="fas fa-shopping-cart"></i>');
                }, 1000);
            }
        });
        
        return false;
    });
</script>
@endpush