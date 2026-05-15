@extends('layouts.app')

@section('title', 'All Categories')

@section('content')
<div class="categories-container">
    <div class="categories-header">
        <h1>Shop by Category</h1>
        <div class="header-line"></div>
        <p class="header-subtitle">Discover our curated collections for every style and occasion</p>
    </div>
    
    <div class="categories-grid">
        @foreach($categories as $category)
            <a href="{{ route('categories.show', $category->id) }}" class="category-card">
                <div class="category-icon">
                    <i class="fas fa-tag"></i>
                </div>
                <h3 class="category-name">{{ $category->nom }}</h3>
                @if($category->description)
                    <p class="category-desc">{{ Str::limit($category->description, 60) }}</p>
                @endif
                <div class="category-footer">
                    <span class="product-count">{{ $category->produits_count ?? 0 }} products</span>
                    <i class="fas fa-arrow-right explore-icon"></i>
                </div>
            </a>
        @endforeach
    </div>
    
    @if($categories->isEmpty())
        <div class="no-categories">
            <i class="fas fa-tags fa-4x"></i>
            <h3>No Categories Found</h3>
            <p>Categories will appear here once added.</p>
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
    
    .categories-container {
        max-width: 1400px;
        margin: 0 auto;
        padding: 20px 0;
    }
    
    /* Header Section */
    .categories-header {
        text-align: center;
        margin-bottom: 50px;
    }
    
    .categories-header h1 {
        color: var(--white);
        font-size: 36px;
        font-weight: 800;
        margin-bottom: 15px;
    }
    
    .header-line {
        width: 80px;
        height: 3px;
        background: linear-gradient(90deg, var(--yellow), var(--orange));
        margin: 0 auto 20px;
    }
    
    .header-subtitle {
        color: var(--text-gray);
        font-size: 16px;
        max-width: 600px;
        margin: 0 auto;
    }
    
    /* Categories Grid */
    .categories-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 25px;
    }
    
    /* Category Card */
    .category-card {
        background: var(--dark-gray);
        border-radius: 20px;
        padding: 30px 20px;
        text-align: center;
        text-decoration: none;
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        border: 1px solid rgba(255, 215, 0, 0.1);
        display: block;
    }
    
    .category-card:hover {
        transform: translateY(-8px);
        border-color: rgba(255, 215, 0, 0.4);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
        text-decoration: none;
    }
    
    .category-icon {
        width: 80px;
        height: 80px;
        background: linear-gradient(135deg, rgba(255, 215, 0, 0.1), rgba(255, 140, 0, 0.05));
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
        transition: all 0.3s ease;
    }
    
    .category-icon i {
        font-size: 40px;
        background: linear-gradient(135deg, var(--yellow), var(--orange));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }
    
    .category-card:hover .category-icon {
        transform: scale(1.1);
    }
    
    .category-name {
        color: var(--white);
        font-size: 20px;
        font-weight: 700;
        margin-bottom: 12px;
        transition: color 0.3s ease;
    }
    
    .category-card:hover .category-name {
        color: var(--yellow);
    }
    
    .category-desc {
        color: var(--text-gray);
        font-size: 13px;
        line-height: 1.5;
        margin-bottom: 20px;
    }
    
    .category-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding-top: 15px;
        border-top: 1px solid rgba(255, 215, 0, 0.1);
    }
    
    .product-count {
        color: var(--yellow);
        font-size: 13px;
        font-weight: 600;
    }
    
    .explore-icon {
        color: var(--yellow);
        font-size: 14px;
        opacity: 0;
        transform: translateX(-10px);
        transition: all 0.3s ease;
    }
    
    .category-card:hover .explore-icon {
        opacity: 1;
        transform: translateX(0);
    }
    
    /* No Categories State */
    .no-categories {
        text-align: center;
        padding: 80px 20px;
        background: var(--dark-gray);
        border-radius: 20px;
    }
    
    .no-categories i {
        color: var(--yellow);
        margin-bottom: 20px;
    }
    
    .no-categories h3 {
        color: var(--white);
        font-size: 24px;
        font-weight: 700;
        margin-bottom: 10px;
    }
    
    .no-categories p {
        color: var(--text-gray);
    }
    
    /* Simple fade-in animation for cards */
    .category-card {
        animation: fadeInUp 0.5s ease forwards;
        opacity: 0;
    }
    
    .category-card:nth-child(1) { animation-delay: 0.05s; }
    .category-card:nth-child(2) { animation-delay: 0.10s; }
    .category-card:nth-child(3) { animation-delay: 0.15s; }
    .category-card:nth-child(4) { animation-delay: 0.20s; }
    .category-card:nth-child(5) { animation-delay: 0.25s; }
    .category-card:nth-child(6) { animation-delay: 0.30s; }
    .category-card:nth-child(7) { animation-delay: 0.35s; }
    .category-card:nth-child(8) { animation-delay: 0.40s; }
    .category-card:nth-child(9) { animation-delay: 0.45s; }
    .category-card:nth-child(10) { animation-delay: 0.50s; }
    .category-card:nth-child(11) { animation-delay: 0.55s; }
    .category-card:nth-child(12) { animation-delay: 0.60s; }
    
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    /* Responsive */
    @media (max-width: 992px) {
        .categories-grid {
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
        }
        
        .categories-header h1 {
            font-size: 30px;
        }
        
        .category-card {
            padding: 25px 15px;
        }
        
        .category-icon {
            width: 70px;
            height: 70px;
        }
        
        .category-icon i {
            font-size: 35px;
        }
        
        .category-name {
            font-size: 18px;
        }
    }
    
    @media (max-width: 768px) {
        .categories-container {
            padding: 15px;
        }
        
        .categories-header {
            margin-bottom: 30px;
        }
        
        .categories-header h1 {
            font-size: 26px;
        }
        
        .header-subtitle {
            font-size: 14px;
            padding: 0 20px;
        }
        
        .categories-grid {
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 15px;
        }
        
        .category-card {
            padding: 20px 15px;
        }
        
        .category-icon {
            width: 60px;
            height: 60px;
            margin-bottom: 15px;
        }
        
        .category-icon i {
            font-size: 30px;
        }
        
        .category-name {
            font-size: 16px;
            margin-bottom: 8px;
        }
        
        .category-desc {
            font-size: 12px;
            margin-bottom: 15px;
        }
        
        .product-count {
            font-size: 12px;
        }
    }
    
    @media (max-width: 480px) {
        .categories-grid {
            grid-template-columns: 1fr;
        }
        
        .category-card {
            max-width: 100%;
        }
    }
</style>
@endpush