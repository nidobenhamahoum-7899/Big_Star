@extends('layouts.app')

@section('title', $product->nom_produit)

@section('content')
<div class="row">
    <div class="col-md-6">
        <!-- Product Images -->
        <div id="productCarousel" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">
                @forelse($product->images as $key => $image)
                    <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
                        <img src="{{ asset('storage/' . $image->image_path) }}" 
                             class="d-block w-100" alt="{{ $product->nom_produit }}"
                             style="height: 400px; object-fit: cover;">
                    </div>
                @empty
                    <div class="carousel-item active">
                        <div class="bg-secondary text-white d-flex align-items-center justify-content-center" 
                             style="height: 400px;">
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
    
    <div class="col-md-6">
        <h1>{{ $product->nom_produit }}</h1>
        
        <!-- Rating -->
        <div class="mb-2">
            @for($i = 1; $i <= 5; $i++)
                <i class="fas fa-star {{ $i <= round($avgRating) ? 'text-warning' : 'text-secondary' }}"></i>
            @endfor
            <span class="text-muted">({{ $reviewsCount }} reviews)</span>
        </div>
        
        <h3 class="text-primary mb-3">{{ number_format($product->prix, 2) }} DA</h3>
        
        <div class="mb-3">
            <strong>Availability:</strong>
            <span class="badge {{ $product->nb_rest > 0 ? 'bg-success' : 'bg-danger' }}">
                {{ $product->nb_rest > 0 ? "In Stock ({$product->nb_rest} items)" : 'Out of Stock' }}
            </span>
        </div>
        
        <div class="mb-4">
            <h5>Description</h5>
            <p>{{ $product->description }}</p>
        </div>
        
        @if($product->nb_rest > 0)
            <form action="{{ route('cart.add', $product->id) }}" method="POST" class="mb-3">
                @csrf
                <div class="row g-3">
                    <div class="col-auto">
                        <label class="form-label">Quantity</label>
                        <input type="number" name="quantity" class="form-control" value="1" min="1" max="{{ $product->nb_rest }}" style="width: 100px;">
                    </div>
                    <div class="col-auto align-self-end">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="fas fa-shopping-cart"></i> Add to Cart
                        </button>
                    </div>
                </div>
            </form>
        @endif
        
        <div class="mt-4">
            <strong>Category:</strong>
            <a href="{{ route('categories.show', $product->categorie_id) }}" class="text-decoration-none">
                {{ $product->categorie->nom }}
            </a>
        </div>
    </div>
</div>

<!-- Related Products -->
@if($relatedProducts->count() > 0)
<div class="row mt-5">
    <div class="col-12">
        <h3>Related Products</h3>
        <hr>
    </div>
    @foreach($relatedProducts as $related)
        <div class="col-md-3 mb-4">
            <div class="card h-100">
                @if($related->images->first())
                    <img src="{{ asset('storage/' . $related->images->first()->image_path) }}" 
                         class="card-img-top" alt="{{ $related->nom_produit }}"
                         style="height: 200px; object-fit: cover;">
                @endif
                <div class="card-body">
                    <h6 class="card-title">{{ $related->nom_produit }}</h6>
                    <p class="card-text text-primary">{{ number_format($related->prix, 2) }} DA</p>
                    <a href="{{ route('products.show', $related->id) }}" class="btn btn-sm btn-outline-primary">
                        View Details
                    </a>
                </div>
            </div>
        </div>
    @endforeach
</div>
@endif

<!-- Reviews Section -->
<div class="row mt-5">
    <div class="col-12">
        <h3>Customer Reviews</h3>
        <hr>
        
        @auth
            @if($hasPurchased && !$product->stars->where('user_id', auth()->id())->first())
                <div class="card mb-4">
                    <div class="card-body">
                        <h5>Write a Review</h5>
                        <form action="{{ route('reviews.store', $product->id) }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Rating</label>
                                <div class="rating-input">
                                    @for($i = 5; $i >= 1; $i--)
                                        <input type="radio" name="value" value="{{ $i }}" id="star{{ $i }}" required>
                                        <label for="star{{ $i }}"><i class="fas fa-star"></i></label>
                                    @endfor
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Comment</label>
                                <textarea name="comment" class="form-control" rows="3"></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary">Submit Review</button>
                        </form>
                    </div>
                </div>
            @endif
        @endauth
        
        @forelse($product->stars as $review)
            <div class="card mb-3">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <strong>{{ $review->user->name }}</strong>
                            <div class="text-warning">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="fas fa-star {{ $i <= $review->value ? 'text-warning' : 'text-secondary' }}"></i>
                                @endfor
                            </div>
                        </div>
                        <small class="text-muted">{{ $review->created_at->diffForHumans() }}</small>
                    </div>
                    @if($review->comment)
                        <p class="mt-2">{{ $review->comment }}</p>
                    @endif
                    
                    @auth
                        @if($review->user_id == auth()->id())
                            <div class="mt-2">
                                <button class="btn btn-sm btn-outline-secondary" onclick="editReview({{ $review->id }})">Edit</button>
                                <form action="{{ route('reviews.destroy', $review->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this review?')">Delete</button>
                                </form>
                            </div>
                        @endif
                    @endauth
                </div>
            </div>
        @empty
            <p class="text-muted">No reviews yet. Be the first to review this product!</p>
        @endforelse
    </div>
</div>
@endsection

@push('styles')
<style>
    .rating-input {
        display: flex;
        flex-direction: row-reverse;
        justify-content: flex-end;
    }
    .rating-input input {
        display: none;
    }
    .rating-input label {
        cursor: pointer;
        font-size: 1.5rem;
        color: #ddd;
        margin-right: 5px;
    }
    .rating-input input:checked ~ label,
    .rating-input label:hover,
    .rating-input label:hover ~ label {
        color: #ffc107;
    }
</style>
@endpush