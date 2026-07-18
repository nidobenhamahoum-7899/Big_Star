<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Viking Store | متجر الفايكنج للملابس')</title>

    <!-- Google Fonts: Cairo for Arabic -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700;900&display=swap" rel="stylesheet">

    <!-- Tailwind CSS (Assuming you use Vite) -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Alpine.js for interactivity (Replaces jQuery + Bootstrap JS) -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- Font Awesome (Kept for the star ratings and icons) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Global Custom Styles -->
    <style>
        body {
            font-family: 'Cairo', sans-serif;
            background-color: #0c0c0c; /* Deep black */
            color: #f3f4f6;
        }
        /* Custom scrollbar for dark theme */
        ::-webkit-scrollbar { width: 10px; }
        ::-webkit-scrollbar-track { background: #1f1f1f; }
        ::-webkit-scrollbar-thumb { background: #4b5563; border-radius: 5px; }
        ::-webkit-scrollbar-thumb:hover { background: #6b7280; }
    </style>
    @stack('styles')
</head>
<body class="antialiased bg-[#0c0c0c] relative overflow-x-hidden" x-data="{ mobileMenuOpen: false }">

    <!-- Background Texture Overlay -->
    <div class="fixed inset-0 z-[-1] opacity-10 bg-[url('https://www.transparenttextures.com/patterns/black-felt.png')] pointer-events-none"></div>

    <!-- ================= HEADER & NAVIGATION ================= -->
    <header class="relative z-50 border-b border-gray-800/80 bg-[#0c0c0c]/90 backdrop-blur-md sticky top-0 shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                
                <!-- Logo (Kept in English) -->
                <div class="flex-shrink-0 flex items-center gap-3">
                    <a href="/" class="flex items-center gap-2">
                        <img src="{{ asset('imgs/logo.jpeg') }}" alt="Viking Store Logo" class="h-12 w-auto drop-shadow-[0_0_15px_rgba(255,255,255,0.1)]" onerror="this.src='https://ui-avatars.com/api/?name=Viking+Store&background=333&color=fff&size=128&font-size=0.5&bold=true'">
                        <span class="hidden md:block text-xl font-black text-white tracking-wider">Viking Store</span>
                    </a>
                    <div class="hidden md:block border-r border-gray-700 h-10 mx-2"></div>
                    
                </div>

                <!-- Desktop Menu -->
                <nav class="hidden md:flex space-x-8 space-x-reverse font-semibold text-sm tracking-wide text-gray-300">
                    <a href="/" class="hover:text-white transition duration-300 border-b-2 border-transparent hover:border-gray-400 pb-2">الرئيسية</a>
                    <a href="{{ route('products.index') }}" class="hover:text-white transition duration-300 border-b-2 border-transparent hover:border-gray-400 pb-2">المنتجات</a>
                    
                    <!-- Categories Dropdown -->
                    <div class="relative group">
                        <button class="flex items-center gap-1 hover:text-white transition duration-300 border-b-2 border-transparent hover:border-gray-400 pb-2 focus:outline-none">
                            الفئات
                            <svg class="w-4 h-4 mt-0.5 group-hover:rotate-180 transition duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </button>
                        <div class="absolute right-0 top-full mt-2 w-48 bg-[#181818] border border-gray-800 rounded-xl shadow-2xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 transform origin-top-right group-hover:scale-100 scale-95 z-50 overflow-hidden">
                            @foreach(\App\Models\Category::all() as $category)
                                <a href="{{ route('categories.show', $category->id) }}" class="block px-5 py-3 text-sm text-gray-300 hover:bg-gray-900 hover:text-white transition border-b border-gray-800/50 last:border-0 text-right">
                                    {{ $category->nom }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                </nav>

                <!-- Right Side: Search, Cart, Auth -->
                <div class="flex items-center gap-4">
                    
                    <!-- Search Form -->
                    <form action="{{ route('products.index') }}" method="GET" class="hidden md:flex items-center bg-[#181818] border border-gray-700 rounded-full overflow-hidden transition focus-within:border-gray-500 shadow-inner">
                        <input class="bg-transparent border-none text-sm text-white placeholder-gray-500 py-1.5 px-4 focus:outline-none w-32 lg:w-48" type="search" name="search" placeholder="بحث عن منتج..." value="{{ request('search') }}">
                        <button type="submit" class="px-3 py-1.5 text-gray-400 hover:text-white border-r border-gray-700 transition">
                            <i class="fas fa-search text-xs"></i>
                        </button>
                    </form>

                    <!-- Cart -->
                    <a href="{{ route('cart.index') }}" class="relative text-gray-300 hover:text-white transition">
                        <i class="fas fa-shopping-cart text-lg"></i>
                        <span class="absolute -top-1 -right-2 bg-red-600 text-[10px] text-white rounded-full h-4 w-4 flex items-center justify-center font-bold shadow-lg cart-count" id="cartCount">
                            {{ session('cart') ? count(session('cart')) : 0 }}
                        </span>
                    </a>

                    <!-- User / Auth Dropdown -->
                    @auth
                        <div class="relative group hidden md:block">
                            <button class="flex items-center gap-1 text-gray-300 hover:text-white transition text-sm font-medium focus:outline-none">
                                <i class="fas fa-user-circle text-lg"></i>
                                <span class="hidden lg:inline max-w-[80px] truncate">{{ Auth::user()->name }}</span>
                            </button>
                            <div class="absolute left-0 top-full mt-2 w-48 bg-[#181818] border border-gray-800 rounded-xl shadow-2xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 transform origin-top-right group-hover:scale-100 scale-95 z-50 overflow-hidden text-right">
                                <a href="{{ route('profile.index') }}" class="block px-5 py-3 text-sm text-gray-300 hover:bg-gray-900 hover:text-white transition border-b border-gray-800/50">
                                    <i class="fas fa-id-card w-5"></i> ملفي الشخصي
                                </a>
                                <a href="{{ route('orders.index') }}" class="block px-5 py-3 text-sm text-gray-300 hover:bg-gray-900 hover:text-white transition border-b border-gray-800/50">
                                    <i class="fas fa-box w-5"></i> طلباتي
                                </a>
                                <form method="POST" action="{{ route('logout') }}" class="block">
                                    @csrf
                                    <button type="submit" class="w-full text-right px-5 py-3 text-sm text-red-400 hover:bg-red-900/20 hover:text-red-300 transition">
                                        <i class="fas fa-sign-out-alt w-5"></i> تسجيل خروج
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <div class="hidden md:flex items-center gap-3">
                            <a href="{{ route('login') }}" class="text-sm font-medium text-gray-300 hover:text-white transition">دخول</a>
                            <a href="{{ route('register') }}" class="text-sm font-bold text-black bg-gradient-to-r from-gray-200 to-gray-400 px-4 py-1.5 rounded-full hover:from-gray-100 hover:to-gray-300 transition shadow-lg">انضم لنا</a>
                        </div>
                    @endauth

                    <!-- Mobile Hamburger -->
                    <button @click="mobileMenuOpen = !mobileMenuOpen" class="md:hidden text-gray-300 hover:text-white focus:outline-none">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-7 h-7">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Dropdown Menu -->
        <div x-show="mobileMenuOpen" @click.outside="mobileMenuOpen = false" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 -translate-y-4" x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-4" class="md:hidden bg-[#111] border-b border-gray-800 shadow-2xl">
            <div class="px-4 pt-2 pb-6 space-y-1 text-right font-semibold text-gray-300">
                <a href="/" class="block py-2 border-b border-gray-800 hover:text-white hover:bg-gray-900 px-3 rounded transition">الرئيسية</a>
                <a href="{{ route('products.index') }}" class="block py-2 border-b border-gray-800 hover:text-white hover:bg-gray-900 px-3 rounded transition">المنتجات</a>
                
                <!-- Mobile Categories -->
                <div class="py-2 border-b border-gray-800">
                    <div class="px-3 font-bold text-gray-400 text-xs uppercase mb-1">الفئات</div>
                    @foreach(\App\Models\Category::all() as $category)
                        <a href="{{ route('categories.show', $category->id) }}" class="block py-1.5 hover:text-white hover:bg-gray-900 px-3 rounded transition text-sm">
                            {{ $category->nom }}
                        </a>
                    @endforeach
                </div>

                <!-- Mobile Auth -->
                @auth
                    <a href="{{ route('profile.index') }}" class="block py-2 border-b border-gray-800 hover:text-white hover:bg-gray-900 px-3 rounded transition"><i class="fas fa-id-card w-5"></i> ملفي</a>
                    <a href="{{ route('orders.index') }}" class="block py-2 border-b border-gray-800 hover:text-white hover:bg-gray-900 px-3 rounded transition"><i class="fas fa-box w-5"></i> طلباتي</a>
                    <form method="POST" action="{{ route('logout') }}" class="block">
                        @csrf
                        <button type="submit" class="w-full text-right py-2 border-b border-gray-800 hover:text-red-400 hover:bg-gray-900 px-3 rounded transition"><i class="fas fa-sign-out-alt w-5"></i> خروج</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="block py-2 border-b border-gray-800 hover:text-white hover:bg-gray-900 px-3 rounded transition">دخول</a>
                    <a href="{{ route('register') }}" class="block py-2 hover:text-white hover:bg-gray-900 px-3 rounded transition">انضم لنا</a>
                @endauth
            </div>
        </div>
    </header>

    <!-- ================= MESSAGES (Alerts) ================= -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-6">
        @if(session('success'))
            <div class="relative bg-green-900/40 border border-green-800/80 text-green-300 px-5 py-4 rounded-xl flex justify-between items-center shadow-lg mb-4" role="alert">
                <span>{{ session('success') }}</span>
                <button type="button" class="text-green-500/50 hover:text-green-300 transition" onclick="this.parentElement.remove()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        @endif
        
        @if(session('error'))
            <div class="relative bg-red-900/40 border border-red-800/80 text-red-300 px-5 py-4 rounded-xl flex justify-between items-center shadow-lg mb-4" role="alert">
                <span>{{ session('error') }}</span>
                <button type="button" class="text-red-500/50 hover:text-red-300 transition" onclick="this.parentElement.remove()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        @endif
    </div>

    <!-- ================= MAIN CONTENT ================= -->
    <main class="py-6 min-h-screen">
        @yield('content')
    </main>

    <!-- ================= FOOTER ================= -->
    <footer class="bg-[#050505] pt-16 pb-8 border-t border-gray-800 mt-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 mb-12 text-right">
                <div class="col-span-2 md:col-span-1">
                    <div class="font-bold text-2xl text-white mb-2 tracking-wider flex items-center gap-2">
                        <img src="{{ asset('imgs/logo.jpeg') }}" class="h-8 w-8 object-contain" onerror="this.style.display='none'">
                        Viking Store
                    </div>
                    <p class="text-gray-500 text-sm leading-relaxed">رحلة عبر التاريخ في عالم الموضة. الجودة والأناقة تجتمعان هنا.</p>
                </div>
                
                <div>
                    <h4 class="text-white font-bold mb-4 text-lg">روابط سريعة</h4>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li><a href="/" class="hover:text-white transition">الرئيسية</a></li>
                        <li><a href="{{ route('products.index') }}" class="hover:text-white transition">المنتجات</a></li>
                        <li><a href="#" class="hover:text-white transition">اتصل بنا</a></li>
                    </ul>
                </div>
                
                <div>
                    <h4 class="text-white font-bold mb-4 text-lg">الدعم</h4>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li><a href="#" class="hover:text-white transition">سياسة الشحن</a></li>
                        <li><a href="#" class="hover:text-white transition">سياسة الإرجاع</a></li>
                        <li><a href="#" class="hover:text-white transition">سياسة الخصوصية</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-white font-bold mb-4 text-lg">تابعنا</h4>
                    <div class="flex gap-4">
                        <a href="https://web.facebook.com/Vikingstoredz" target="_blank" class="bg-[#181818] p-2 rounded-full hover:bg-gray-700 transition text-gray-400 hover:text-white">
                            <i class="fab fa-facebook-f text-lg"></i>
                        </a>
                        <a href="#" class="bg-[#181818] p-2 rounded-full hover:bg-gray-700 transition text-gray-400 hover:text-white">
                            <i class="fab fa-instagram text-lg"></i>
                        </a>
                        <a href="#" class="bg-[#181818] p-2 rounded-full hover:bg-gray-700 transition text-gray-400 hover:text-white">
                            <i class="fab fa-twitter text-lg"></i>
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="border-t border-gray-800 pt-8 text-center text-gray-600 text-xs">
                &copy; {{ date('Y') }} Viking Store. جميع الحقوق محفوظة. | صمم بقوة الفايكنج.
            </div>
        </div>
    </footer>

    <!-- ================= SCRIPTS ================= -->
    <!-- Remove Bootstrap JS and jQuery completely. Alpine.js is already loaded at the top. -->
    <script src="{{ asset('js/app.js') }}"></script>
    
    <!-- Global Live Search for Cart Count (Optional) -->
    <script>
        document.addEventListener('alpine:init', () => {
            // This is a placeholder for if you want to update cart counts via AJAX later
            console.log('Viking Store UI Loaded');
        });
    </script>
    @stack('scripts')
</body>
</html>