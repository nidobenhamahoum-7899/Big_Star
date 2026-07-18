<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="rtl">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Viking Store') }} | {{ __('تسجيل الدخول') }}</title>

        <!-- Fonts: Cairo for Arabic -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700;900&display=swap" rel="stylesheet" />

        <!-- Tailwind Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <style>
            body {
                font-family: 'Cairo', sans-serif;
            }
            /* Glassmorphism Effect for inputs */
            .glass-input {
                background: rgba(24, 24, 24, 0.8);
                backdrop-filter: blur(4px);
            }
        </style>
    </head>
    <body class="font-sans text-gray-200 antialiased bg-[#0c0c0c] relative">
        
        <!-- Background Textures -->
        <div class="fixed inset-0 z-[-1] opacity-10 bg-[url('https://www.transparenttextures.com/patterns/black-felt.png')] pointer-events-none"></div>
        <div class="absolute top-[-10%] left-[-10%] w-[500px] h-[500px] bg-gradient-to-r from-gray-800/20 via-gray-600/10 to-gray-900/20 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute bottom-[-10%] right-[-10%] w-[500px] h-[500px] bg-gradient-to-r from-gray-900/20 via-gray-700/10 to-gray-800/20 rounded-full blur-3xl pointer-events-none"></div>

        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0">
            
            <!-- Logo -->
            <div class="mb-8 flex flex-col items-center">
                <a href="/" class="flex items-center gap-3 bg-[#181818] p-3 rounded-2xl border border-gray-800 shadow-2xl hover:border-gray-600 transition duration-300">
                    <img src="{{ asset('imgs/logo.jpeg') }}" alt="Viking Store" class="h-14 w-auto drop-shadow-[0_0_15px_rgba(255,255,255,0.1)]" onerror="this.src='https://ui-avatars.com/api/?name=Viking+Store&background=333&color=fff&size=128&font-size=0.5&bold=true'">
                    <span class="text-2xl font-black text-transparent bg-clip-text bg-gradient-to-r from-gray-300 to-gray-500 tracking-tight hidden sm:block">Viking Store</span>
                </a>
            </div>

            <!-- Auth Card -->
            <div class="w-full sm:max-w-md mt-2 px-6 py-8 bg-[#151515] border border-gray-800 shadow-[0_0_30px_rgba(0,0,0,0.5)] overflow-hidden sm:rounded-2xl relative z-10">
                
                <!-- Subtle Top Glow Border -->
                <div class="absolute top-0 left-0 right-0 h-[2px] bg-gradient-to-r from-transparent via-gray-400 to-transparent opacity-30"></div>

                {{ $slot }}
            </div>

            <!-- Copyright Text -->
            <div class="mt-8 text-center text-gray-600 text-xs">
                &copy; {{ date('Y') }} Viking Store. جميع الحقوق محفوظة.
            </div>
        </div>
    </body>
</html>