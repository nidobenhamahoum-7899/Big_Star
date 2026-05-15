<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Big Star Classic - Your Style, Your Store</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <style>
        :root {
            --primary: #FFD700;
            --primary-dark: #FF8C00;
            --primary-darker: #FF6B00;
            --dark: #0A0A0A;
            --darker: #000000;
            --gray: #1A1A1A;
            --light-gray: #2A2A2A;
            --white: #FFFFFF;
            --text-gray: #B0B0B0;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--darker);
            color: var(--white);
            overflow-x: hidden;
        }
        
        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }
        
        ::-webkit-scrollbar-track {
            background: var(--gray);
        }
        
        ::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            border-radius: 4px;
        }
        
        /* Glassmorphism Effects */
        .glass {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 215, 0, 0.1);
        }
        
        .glass-card {
            background: rgba(26, 26, 26, 0.8);
            backdrop-filter: blur(12px);
            border-radius: 24px;
            border: 1px solid rgba(255, 215, 0, 0.15);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        
        .glass-card:hover {
            transform: translateY(-8px);
            border-color: rgba(255, 215, 0, 0.4);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
        }
        
        /* Navigation */
        .navbar {
            background: rgba(0, 0, 0, 0.9);
            backdrop-filter: blur(20px);
            padding: 15px 0;
            transition: all 0.3s ease;
        }
        
        .navbar.scrolled {
            padding: 10px 0;
            background: rgba(0, 0, 0, 0.95);
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.3);
        }
        
        .nav-link {
            color: var(--white) !important;
            font-weight: 500;
            margin: 0 10px;
            transition: all 0.3s ease;
            position: relative;
        }
        
        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 50%;
            transform: translateX(-50%);
            width: 0;
            height: 2px;
            background: linear-gradient(90deg, var(--primary), var(--primary-dark));
            transition: width 0.3s ease;
        }
        
        .nav-link:hover::after {
            width: 80%;
        }
        
        /* Buttons */
        .btn-primary-custom {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: var(--darker);
            font-weight: 700;
            padding: 12px 32px;
            border-radius: 50px;
            border: none;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .btn-primary-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(255, 215, 0, 0.3);
            color: var(--darker);
        }
        
        .btn-outline-custom {
            background: transparent;
            border: 2px solid var(--primary);
            color: var(--primary);
            font-weight: 700;
            padding: 12px 32px;
            border-radius: 50px;
            transition: all 0.3s ease;
        }
        
        .btn-outline-custom:hover {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: var(--darker);
            border-color: transparent;
            transform: translateY(-2px);
        }
        
        /* Hero Section */
        .hero {
            min-height: 100vh;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }
        
        .hero-bg {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 0;
        }
        
        .hero-bg img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .hero-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(0,0,0,0.6) 0%, rgba(0,0,0,0.4) 100%);
            z-index: 1;
        }
        
        .hero-content {
            position: relative;
            z-index: 2;
            text-align: center;
            width: 100%;
        }
        
        /* Section Headers */
        .section-header {
            text-align: center;
            margin-bottom: 60px;
        }
        
        .section-badge {
            display: inline-block;
            padding: 6px 16px;
            background: rgba(255, 215, 0, 0.1);
            border: 1px solid rgba(255, 215, 0, 0.3);
            border-radius: 50px;
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--primary);
            margin-bottom: 20px;
        }
        
        .section-title {
            font-size: 2.8rem;
            font-weight: 800;
            margin-bottom: 20px;
            background: linear-gradient(135deg, var(--white), var(--primary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .section-subtitle {
            color: var(--text-gray);
            font-size: 1.1rem;
            max-width: 700px;
            margin: 0 auto;
        }
        
        /* Feature Cards */
        .feature-card {
            text-align: center;
            padding: 40px 20px;
            background: linear-gradient(135deg, rgba(255,215,0,0.05), rgba(255,140,0,0.02));
            border-radius: 20px;
            transition: all 0.3s ease;
        }
        
        .feature-card:hover {
            transform: translateY(-5px);
            background: linear-gradient(135deg, rgba(255,215,0,0.1), rgba(255,140,0,0.05));
        }
        
        .feature-icon {
            width: 80px;
            height: 80px;
            margin: 0 auto 20px;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            color: var(--darker);
        }
        
        /* Category Cards */
        .category-card {
            background: linear-gradient(135deg, rgba(255,215,0,0.05), rgba(255,140,0,0.02));
            border-radius: 20px;
            padding: 30px;
            text-align: center;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        
        .category-card:hover {
            transform: translateY(-5px);
            background: linear-gradient(135deg, rgba(255,215,0,0.1), rgba(255,140,0,0.05));
        }
        
        .category-icon {
            width: 70px;
            height: 70px;
            margin: 0 auto 20px;
            background: rgba(255, 215, 0, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            color: var(--primary);
        }
        
        /* Product Cards */
        .product-card {
            background: var(--gray);
            border-radius: 20px;
            overflow: hidden;
            transition: all 0.4s ease;
            cursor: pointer;
        }
        
        .product-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
        }
        
        .product-image {
            height: 300px;
            overflow: hidden;
            position: relative;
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
            top: 15px;
            left: 15px;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: var(--darker);
            padding: 4px 12px;
            border-radius: 50px;
            font-size: 0.75rem;
            font-weight: 700;
            z-index: 1;
        }
        
        .product-info {
            padding: 20px;
        }
        
        .product-price {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--primary);
        }
        
        /* Stats Section */
        .stat-card {
            text-align: center;
            padding: 30px;
            background: linear-gradient(135deg, rgba(255,215,0,0.05), rgba(255,140,0,0.02));
            border-radius: 20px;
        }
        
        .stat-number {
            font-size: 3rem;
            font-weight: 800;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        /* Testimonial Cards */
        .testimonial-card {
            padding: 30px;
            background: var(--gray);
            border-radius: 20px;
            margin: 20px 0;
        }
        
        .testimonial-avatar {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: var(--darker);
        }
        
        .testimonial-stars {
            color: var(--primary);
            margin-bottom: 15px;
        }
        
        /* Newsletter */
        .newsletter-section {
            background: linear-gradient(135deg, var(--gray), var(--darker));
            border-radius: 30px;
            padding: 60px;
        }
        
        .newsletter-input {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 215, 0, 0.2);
            border-radius: 50px;
            padding: 15px 25px;
            color: var(--white);
        }
        
        .newsletter-input:focus {
            background: rgba(255, 255, 255, 0.15);
            border-color: var(--primary);
            outline: none;
            color: var(--white);
        }
        
        /* Footer */
        .footer {
            background: var(--darker);
            padding: 60px 0 30px;
            border-top: 1px solid rgba(255, 215, 0, 0.1);
        }
        
        .social-icons a {
            width: 40px;
            height: 40px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: rgba(255, 215, 0, 0.1);
            border-radius: 50%;
            margin-right: 10px;
            transition: all 0.3s ease;
        }
        
        .social-icons a:hover {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            transform: translateY(-3px);
        }
        
        .social-icons a:hover i {
            color: var(--darker);
        }
        
        /* Back to top button */
        .back-to-top {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
            z-index: 100;
        }
        
        .back-to-top.show {
            opacity: 1;
            visibility: visible;
        }
        
        .back-to-top:hover {
            transform: translateY(-5px);
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .section-title {
                font-size: 2rem;
            }
            .newsletter-section {
                padding: 30px;
            }
            .stat-number {
                font-size: 2rem;
            }
        }
        
        /* Animations */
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
    </style>
</head>
<body>

<!-- Navigation -->
<nav class="navbar navbar-expand-lg fixed-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#" style="font-size: 1.5rem;">
            <i class="fas fa-star text-warning"></i> 
            <span style="background: linear-gradient(135deg, var(--primary), var(--primary-dark)); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">BIG STAR</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon" style="filter: invert(1);"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item"><a class="nav-link" href="#home">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="#products">Products</a></li>
                <li class="nav-item"><a class="nav-link" href="#categories">Categories</a></li>
                <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
                <li class="nav-item"><a class="nav-link" href="#testimonials">Reviews</a></li>
                <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
            </ul>
            <div class="d-flex">
                @auth
                    <a href="{{ route('dashboard') }}" class="btn btn-outline-custom me-2">Dashboard</a>
                    <a href="{{ route('cart.index') }}" class="btn btn-primary-custom">
                        <i class="fas fa-shopping-cart"></i> Cart
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline-custom me-2">Login</a>
                    <a href="{{ route('register') }}" class="btn btn-primary-custom">Register</a>
                @endauth
            </div>
        </div>
    </div>
</nav>

<!-- Hero Section -->
<section id="home" class="hero">
    <div class="hero-bg">
        <img src="{{ asset('images/logo.png') }}" alt="Big Star Classic">
        <div class="hero-overlay"></div>
    </div>
    <div class="container hero-content">
        <div class="row">
            <div class="col-lg-8 mx-auto text-center" data-aos="zoom-in-up">
                <h1 class="display-1 fw-bold mb-4" style="font-size: 5rem;">
                    <span style="background: linear-gradient(135deg, var(--primary), var(--primary-dark)); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
                        BIG STAR
                    </span>
                </h1>
                <p class="lead mb-4" style="font-size: 1.5rem; letter-spacing: 5px;">CLASSIC YOUR STORE</p>
                <p class="mb-5" style="font-size: 1.1rem; color: var(--text-gray);">Discover premium quality fashion at affordable prices</p>
                <div>
                    <a href="#products" class="btn btn-primary-custom me-3">
                        <i class="fas fa-shopping-bag me-2"></i> Shop Now
                    </a>
                    <a href="#about" class="btn btn-outline-custom">
                        <i class="fas fa-play me-2"></i> Watch Story
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-3" data-aos="fade-up">
                <div class="feature-card">
                    <div class="feature-icon mx-auto">
                        <i class="fas fa-truck"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Free Delivery</h5>
                    <p class="text-muted small">On orders over 5000 DA</p>
                </div>
            </div>
            <div class="col-md-3" data-aos="fade-up" data-aos-delay="100">
                <div class="feature-card">
                    <div class="feature-icon mx-auto">
                        <i class="fas fa-undo-alt"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Easy Returns</h5>
                    <p class="text-muted small">30 days return policy</p>
                </div>
            </div>
            <div class="col-md-3" data-aos="fade-up" data-aos-delay="200">
                <div class="feature-card">
                    <div class="feature-icon mx-auto">
                        <i class="fas fa-lock"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Secure Payment</h5>
                    <p class="text-muted small">100% secure transactions</p>
                </div>
            </div>
            <div class="col-md-3" data-aos="fade-up" data-aos-delay="300">
                <div class="feature-card">
                    <div class="feature-icon mx-auto">
                        <i class="fas fa-headset"></i>
                    </div>
                    <h5 class="fw-bold mb-2">24/7 Support</h5>
                    <p class="text-muted small">Dedicated service team</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Categories Section -->
<section id="categories" class="py-5">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <span class="section-badge">Shop by Category</span>
            <h2 class="section-title">Browse Collections</h2>
            <p class="section-subtitle">Discover our carefully curated categories for every style and occasion</p>
        </div>
        <div class="row g-4">
            @forelse($categories as $category)
            <div class="col-md-3" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                <a href="{{ route('categories.show', $category->id) }}" class="text-decoration-none">
                    <div class="category-card">
                        <div class="category-icon mx-auto">
                            <i class="fas fa-tag"></i>
                        </div>
                        <h5 class="fw-bold mb-2 text-white">{{ $category->nom }}</h5>
                        <p class="text-muted small mb-0">{{ $category->produits_count }} products</p>
                    </div>
                </a>
            </div>
            @empty
            <div class="col-12 text-center">
                <p class="text-muted">No categories found</p>
            </div>
            @endforelse
        </div>
    </div>
</section>

<!-- Featured Products -->
<section id="products" class="py-5">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <span class="section-badge">Best Sellers</span>
            <h2 class="section-title">Featured Products</h2>
            <p class="section-subtitle">Our most popular items loved by customers</p>
        </div>
        <div class="row g-4">
            @forelse($featuredProducts as $product)
            <div class="col-md-3" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                <div class="product-card">
                    <div class="product-image">
                        @if($product->images->first())
                            <img src="{{ asset('storage/' . $product->images->first()->image_path) }}" alt="{{ $product->nom_produit }}">
                        @else
                            <img src="https://placehold.co/400x500/1a1a1a/FFD700?text=BIG+STAR" alt="{{ $product->nom_produit }}">
                        @endif
                        <div class="product-badge">NEW</div>
                    </div>
                    <div class="product-info">
                        <h6 class="fw-bold mb-2">{{ $product->nom_produit }}</h6>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="product-price">{{ number_format($product->prix, 2) }} DA</span>
                            <form action="{{ route('cart.add', $product->id) }}" method="POST" class="d-inline">
                                @csrf
                                <input type="hidden" name="quantity" value="1">
                                <button type="submit" class="btn btn-primary-custom btn-sm">
                                    <i class="fas fa-shopping-cart"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center">
                <p class="text-muted">No products found</p>
            </div>
            @endforelse
        </div>
        <div class="text-center mt-5" data-aos="fade-up">
            <a href="{{ route('products.index') }}" class="btn btn-outline-custom px-5 py-3">
                View All Products <i class="fas fa-arrow-right ms-2"></i>
            </a>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-3" data-aos="flip-left">
                <div class="stat-card">
                    <div class="stat-number">1000+</div>
                    <p class="mt-2 text-muted">Happy Customers</p>
                </div>
            </div>
            <div class="col-md-3" data-aos="flip-left" data-aos-delay="100">
                <div class="stat-card">
                    <div class="stat-number">{{ $featuredProducts->count() }}+</div>
                    <p class="mt-2 text-muted">Products</p>
                </div>
            </div>
            <div class="col-md-3" data-aos="flip-left" data-aos-delay="200">
                <div class="stat-card">
                    <div class="stat-number">{{ $categories->count() }}+</div>
                    <p class="mt-2 text-muted">Categories</p>
                </div>
            </div>
            <div class="col-md-3" data-aos="flip-left" data-aos-delay="300">
                <div class="stat-card">
                    <div class="stat-number">4.8</div>
                    <p class="mt-2 text-muted">Average Rating</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- About Section -->
<section id="about" class="py-5">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6" data-aos="fade-right">
                <span class="section-badge">Our Story</span>
                <h2 class="section-title" style="text-align: left;">About Big Star Classic</h2>
                <p class="text-muted mb-4">Your premier destination for classic fashion and timeless style.</p>
                <p class="mb-4">At Big Star Classic, we believe that clothing is more than just fabric - it's an expression of personality. Since our founding, we've been dedicated to bringing you the finest quality apparel that combines elegance with modern trends.</p>
                <p class="mb-4">Every piece in our collection is carefully selected to ensure premium quality, comfort, and style. We work directly with trusted manufacturers to bring you the best value without compromising on quality.</p>
                <div class="row g-3 mt-4">
                    <div class="col-6">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-check-circle text-warning me-2"></i>
                            <span>Premium Quality</span>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-check-circle text-warning me-2"></i>
                            <span>Affordable Prices</span>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-check-circle text-warning me-2"></i>
                            <span>Fast Delivery</span>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-check-circle text-warning me-2"></i>
                            <span>Easy Returns</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <div class="glass-card p-5">
                    <i class="fas fa-star fa-3x text-warning mb-4"></i>
                    <h3 class="mb-4">Why Choose Us?</h3>
                    <div class="mb-4">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Quality Products</span>
                            <span class="text-warning">98%</span>
                        </div>
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar bg-warning" style="width: 98%"></div>
                        </div>
                    </div>
                    <div class="mb-4">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Customer Satisfaction</span>
                            <span class="text-warning">95%</span>
                        </div>
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar bg-warning" style="width: 95%"></div>
                        </div>
                    </div>
                    <div class="mb-4">
                        <div class="d-flex justify-content-between mb-2">
                            <span>On-Time Delivery</span>
                            <span class="text-warning">92%</span>
                        </div>
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar bg-warning" style="width: 92%"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials Section -->
<section id="testimonials" class="py-5">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <span class="section-badge">Testimonials</span>
            <h2 class="section-title">What Our Customers Say</h2>
            <p class="section-subtitle">Join thousands of satisfied customers who love shopping with us</p>
        </div>
        <div class="row g-4">
            <div class="col-md-4" data-aos="fade-up">
                <div class="testimonial-card">
                    <div class="testimonial-stars">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                    </div>
                    <p class="mb-4">"Amazing quality! The clothes are exactly as shown and the fabric is premium. Will definitely shop again!"</p>
                    <div class="d-flex align-items-center">
                        <div class="testimonial-avatar me-3">
                            <i class="fas fa-user"></i>
                        </div>
                        <div>
                            <h6 class="mb-0">Sarah Ahmed</h6>
                            <small class="text-muted">Verified Buyer</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                <div class="testimonial-card">
                    <div class="testimonial-stars">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                    </div>
                    <p class="mb-4">"Fast delivery and excellent customer service. The traditional wear collection is stunning!"</p>
                    <div class="d-flex align-items-center">
                        <div class="testimonial-avatar me-3">
                            <i class="fas fa-user"></i>
                        </div>
                        <div>
                            <h6 class="mb-0">Mohamed Benali</h6>
                            <small class="text-muted">Verified Buyer</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                <div class="testimonial-card">
                    <div class="testimonial-stars">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                    </div>
                    <p class="mb-4">"Best shopping experience! The prices are affordable and the quality is top-notch. Highly recommend!"</p>
                    <div class="d-flex align-items-center">
                        <div class="testimonial-avatar me-3">
                            <i class="fas fa-user"></i>
                        </div>
                        <div>
                            <h6 class="mb-0">Fatima Zahra</h6>
                            <small class="text-muted">Verified Buyer</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Newsletter Section -->
<section class="py-5">
    <div class="container">
        <div class="newsletter-section" data-aos="zoom-in">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <h3 class="fw-bold mb-2">Subscribe to Our Newsletter</h3>
                    <p class="text-muted mb-0">Get exclusive offers and the latest updates</p>
                </div>
                <div class="col-lg-6">
                    <form class="d-flex gap-3 flex-wrap">
                        <input type="email" class="newsletter-input flex-grow-1" placeholder="Your email address">
                        <button type="submit" class="btn btn-primary-custom">Subscribe</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Contact Section -->
<section id="contact" class="py-5">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <span class="section-badge">Contact Us</span>
            <h2 class="section-title">Get In Touch</h2>
            <p class="section-subtitle">We'd love to hear from you. Reach out anytime!</p>
        </div>
        <div class="row g-4">
            <div class="col-md-4" data-aos="zoom-in">
                <div class="glass-card text-center p-4">
                    <div class="feature-icon mx-auto mb-3">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <h5 class="fw-bold">Visit Us</h5>
                    <p class="text-muted mb-0">Algiers, Algeria</p>
                </div>
            </div>
            <div class="col-md-4" data-aos="zoom-in" data-aos-delay="100">
                <div class="glass-card text-center p-4">
                    <div class="feature-icon mx-auto mb-3">
                        <i class="fas fa-phone-alt"></i>
                    </div>
                    <h5 class="fw-bold">Call Us</h5>
                    <p class="text-muted mb-0">+213 555 123 456</p>
                </div>
            </div>
            <div class="col-md-4" data-aos="zoom-in" data-aos-delay="200">
                <div class="glass-card text-center p-4">
                    <div class="feature-icon mx-auto mb-3">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <h5 class="fw-bold">Email Us</h5>
                    <p class="text-muted mb-0">info@bigstarclassic.com</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="footer">
    <div class="container">
        <div class="row">
            <div class="col-lg-4 mb-4">
                <h4 class="mb-3">
                    <i class="fas fa-star text-warning"></i> 
                    <span style="background: linear-gradient(135deg, var(--primary), var(--primary-dark)); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">BIG STAR</span>
                </h4>
                <p class="text-muted">Your premier destination for classic fashion and timeless style. Quality clothing at affordable prices.</p>
                <div class="social-icons mt-4">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>
            <div class="col-lg-2 mb-4">
                <h5 class="mb-3">Quick Links</h5>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="#home" class="text-muted text-decoration-none">Home</a></li>
                    <li class="mb-2"><a href="#products" class="text-muted text-decoration-none">Products</a></li>
                    <li class="mb-2"><a href="#about" class="text-muted text-decoration-none">About</a></li>
                    <li class="mb-2"><a href="#contact" class="text-muted text-decoration-none">Contact</a></li>
                </ul>
            </div>
            <div class="col-lg-3 mb-4">
                <h5 class="mb-3">Categories</h5>
                <ul class="list-unstyled">
                    @foreach($categories->take(5) as $category)
                    <li class="mb-2"><a href="{{ route('categories.show', $category->id) }}" class="text-muted text-decoration-none">{{ $category->nom }}</a></li>
                    @endforeach
                </ul>
            </div>
            <div class="col-lg-3 mb-4">
                <h5 class="mb-3">Working Hours</h5>
                <ul class="list-unstyled text-muted">
                    <li>Monday - Friday: 9AM - 9PM</li>
                    <li>Saturday: 10AM - 8PM</li>
                    <li>Sunday: Closed</li>
                </ul>
            </div>
        </div>
        <hr class="bg-muted">
        <div class="text-center text-muted">
            <small>&copy; 2024 BIG STAR CLASSIC. All rights reserved.</small>
        </div>
    </div>
</footer>

<!-- Back to Top Button -->
<div class="back-to-top" id="backToTop">
    <i class="fas fa-arrow-up"></i>
</div>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

<script>
    AOS.init({
        duration: 1000,
        once: true,
        offset: 100
    });
    
    // Navbar scroll effect
    $(window).scroll(function() {
        if ($(this).scrollTop() > 50) {
            $('.navbar').addClass('scrolled');
            $('#backToTop').addClass('show');
        } else {
            $('.navbar').removeClass('scrolled');
            $('#backToTop').removeClass('show');
        }
    });
    
    // Back to top
    $('#backToTop').click(function() {
        $('html, body').animate({scrollTop: 0}, 500);
    });
    
    // Smooth scroll for anchor links
    $('a[href^="#"]').on('click', function(e) {
        e.preventDefault();
        var target = $(this.hash);
        if (target.length) {
            $('html, body').animate({
                scrollTop: target.offset().top - 70
            }, 500);
        }
    });
</script>
</body>
</html>