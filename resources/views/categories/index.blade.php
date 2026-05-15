@extends('layouts.app')

@section('title', 'All Categories')

@section('content')
<div class="row">
    <div class="col-md-12">
        <h1 class="mb-4">Shop by Category</h1>
        
        <div class="row">
            @foreach($categories as $category)
                <div class="col-md-3 mb-4">
                    <a href="{{ route('categories.show', $category->id) }}" class="text-decoration-none">
                        <div class="card category-card h-100">
                            <div class="card-body text-center">
                                <i class="fas fa-tags fa-3x text-primary mb-3"></i>
                                <h5 class="card-title">{{ $category->nom }}</h5>
                                @if($category->description)
                                    <p class="card-text small text-muted">{{ Str::limit($category->description, 60) }}</p>
                                @endif
                                <p class="text-info mb-0">{{ $category->produits_count ?? 0 }} products</p>
                            </div>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .category-card {
        transition: transform 0.3s, box-shadow 0.3s;
        cursor: pointer;
    }
    
    .category-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }
    
    .category-card .card-body {
        color: #333;
    }
</style>
@endpush