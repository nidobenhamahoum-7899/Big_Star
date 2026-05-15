<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'BIG STAR CLASSIC')</title>
    
    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --yellow: #FFD700;
            --orange: #FF8C00;
            --dark-orange: #FF6B00;
            --black: #0A0A0A;
            --dark-gray: #1A1A1A;
            --gray: #2A2A2A;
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
            background: var(--black);
            color: var(--white);
        }
        
        /* Navigation */
        .navbar {
            background: rgba(10, 10, 10, 0.95) !important;
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(255, 215, 0, 0.15);
            padding: 12px 0;
        }
        
        .navbar-brand {
            font-size: 1.5rem;
            font-weight: 800;
            background: linear-gradient(135deg, var(--yellow), var(--orange));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .navbar-brand i {
            background: none;
            -webkit-text-fill-color: var(--yellow);
        }
        
        .nav-link {
            color: var(--text-gray) !important;
            font-weight: 500;
            transition: color 0.2s;
            margin: 0 5px;
        }
        
        .nav-link:hover {
            color: var(--yellow) !important;
        }
        
        .dropdown-menu {
            background: var(--dark-gray);
            border: 1px solid rgba(255, 215, 0, 0.15);
            border-radius: 12px;
        }
        
        .dropdown-item {
            color: var(--text-gray);
            transition: all 0.2s;
        }
        
        .dropdown-item:hover {
            background: rgba(255, 215, 0, 0.1);
            color: var(--yellow);
        }
        
        .dropdown-divider {
            border-top: 1px solid rgba(255, 215, 0, 0.1);
        }
        
        /* Search Form */
        .form-control {
            background: var(--dark-gray);
            border: 1px solid var(--gray);
            color: var(--white);
            border-radius: 50px;
            padding: 8px 16px;
        }
        
        .form-control:focus {
            background: var(--dark-gray);
            border-color: var(--yellow);
            color: var(--white);
            box-shadow: 0 0 0 0.2rem rgba(255, 215, 0, 0.25);
        }
        
        .btn-outline-light {
            border-color: var(--yellow);
            color: var(--yellow);
            border-radius: 50px;
        }
        
        .btn-outline-light:hover {
            background: linear-gradient(135deg, var(--yellow), var(--orange));
            border-color: transparent;
            color: var(--black);
        }
        
        /* Cart Badge */
        .cart-count {
            background: linear-gradient(135deg, var(--yellow), var(--orange)) !important;
            color: var(--black);
            font-size: 10px;
            padding: 3px 6px;
        }
        
        /* Alerts */
        .alert-success {
            background: rgba(76, 175, 80, 0.1);
            border: 1px solid #4CAF50;
            color: #4CAF50;
            border-radius: 12px;
        }
        
        .alert-danger {
            background: rgba(244, 67, 54, 0.1);
            border: 1px solid #f44336;
            color: #f44336;
            border-radius: 12px;
        }
        
        /* Footer */
        footer {
            background: var(--dark-gray) !important;
            border-top: 1px solid rgba(255, 215, 0, 0.1);
            margin-top: 60px !important;
        }
        
        footer h5 {
            color: var(--yellow);
            font-weight: 700;
            margin-bottom: 20px;
        }
        
        footer a {
            transition: color 0.2s;
        }
        
        footer a:hover {
            color: var(--yellow) !important;
        }
        
        /* Main Content */
        main {
            min-height: calc(100vh - 300px);
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .navbar-brand {
                font-size: 1.2rem;
            }
            
            .nav-link {
                margin: 5px 0;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <i class="fas fa-star"></i> BIG STAR
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon" style="filter: invert(1);"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('products.index') }}">Products</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="categoriesDropdown" role="button" data-bs-toggle="dropdown">
                            Categories
                        </a>
                        <div class="dropdown-menu">
                            <a class="dropdown-item" href="{{ route('categories.index') }}">All Categories</a>
                            <div class="dropdown-divider"></div>
                            @foreach(\App\Models\Category::take(10)->get() as $category)
                                <a class="dropdown-item" href="{{ route('categories.show', $category->id) }}">
                                    {{ $category->nom }}
                                </a>
                            @endforeach
                        </div>
                    </li>
                </ul>
                
                <form action="{{ route('products.index') }}" method="GET" class="d-flex me-3">
                    <input class="form-control me-2" type="search" name="search" placeholder="Search products..." value="{{ request('search') }}">
                    <button class="btn btn-outline-light" type="submit">
                        <i class="fas fa-search"></i>
                    </button>
                </form>
                
                <ul class="navbar-nav">
                    @auth
                        <li class="nav-item">
                            <a class="nav-link position-relative" href="{{ route('cart.index') }}">
                                <i class="fas fa-shopping-cart"></i>
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill cart-count" id="cartCount">
                                    {{ session('cart') ? count(session('cart')) : 0 }}
                                </span>
                            </a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                                <i class="fas fa-user-circle"></i> {{ Auth::user()->name }}
                            </a>
                            <div class="dropdown-menu dropdown-menu-end">
                                <a class="dropdown-item" href="{{ route('profile.index') }}">
                                    <i class="fas fa-id-card"></i> My Profile
                                </a>
                                <a class="dropdown-item" href="{{ route('orders.index') }}">
                                    <i class="fas fa-box"></i> My Orders
                                </a>
                                @if(Auth::user()->is_admin)
                                    <div class="dropdown-divider"></div>
                                    <a class="dropdown-item" href="{{ route('admin.dashboard') }}">
                                        <i class="fas fa-crown"></i> Admin Panel
                                    </a>
                                @endif
                                <div class="dropdown-divider"></div>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item">
                                        <i class="fas fa-sign-out-alt"></i> Logout
                                    </button>
                                </form>
                            </div>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">
                                <i class="fas fa-sign-in-alt"></i> Login
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('register') }}">
                                <i class="fas fa-user-plus"></i> Register
                            </a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>
    
    <!-- Add padding-top to prevent content hiding under fixed navbar -->
    <div style="padding-top: 76px;"></div>
    
    <!-- Main Content -->
    <main class="py-4">
        <div class="container">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            
            @yield('content')
        </div>
    </main>
    
    <!-- Footer -->
    <footer class="text-white py-5">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <h5><i class="fas fa-star text-warning"></i> BIG STAR CLASSIC</h5>
                    <p class="text-white-50 mt-3">Your premier destination for classic fashion and timeless style. Quality clothing at affordable prices.</p>
                    <div class="mt-3">
                        <a href="#" class="text-white-50 me-3"><i class="fab fa-facebook-f fa-lg"></i></a>
                        <a href="#" class="text-white-50 me-3"><i class="fab fa-instagram fa-lg"></i></a>
                        <a href="#" class="text-white-50 me-3"><i class="fab fa-twitter fa-lg"></i></a>
                        <a href="#" class="text-white-50"><i class="fab fa-linkedin-in fa-lg"></i></a>
                    </div>
                </div>
                <div class="col-md-2 mb-4">
                    <h5>Quick Links</h5>
                    <ul class="list-unstyled mt-3">
                        <li class="mb-2"><a href="{{ route('products.index') }}" class="text-white-50 text-decoration-none">Products</a></li>
                        <li class="mb-2"><a href="{{ route('categories.index') }}" class="text-white-50 text-decoration-none">Categories</a></li>
                        <li class="mb-2"><a href="#about" class="text-white-50 text-decoration-none">About Us</a></li>
                        <li class="mb-2"><a href="#contact" class="text-white-50 text-decoration-none">Contact</a></li>
                    </ul>
                </div>
                <div class="col-md-3 mb-4">
                    <h5>Customer Service</h5>
                    <ul class="list-unstyled mt-3">
                        <li class="mb-2"><a href="#" class="text-white-50 text-decoration-none">FAQ</a></li>
                        <li class="mb-2"><a href="#" class="text-white-50 text-decoration-none">Shipping Policy</a></li>
                        <li class="mb-2"><a href="#" class="text-white-50 text-decoration-none">Returns & Exchange</a></li>
                        <li class="mb-2"><a href="#" class="text-white-50 text-decoration-none">Privacy Policy</a></li>
                    </ul>
                </div>
                <div class="col-md-3 mb-4">
                    <h5>Contact Info</h5>
                    <ul class="list-unstyled mt-3">
                        <li class="mb-2"><i class="fas fa-map-marker-alt text-warning me-2"></i> Algiers, Algeria</li>
                        <li class="mb-2"><i class="fas fa-phone text-warning me-2"></i> +213 555 123 456</li>
                        <li class="mb-2"><i class="fas fa-envelope text-warning me-2"></i> info@bigstarclassic.com</li>
                    </ul>
                </div>
            </div>
            <hr class="bg-white-50">
            <div class="text-center">
                <small class="text-white-50">&copy; {{ date('Y') }} BIG STAR CLASSIC. All rights reserved.</small>
            </div>
        </div>
    </footer>
    
    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 800,
            once: true
        });
        
        // Update cart count via AJAX (optional)
        function updateCartCount() {
            $.get('/cart/count', function(data) {
                $('#cartCount').text(data.count);
            });
        }
    </script>
    <script src="{{ asset('js/app.js') }}"></script>
    @stack('scripts')
</body>
</html>