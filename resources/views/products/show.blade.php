@extends('layouts.app')

@section('title', $product->nom_produit)

@section('content')
<div class="row">
    <div class="col-md-6">
        <!-- Product Images -->
        <div class="product-gallery">
            <div id="productCarousel" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-inner">
                    @forelse($product->images as $key => $image)
                        <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
                            <img src="{{ asset('storage/' . $image->image_path) }}" 
                                 class="d-block w-100" alt="{{ $product->nom_produit }}">
                        </div>
                    @empty
                        <div class="carousel-item active">
                            <div class="no-image">
                                <i class="fas fa-image fa-5x"></i>
                            </div>
                        </div>
                    @endforelse
                </div>
                @if($product->images->count() > 1)
                    <button class="carousel-control-prev" type="button" data-bs-target="#productCarousel" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon"></span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#productCarousel" data-bs-slide="next">
                        <span class="carousel-control-next-icon"></span>
                    </button>
                @endif
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <h1 class="product-title">{{ $product->nom_produit }}</h1>
        
        <!-- Rating -->
        <div class="rating-section mb-3">
            <div class="stars">
                @for($i = 1; $i <= 5; $i++)
                    <i class="fas fa-star {{ $i <= round($avgRating) ? 'star-active' : 'star-inactive' }}"></i>
                @endfor
            </div>
            <span class="rating-count">({{ $reviewsCount }} reviews)</span>
        </div>
        
        <div class="product-price">
            {{ number_format($product->prix, 2) }} DA
        </div>
        
        <div class="stock-info mb-4">
            <strong>Availability:</strong>
            @if($product->nb_rest > 0)
                <span class="stock-badge in-stock">
                    <i class="fas fa-check-circle"></i> In Stock ({{ $product->nb_rest }} items)
                </span>
            @else
                <span class="stock-badge out-stock">
                    <i class="fas fa-times-circle"></i> Out of Stock
                </span>
            @endif
        </div>
        
        <div class="description-section mb-4">
            <h5>Description</h5>
            <p>{{ $product->description }}</p>
        </div>
        
        @if($product->nb_rest > 0)
            <form action="{{ route('cart.add', $product->id) }}" method="POST" class="add-to-cart-form">
                @csrf
                <div class="quantity-selector">
                    <label class="quantity-label">Quantity</label>
                    <input type="number" name="quantity" class="quantity-input" value="1" min="1" max="{{ $product->nb_rest }}">
                </div>
                <button type="submit" class="cart-add-btn">
                    <i class="fas fa-shopping-cart"></i> Add to Cart
                </button>
            </form>
        @endif
        
        <div class="category-info mt-4">
            <strong>Category:</strong>
            <a href="{{ route('categories.show', $product->categorie_id) }}" class="category-link">
                {{ $product->categorie->nom }}
            </a>
        </div>
    </div>
</div>

<!-- Related Products -->
@if($relatedProducts->count() > 0)
<div class="related-section mt-5">
    <div class="section-header">
        <h3>Related Products</h3>
        <div class="header-line"></div>
    </div>
    <div class="related-grid">
        @foreach($relatedProducts as $related)
            <div class="related-card">
                @if($related->images->first())
                    <img src="{{ asset('storage/' . $related->images->first()->image_path) }}" alt="{{ $related->nom_produit }}">
                @else
                    <div class="related-no-image">
                        <i class="fas fa-image fa-3x"></i>
                    </div>
                @endif
                <div class="related-details">
                    <h6>{{ $related->nom_produit }}</h6>
                    <p class="related-price">{{ number_format($related->prix, 2) }} DA</p>
                    <a href="{{ route('products.show', $related->id) }}" class="related-link">View Details</a>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endif

<!-- Reviews Section -->
<div class="reviews-section mt-5">
    <div class="section-header">
        <h3>Customer Reviews</h3>
        <div class="header-line"></div>
    </div>
    
    @auth
        @if($hasPurchased && !$product->stars->where('user_id', auth()->id())->first())
            <div class="review-form-card">
                <h5>Write a Review</h5>
                <form action="{{ route('reviews.store', $product->id) }}" method="POST">
                    @csrf
                    <div class="form-group mb-3">
                        <label class="form-label">Rating</label>
                        <div class="rating-input">
                            @for($i = 5; $i >= 1; $i--)
                                <input type="radio" name="value" value="{{ $i }}" id="star{{ $i }}" required>
                                <label for="star{{ $i }}"><i class="fas fa-star"></i></label>
                            @endfor
                        </div>
                    </div>
                    <div class="form-group mb-3">
                        <label class="form-label">Comment</label>
                        <textarea name="comment" class="form-control" rows="3" placeholder="Share your experience with this product..."></textarea>
                    </div>
                    <button type="submit" class="submit-review-btn">Submit Review</button>
                </form>
            </div>
        @endif
    @endauth
    
    <div class="reviews-list">
        @forelse($product->stars as $review)
            <div class="review-card">
                <div class="review-header">
                    <div>
                        <strong class="reviewer-name">{{ $review->user->name }}</strong>
                        <div class="review-stars">
                            @for($i = 1; $i <= 5; $i++)
                                <i class="fas fa-star {{ $i <= $review->value ? 'star-active' : 'star-inactive' }}"></i>
                            @endfor
                        </div>
                    </div>
                    <small class="review-date">{{ $review->created_at->diffForHumans() }}</small>
                </div>
                @if($review->comment)
                    <p class="review-comment">{{ $review->comment }}</p>
                @endif
                
                @auth
                    @if($review->user_id == auth()->id())
                        <div class="review-actions">
                            <button class="review-edit" onclick="editReview({{ $review->id }})">Edit</button>
                            <form action="{{ route('reviews.destroy', $review->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="review-delete" onclick="return confirm('Delete this review?')">Delete</button>
                            </form>
                        </div>
                    @endif
                @endauth
            </div>
        @empty
            <div class="no-reviews">
                <i class="fas fa-comment fa-3x"></i>
                <p>No reviews yet. Be the first to review this product!</p>
            </div>
        @endforelse
    </div>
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
    
    /* Product Gallery */
    .product-gallery {
        background: var(--dark-gray);
        border-radius: 16px;
        overflow: hidden;
    }
    
    .carousel-inner img {
        height: 450px;
        object-fit: cover;
        width: 100%;
    }
    
    .no-image {
        height: 450px;
        background: var(--dark-gray);
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--text-gray);
    }
    
    .carousel-control-prev-icon,
    .carousel-control-next-icon {
        background-color: rgba(0,0,0,0.5);
        border-radius: 50%;
        padding: 20px;
    }
    
    /* Product Title */
    .product-title {
        color: var(--white);
        font-size: 28px;
        font-weight: 700;
        margin-bottom: 15px;
    }
    
    /* Rating Section */
    .rating-section {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .stars {
        display: flex;
        gap: 3px;
    }
    
    .star-active {
        color: var(--yellow);
    }
    
    .star-inactive {
        color: #444;
    }
    
    .rating-count {
        color: var(--text-gray);
        font-size: 14px;
    }
    
    /* Product Price */
    .product-price {
        font-size: 32px;
        font-weight: 800;
        color: var(--yellow);
        margin: 15px 0;
    }
    
    /* Stock Info */
    .stock-info {
        color: var(--text-gray);
        font-size: 14px;
    }
    
    .stock-badge {
        display: inline-block;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: 600;
        margin-left: 8px;
    }
    
    .in-stock {
        background: rgba(76, 175, 80, 0.2);
        color: #4CAF50;
        border: 1px solid #4CAF50;
    }
    
    .out-stock {
        background: rgba(244, 67, 54, 0.2);
        color: #f44336;
        border: 1px solid #f44336;
    }
    
    /* Description */
    .description-section h5 {
        color: var(--white);
        font-size: 18px;
        font-weight: 600;
        margin-bottom: 10px;
    }
    
    .description-section p {
        color: var(--text-gray);
        line-height: 1.6;
    }
    
    /* Add to Cart Form */
    .add-to-cart-form {
        display: flex;
        gap: 15px;
        align-items: flex-end;
        flex-wrap: wrap;
    }
    
    .quantity-selector {
        display: flex;
        flex-direction: column;
        gap: 5px;
    }
    
    .quantity-label {
        color: var(--white);
        font-size: 14px;
        font-weight: 500;
    }
    
    .quantity-input {
        width: 80px;
        padding: 12px;
        background: var(--dark-gray);
        border: 1px solid #333;
        border-radius: 8px;
        color: var(--white);
        font-size: 16px;
        text-align: center;
    }
    
    .quantity-input:focus {
        outline: none;
        border-color: var(--yellow);
    }
    
    .cart-add-btn {
        background: linear-gradient(135deg, var(--yellow), var(--orange));
        color: var(--black);
        border: none;
        padding: 12px 30px;
        border-radius: 8px;
        font-weight: 700;
        font-size: 16px;
        cursor: pointer;
        transition: opacity 0.2s;
    }
    
    .cart-add-btn:hover {
        opacity: 0.9;
    }
    
    /* Category Info */
    .category-info {
        padding-top: 15px;
        border-top: 1px solid #333;
        color: var(--text-gray);
    }
    
    .category-link {
        color: var(--yellow);
        text-decoration: none;
        margin-left: 8px;
    }
    
    .category-link:hover {
        text-decoration: underline;
    }
    
    /* Related Products */
    .related-section {
        margin-top: 60px;
    }
    
    .section-header {
        margin-bottom: 25px;
    }
    
    .section-header h3 {
        color: var(--white);
        font-size: 24px;
        font-weight: 700;
        margin-bottom: 10px;
    }
    
    .header-line {
        width: 60px;
        height: 3px;
        background: linear-gradient(90deg, var(--yellow), var(--orange));
    }
    
    .related-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
        gap: 20px;
    }
    
    .related-card {
        background: var(--dark-gray);
        border-radius: 12px;
        overflow: hidden;
        transition: transform 0.2s;
    }
    
    .related-card:hover {
        transform: translateY(-3px);
    }
    
    .related-card img {
        width: 100%;
        height: 180px;
        object-fit: cover;
    }
    
    .related-no-image {
        height: 180px;
        background: var(--black);
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--text-gray);
    }
    
    .related-details {
        padding: 12px;
    }
    
    .related-details h6 {
        color: var(--white);
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 5px;
    }
    
    .related-price {
        color: var(--yellow);
        font-size: 16px;
        font-weight: 700;
        margin-bottom: 10px;
    }
    
    .related-link {
        display: inline-block;
        background: transparent;
        border: 1px solid var(--yellow);
        color: var(--yellow);
        padding: 5px 12px;
        border-radius: 6px;
        font-size: 12px;
        text-decoration: none;
        transition: all 0.2s;
    }
    
    .related-link:hover {
        background: var(--yellow);
        color: var(--black);
    }
    
    /* Reviews Section */
    .reviews-section {
        margin-top: 60px;
    }
    
    .review-form-card {
        background: var(--dark-gray);
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 30px;
    }
    
    .review-form-card h5 {
        color: var(--white);
        margin-bottom: 15px;
    }
    
    .form-label {
        color: var(--white);
        font-weight: 500;
        margin-bottom: 8px;
        display: block;
    }
    
    .form-control {
        width: 100%;
        padding: 10px;
        background: var(--black);
        border: 1px solid #333;
        border-radius: 8px;
        color: var(--white);
    }
    
    .form-control:focus {
        outline: none;
        border-color: var(--yellow);
    }
    
    .rating-input {
        display: flex;
        flex-direction: row-reverse;
        justify-content: flex-end;
        gap: 5px;
    }
    
    .rating-input input {
        display: none;
    }
    
    .rating-input label {
        cursor: pointer;
        font-size: 24px;
        color: #444;
        transition: color 0.2s;
    }
    
    .rating-input input:checked ~ label,
    .rating-input label:hover,
    .rating-input label:hover ~ label {
        color: var(--yellow);
    }
    
    .submit-review-btn {
        background: linear-gradient(135deg, var(--yellow), var(--orange));
        color: var(--black);
        border: none;
        padding: 10px 24px;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
    }
    
    .submit-review-btn:hover {
        opacity: 0.9;
    }
    
    .reviews-list {
        display: flex;
        flex-direction: column;
        gap: 15px;
    }
    
    .review-card {
        background: var(--dark-gray);
        border-radius: 12px;
        padding: 20px;
    }
    
    .review-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        flex-wrap: wrap;
        margin-bottom: 10px;
    }
    
    .reviewer-name {
        color: var(--white);
        font-size: 16px;
    }
    
    .review-stars {
        margin-top: 5px;
    }
    
    .review-date {
        color: var(--text-gray);
        font-size: 12px;
    }
    
    .review-comment {
        color: var(--text-gray);
        line-height: 1.5;
        margin: 10px 0;
    }
    
    .review-actions {
        display: flex;
        gap: 10px;
        margin-top: 10px;
    }
    
    .review-edit,
    .review-delete {
        background: transparent;
        border: none;
        color: var(--yellow);
        font-size: 13px;
        cursor: pointer;
        padding: 0;
    }
    
    .review-delete {
        color: #f44336;
    }
    
    .no-reviews {
        text-align: center;
        padding: 40px;
        background: var(--dark-gray);
        border-radius: 12px;
    }
    
    .no-reviews i {
        color: var(--yellow);
        margin-bottom: 10px;
    }
    
    .no-reviews p {
        color: var(--text-gray);
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .carousel-inner img,
        .no-image {
            height: 300px;
        }
        
        .product-title {
            font-size: 22px;
        }
        
        .product-price {
            font-size: 24px;
        }
        
        .related-grid {
            grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
        }
        
        .add-to-cart-form {
            flex-direction: column;
            align-items: stretch;
        }
        
        .quantity-selector {
            width: 100%;
        }
        
        .quantity-input {
            width: 100%;
        }
    }
</style>
@endpush