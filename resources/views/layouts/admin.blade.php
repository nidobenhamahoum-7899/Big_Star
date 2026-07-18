<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Panel - @yield('title')</title>

    <!-- Google Fonts: Cairo -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700;900&display=swap" rel="stylesheet">

    <!-- Tailwind CSS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- DataTables CSS -->
    <link href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css" rel="stylesheet">

    <!-- Toastr CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">

    <!-- Custom Admin Styles -->
    <style>
        body {
            font-family: 'Cairo', sans-serif;
            background-color: #0c0c0c; /* Deep black */
            color: #f3f4f6;
        }
        /* Custom scrollbar */
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #1f1f1f; }
        ::-webkit-scrollbar-thumb { background: #4b5563; border-radius: 5px; }
        
        /* DataTables Dark Mode Overrides */
        .dataTables_wrapper .dataTables_length select,
        .dataTables_wrapper .dataTables_filter input {
            background-color: #1f2937 !important;
            color: #e5e7eb !important;
            border: 1px solid #374151 !important;
            border-radius: 0.5rem !important;
            padding: 0.5rem !important;
        }
        .dataTables_wrapper .dataTables_info,
        .dataTables_wrapper .dataTables_length,
        .dataTables_wrapper .dataTables_filter,
        .dataTables_wrapper .dataTables_paginate {
            color: #9ca3af !important;
        }
        .dataTables_wrapper .dataTables_paginate .paginate_button.current {
            background: #374151 !important;
            color: #fff !important;
            border: 1px solid #4b5563 !important;
        }
        .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
            background: #4b5563 !important;
            color: #fff !important;
        }
        
        /* Toastr Dark Override */
        #toast-container > div {
            box-shadow: 0 0 20px rgba(0,0,0,0.5) !important;
            border-radius: 0.75rem !important;
        }
    </style>
    @stack('styles')
</head>
<body class="h-screen overflow-hidden bg-[#0c0c0c] flex">

    <!-- ================= SIDEBAR ================= -->
    <aside class="w-64 bg-[#111] border-r border-gray-800 flex flex-col h-full overflow-y-auto shrink-0">
        <div class="p-6 border-b border-gray-800 flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-gray-200 to-gray-400 flex items-center justify-center text-black font-bold shadow-lg">
                <i class="fas fa-store"></i>
            </div>
            <div>
                <h4 class="text-white font-bold text-lg tracking-tight leading-none">Admin Panel</h4>
                <span class="text-[10px] text-gray-500 uppercase tracking-wider">Viking Store</span>
            </div>
        </div>
        
        <nav class="flex-1 px-4 py-6 space-y-1">
            <!-- Dashboard -->
            <a class="flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-xl transition-all duration-200 {{ request()->routeIs('admin.dashboard') ? 'bg-[#181818] text-white border border-gray-700' : 'text-gray-400 hover:bg-[#181818] hover:text-white' }}" href="{{ route('admin.dashboard') }}">
                <i class="fas fa-chart-pie w-5 text-center"></i> Dashboard
            </a>
            
            <!-- Products -->
            <a class="flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-xl transition-all duration-200 {{ request()->routeIs('admin.products.*') ? 'bg-[#181818] text-white border border-gray-700' : 'text-gray-400 hover:bg-[#181818] hover:text-white' }}" href="{{ route('admin.products.index') }}">
                <i class="fas fa-box w-5 text-center"></i> Products
            </a>
            
            <!-- Orders -->
            <a class="flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-xl transition-all duration-200 {{ request()->routeIs('admin.orders.*') ? 'bg-[#181818] text-white border border-gray-700' : 'text-gray-400 hover:bg-[#181818] hover:text-white' }}" href="{{ route('admin.orders.index') }}">
                <i class="fas fa-shopping-cart w-5 text-center"></i> Orders
            </a>
            
            <!-- Categories -->
            <a class="flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-xl transition-all duration-200 {{ request()->routeIs('admin.categories.*') ? 'bg-[#181818] text-white border border-gray-700' : 'text-gray-400 hover:bg-[#181818] hover:text-white' }}" href="{{ route('admin.categories.index') }}">
                <i class="fas fa-tags w-5 text-center"></i> Categories
            </a>
            
            <!-- Users -->
            <a class="flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-xl transition-all duration-200 {{ request()->routeIs('admin.users.*') ? 'bg-[#181818] text-white border border-gray-700' : 'text-gray-400 hover:bg-[#181818] hover:text-white' }}" href="{{ route('admin.users.index') }}">
                <i class="fas fa-users w-5 text-center"></i> Users
            </a>

            <hr class="border-gray-800 my-4">
            
            <a href="/" class="flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-xl text-gray-400 hover:bg-[#181818] hover:text-white transition-all duration-200">
                <i class="fas fa-globe w-5 text-center"></i> عرض الموقع
            </a>
            
            <form method="POST" action="{{ route('logout') }}" class="block">
                @csrf
                <button type="submit" class="w-full text-right flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-xl text-gray-400 hover:bg-red-900/20 hover:text-red-400 transition-all duration-200">
                    <i class="fas fa-sign-out-alt w-5 text-center"></i> تسجيل خروج
                </button>
            </form>
        </nav>
        
        <div class="p-4 border-t border-gray-800">
            <div class="bg-[#181818] rounded-xl p-3 flex items-center gap-3 border border-gray-800">
                <img src="https://ui-avatars.com/api/?background=667eea&color=fff&name={{ Auth::user()->name }}" 
                     class="rounded-full w-8 h-8 border border-gray-600">
                <div class="overflow-hidden">
                    <div class="text-white text-sm font-semibold truncate">{{ Auth::user()->name }}</div>
                    <div class="text-[10px] text-gray-500">Admin</div>
                </div>
            </div>
        </div>
    </aside>

    <!-- ================= MAIN CONTENT ================= -->
    <main class="flex-1 flex flex-col h-screen overflow-hidden bg-[#0c0c0c]">
        
        <!-- Top Navbar -->
        <header class="bg-[#111] border-b border-gray-800 px-6 py-4 flex justify-between items-center shrink-0">
            <h4 class="text-xl font-bold text-white">@yield('header', 'لوحة التحكم')</h4>
            
            <!-- Notifications & Profile (Right aligned for LTR, flip for RTL) -->
            <div class="flex items-center gap-4">
                <button class="text-gray-400 hover:text-white transition relative">
                    <i class="fas fa-bell text-lg"></i>
                    <span class="absolute -top-1 -right-1 bg-red-600 text-[9px] text-white rounded-full h-4 w-4 flex items-center justify-center">3</span>
                </button>
                <div class="text-sm text-gray-400 hidden md:block">مرحباً، <span class="text-white font-semibold">{{ Auth::user()->name }}</span></div>
            </div>
        </header>

        <!-- Scrollable Content Area -->
        <div class="flex-1 overflow-y-auto p-6 bg-[#0c0c0c]">
            
            <!-- Alert Messages -->
            @if(session('success'))
                <div class="relative bg-green-900/40 border border-green-800/80 text-green-300 px-5 py-4 rounded-xl flex justify-between items-center shadow-lg mb-6" role="alert">
                    <span>{{ session('success') }}</span>
                    <button type="button" class="text-green-500/50 hover:text-green-300 transition" onclick="this.parentElement.remove()">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            @endif
            
            @if(session('error'))
                <div class="relative bg-red-900/40 border border-red-800/80 text-red-300 px-5 py-4 rounded-xl flex justify-between items-center shadow-lg mb-6" role="alert">
                    <span>{{ session('error') }}</span>
                    <button type="button" class="text-red-500/50 hover:text-red-300 transition" onclick="this.parentElement.remove()">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            @endif
            
            <!-- Yield Admin Content -->
            @yield('content')
            
        </div>
    </main>

    <!-- ================= SCRIPTS ================= -->
    <!-- jQuery (Needed for DataTables & old admin scripts) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <!-- Bootstrap JS (Kept for DataTables and Admin UI elements that rely on it) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    
    <!-- CKEditor -->
    <script src="https://cdn.ckeditor.com/ckeditor5/38.0.1/classic/ckeditor.js"></script>
    
    <!-- Toastr JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    
    <!-- Toastr Global Configuration -->
    <script>
        toastr.options = {
            "closeButton": true,
            "progressBar": true,
            "positionClass": "toast-top-right",
            "timeOut": "5000"
        };
        @if(session('success'))
            toastr.success('{{ session('success') }}');
        @endif
        @if(session('error'))
            toastr.error('{{ session('error') }}');
        @endif
    </script>
    
    <!-- Admin App Scripts -->
    <script src="{{ asset('js/admin.js') }}"></script>
    @stack('scripts')
</body>
</html>