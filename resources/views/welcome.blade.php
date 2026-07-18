<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Viking Store - وجهتك الأولى للملابس العصرية والأناقة Viking Store الفريدة.">
    <title>Viking Store | متجر الفايكنج للملابس</title>

    <!-- Google Fonts: Cairo for Arabic -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700;900&display=swap" rel="stylesheet">

    <!-- Tailwind CSS (Assuming you use Vite or standard setup) -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Alpine.js for interactivity -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        /* Custom Dark Theme overrides */
        body {
            font-family: 'Cairo', sans-serif;
            background-color: #0c0c0c; /* Deep space black */
            color: #f3f4f6;
        }
        .viking-border {
            border-image: linear-gradient(to bottom, #9ca3af, #4b5563) 1;
        }
        /* Custom scrollbar for dark theme */
        ::-webkit-scrollbar { width: 10px; }
        ::-webkit-scrollbar-track { background: #1f1f1f; }
        ::-webkit-scrollbar-thumb { background: #4b5563; border-radius: 5px; }
        ::-webkit-scrollbar-thumb:hover { background: #6b7280; }
        
        /* Smooth fade-in animations */
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="antialiased bg-[#0c0c0c] relative overflow-x-hidden" x-data="{ mobileMenuOpen: false, faqOpen: 1 }">

    <!-- Background Texture Overlay -->
    <div class="fixed inset-0 z-[-1] opacity-10 bg-[url('https://www.transparenttextures.com/patterns/black-felt.png')] pointer-events-none"></div>

    <!-- ================= HEADER & NAVIGATION ================= -->
    <header class="relative z-50 border-b border-gray-800/80 bg-[#0c0c0c]/90 backdrop-blur-md sticky top-0">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                
                <!-- Logo Area (Kept in English) -->
                <div class="flex-shrink-0 flex items-center gap-3">
                    <img src="{{ asset('imgs/logo.jpeg') }}" alt="Viking Store Logo" class="h-14 w-auto drop-shadow-[0_0_15px_rgba(255,255,255,0.1)]" onerror="this.src='https://ui-avatars.com/api/?name=Viking+Store&background=333&color=fff&size=128&font-size=0.5&bold=true'">
                    <div class="hidden md:block border-r border-gray-700 h-10 mx-2"></div>
                    <span class="hidden md:block text-gray-400 text-sm tracking-widest uppercase">Viking Store</span>
                </div>

                <!-- Desktop Menu (Arabic) -->
                <nav class="hidden md:flex space-x-8 space-x-reverse font-semibold text-sm tracking-wide text-gray-300">
                    <a href="#" class="hover:text-white transition duration-300 border-b-2 border-transparent hover:border-gray-400 pb-2">الرئيسية</a>
                    <a href="#collections" class="hover:text-white transition duration-300 border-b-2 border-transparent hover:border-gray-400 pb-2">المجموعات</a>
                    <a href="#about" class="hover:text-white transition duration-300 border-b-2 border-transparent hover:border-gray-400 pb-2">عن المتجر</a>
                    <a href="#contact" class="hover:text-white transition duration-300 border-b-2 border-transparent hover:border-gray-400 pb-2">اتصل بنا</a>
                </nav>

                <!-- Action Buttons -->
                <div class="flex items-center gap-4">
                    <div class="relative hidden sm:block">
                        <span class="absolute -top-1 -right-1 bg-red-600 text-[10px] text-white rounded-full h-4 w-4 flex items-center justify-center">3</span>
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 text-gray-300 hover:text-white cursor-pointer transition">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z" />
                        </svg>
                    </div>
                    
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
            <div class="px-4 pt-2 pb-6 space-y-2 text-right font-semibold text-gray-300">
                <a href="#" class="block py-2 border-b border-gray-800 hover:text-white hover:bg-gray-900 px-3 rounded transition">الرئيسية</a>
                <a href="#collections" class="block py-2 border-b border-gray-800 hover:text-white hover:bg-gray-900 px-3 rounded transition">المجموعات</a>
                <a href="#about" class="block py-2 border-b border-gray-800 hover:text-white hover:bg-gray-900 px-3 rounded transition">عن المتجر</a>
                <a href="#contact" class="block py-2 hover:text-white hover:bg-gray-900 px-3 rounded transition">اتصل بنا</a>
            </div>
        </div>
    </header>

    <!-- ================= HERO SECTION ================= -->
    <section class="relative pt-16 pb-20 lg:pt-24 lg:pb-32 overflow-hidden bg-gradient-to-b from-[#0c0c0c] via-[#151515] to-[#0c0c0c]">
        <!-- Metallic gradient circle behind logo -->
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] bg-gradient-to-r from-gray-800/20 via-gray-600/10 to-gray-900/20 rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="flex justify-center mb-8">
                <div class="p-4 rounded-full bg-gradient-to-br from-gray-700 to-gray-900 shadow-[0_0_40px_rgba(100,100,100,0.3)]">
                    <img src="{{ asset('imgs/logo.jpeg') }}" alt="Viking Store Logo" class="h-32 w-32 object-contain drop-shadow-xl" onerror="this.src='https://ui-avatars.com/api/?name=Viking+Store&background=222&color=fff&size=128&font-size=0.5&bold=true'">
                </div>
            </div>
            
            <!-- BRAND NAME KEPT IN ENGLISH per your request -->
            <h1 class="text-4xl md:text-6xl lg:text-7xl font-black text-white tracking-tight mb-4 drop-shadow-md">
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-gray-300 to-gray-500">Viking Store</span>
            </h1>
            <p class="max-w-2xl mx-auto text-xl md:text-2xl text-gray-400 font-light leading-relaxed mb-10">
                اكتشف مجموعة من الملابس التي تجمع بين <span class="text-white font-bold">القوة</span> و<span class="text-white font-bold">الرقي</span>. تصميمات مستوحاة من الأساطير .Viking Store بحرفية عالية وخامات فاخرة.
            </p>
            
            <div class="flex flex-wrap justify-center gap-4">
                <a href="#collections" class="inline-flex items-center justify-center px-8 py-4 border border-transparent text-base font-bold rounded-full text-black bg-gradient-to-r from-gray-200 to-gray-400 hover:from-gray-100 hover:to-gray-300 shadow-[0_0_20px_rgba(200,200,200,0.2)] transition-all duration-300 transform hover:scale-105">
                    استكشف المجموعة
                </a>
                <a href="#about" class="inline-flex items-center justify-center px-8 py-4 border border-gray-700 text-base font-bold rounded-full text-gray-300 bg-transparent hover:bg-gray-900 hover:text-white transition-all duration-300 transform hover:scale-105">
                    تعرف علينا
                </a>
            </div>
        </div>
    </section>

    <!-- ================= FEATURES BANNER ================= -->
    <section class="border-y border-gray-800 bg-[#111] py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
            <div class="flex flex-col items-center">
                <svg class="w-8 h-8 text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <span class="text-sm font-semibold text-gray-300">جودة عالية 100%</span>
            </div>
            <div class="flex flex-col items-center">
                <svg class="w-8 h-8 text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                <span class="text-sm font-semibold text-gray-300">شحن سريع وآمن</span>
            </div>
            <div class="flex flex-col items-center">
                <svg class="w-8 h-8 text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"></path></svg>
                <span class="text-sm font-semibold text-gray-300">إرجاع مجاني</span>
            </div>
            <div class="flex flex-col items-center">
                <svg class="w-8 h-8 text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <span class="text-sm font-semibold text-gray-300">دعم 24/7</span>
            </div>
        </div>
    </section>

    <!-- ================= NEW SECTION: WHY CHOOSE US ================= -->
    <section class="py-20 bg-[#0c0c0c]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">لماذا تختار <span class="text-gray-400">Viking Store</span>؟</h2>
                <p class="text-gray-500 max-w-xl mx-auto">نحن نصنع الفرق من خلال الجودة الحرفية والرؤية الفريدة لعالم الموضة.</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="bg-[#181818] p-8 rounded-2xl border border-gray-800 text-center hover:border-gray-600 transition duration-300">
                    <div class="w-16 h-16 bg-gray-800 rounded-full flex items-center justify-center mx-auto mb-4 text-gray-400">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09zM18.259 8.715L18 9.75l-.259-1.035a3.375 3.375 0 00-2.455-2.456L14.25 6l1.036-.259a3.375 3.375 0 002.455-2.456L18 2.25l.259 1.035a3.375 3.375 0 002.456 2.456L21.75 6l-1.035.259a3.375 3.375 0 00-2.456 2.456zM16.894 20.567L16.5 21.75l-.394-1.183a2.25 2.25 0 00-1.423-1.423L13.5 18.75l1.183-.394a2.25 2.25 0 001.423-1.423l.394-1.183.394 1.183a2.25 2.25 0 001.423 1.423l1.183.394-1.183.394a2.25 2.25 0 00-1.423 1.423z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-2">تصاميم حصرية</h3>
                    <p class="text-gray-400 text-sm leading-relaxed">كل قطعة في Viking Store تحمل طابعًا فريدًا مستوحى من الثقافة الإسكندنافية.</p>
                </div>
                <div class="bg-[#181818] p-8 rounded-2xl border border-gray-800 text-center hover:border-gray-600 transition duration-300">
                    <div class="w-16 h-16 bg-gray-800 rounded-full flex items-center justify-center mx-auto mb-4 text-gray-400">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-2">ضمان الجودة</h3>
                    <p class="text-gray-400 text-sm leading-relaxed">نستخدم أفضل الخامات الطبيعية لضمان متانة وراحة تدوم طويلاً.</p>
                </div>
                <div class="bg-[#181818] p-8 rounded-2xl border border-gray-800 text-center hover:border-gray-600 transition duration-300">
                    <div class="w-16 h-16 bg-gray-800 rounded-full flex items-center justify-center mx-auto mb-4 text-gray-400">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-2">شحن سريع</h3>
                    <p class="text-gray-400 text-sm leading-relaxed">خدمة توصيل سريعة ومضمونة إلى جميع الولايات، ونقدم تتبع مباشر للطلبات.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ================= NEW SECTION: CATEGORIES ================= -->
    <section class="py-20 bg-[#0c0c0c] border-t border-gray-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">تصفح حسب <span class="text-gray-400">الفئة</span></h2>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                <div class="relative h-64 rounded-2xl overflow-hidden group cursor-pointer">
                    <img src="https://images.unsplash.com/photo-1490576197674-df6b9299cfc5?q=80&w=800&auto=format&fit=crop" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                    <div class="absolute inset-0 bg-black/50 group-hover:bg-black/30 transition duration-300 flex items-center justify-center">
                        <span class="text-2xl font-bold text-white border-b-2 border-gray-400 pb-1">رجالية</span>
                    </div>
                </div>
                <div class="relative h-64 rounded-2xl overflow-hidden group cursor-pointer">
                    <img src="https://images.unsplash.com/photo-1483985988355-763728e1935b?q=80&w=800&auto=format&fit=crop" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                    <div class="absolute inset-0 bg-black/50 group-hover:bg-black/30 transition duration-300 flex items-center justify-center">
                        <span class="text-2xl font-bold text-white border-b-2 border-gray-400 pb-1">نسائية</span>
                    </div>
                </div>
                <div class="relative h-64 rounded-2xl overflow-hidden group cursor-pointer sm:col-span-2 lg:col-span-1">
                    <img src="https://images.unsplash.com/photo-1512418490979-92798cec1380?q=80&w=800&auto=format&fit=crop" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                    <div class="absolute inset-0 bg-black/50 group-hover:bg-black/30 transition duration-300 flex items-center justify-center">
                        <span class="text-2xl font-bold text-white border-b-2 border-gray-400 pb-1">إكسسوارات</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ================= COLLECTIONS (PRODUCTS) ================= -->
    <section id="collections" class="py-20 bg-[#0c0c0c]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-5xl font-bold text-white mb-4">أحدث <span class="text-gray-400">المجموعات</span></h2>
                <p class="text-gray-500 max-w-xl mx-auto">تصاميم حصرية مستوحاة من حضارة الفايكنج، صُنعت خصيصاً لمن يبحث عن التميز.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Item 1 -->
                <div class="group relative bg-[#181818] rounded-2xl overflow-hidden border border-gray-800 hover:border-gray-600 transition-all duration-300">
                    <div class="relative h-80 bg-gray-800 overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1591047139829-d91aecb6caea?q=80&w=1000&auto=format&fit=crop" alt="Jacket" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500 opacity-80 group-hover:opacity-100">
                        <div class="absolute top-4 right-4 bg-gray-900/80 backdrop-blur-sm text-white text-xs font-bold px-3 py-1 rounded-full border border-gray-600">جديد</div>
                    </div>
                    <div class="p-6">
                        <div class="flex justify-between items-start mb-2">
                            <h3 class="text-xl font-bold text-white">سترة الشمال</h3>
                            <span class="text-gray-400 font-semibold">350 د.ج</span>
                        </div>
                        <p class="text-gray-400 text-sm mb-4 line-clamp-2">سترة شتوية ثقيلة بطابع الفايكنج، مقاومة للرياح.</p>
                        <a href="#" class="block w-full text-center py-3 bg-gray-800 hover:bg-gray-700 text-white font-bold rounded-xl transition border border-gray-700 group-hover:border-gray-500">إضافة إلى السلة</a>
                    </div>
                </div>

                <!-- Item 2 -->
                <div class="group relative bg-[#181818] rounded-2xl overflow-hidden border border-gray-800 hover:border-gray-600 transition-all duration-300">
                    <div class="relative h-80 bg-gray-800 overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1523381210434-271e8be1f52b?q=80&w=1000&auto=format&fit=crop" alt="Hoodie" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500 opacity-80 group-hover:opacity-100">
                    </div>
                    <div class="p-6">
                        <div class="flex justify-between items-start mb-2">
                            <h3 class="text-xl font-bold text-white">هودي الأودين</h3>
                            <span class="text-gray-400 font-semibold">280 د.ج</span>
                        </div>
                        <p class="text-gray-400 text-sm mb-4 line-clamp-2">هودي قطني مريح مع رسومات أسطورية مميزة.</p>
                        <a href="#" class="block w-full text-center py-3 bg-gray-800 hover:bg-gray-700 text-white font-bold rounded-xl transition border border-gray-700 group-hover:border-gray-500">إضافة إلى السلة</a>
                    </div>
                </div>

                <!-- Item 3 -->
                <div class="group relative bg-[#181818] rounded-2xl overflow-hidden border border-gray-800 hover:border-gray-600 transition-all duration-300">
                    <div class="relative h-80 bg-gray-800 overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1591561954557-26941169b49e?q=80&w=1000&auto=format&fit=crop" alt="Shirt" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500 opacity-80 group-hover:opacity-100">
                        <div class="absolute top-4 right-4 bg-red-600 text-white text-xs font-bold px-3 py-1 rounded-full">20% خصم</div>
                    </div>
                    <div class="p-6">
                        <div class="flex justify-between items-start mb-2">
                            <h3 class="text-xl font-bold text-white">قميص مطرز</h3>
                            <span class="text-gray-400 font-semibold line-through decoration-gray-500">220 د.ج</span> <span class="text-white font-bold ml-2">176 د.ج</span>
                        </div>
                        <p class="text-gray-400 text-sm mb-4 line-clamp-2">قميص كلاسيكي بتطريز خاص على الياقة والأكمام.</p>
                        <a href="#" class="block w-full text-center py-3 bg-gray-800 hover:bg-gray-700 text-white font-bold rounded-xl transition border border-gray-700 group-hover:border-gray-500">إضافة إلى السلة</a>
                    </div>
                </div>
            </div>
            
            <div class="text-center mt-12">
                <a href="#" class="inline-block text-sm font-semibold text-gray-400 border-b border-gray-700 hover:text-white hover:border-white transition pb-1">عرض جميع المنتجات &larr;</a>
            </div>
        </div>
    </section>

    <!-- ================= NEW SECTION: SPECIAL OFFER WITH TIMER ================= -->
    <section class="py-20 bg-gradient-to-r from-[#111] to-[#1a1a1a] border-y border-gray-800">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row items-center gap-12">
            <div class="flex-1 text-right">
                <span class="text-red-500 font-bold tracking-wider uppercase text-sm border border-red-900/50 bg-red-900/20 px-3 py-1 rounded-full inline-block mb-4">عرض محدود</span>
                <h2 class="text-3xl md:text-5xl font-black text-white mb-4">خصم <span class="text-red-500">30%</span> على المجموعة الشتوية</h2>
                <p class="text-gray-400 text-lg mb-6">فترة العرض تنتهي قريبًا. لا تفوّت الفرصة للحصول على قطع حصرية بأسعار استثنائية.</p>
                
                <!-- Fake Countdown Timer -->
                <div class="flex gap-4 text-center">
                    <div class="bg-[#0c0c0c] border border-gray-800 p-3 rounded-lg w-14 md:w-20">
                        <div class="text-xl md:text-3xl font-mono font-bold text-white" x-text="'12'">12</div>
                        <div class="text-[10px] text-gray-500">ساعة</div>
                    </div>
                    <div class="bg-[#0c0c0c] border border-gray-800 p-3 rounded-lg w-14 md:w-20">
                        <div class="text-xl md:text-3xl font-mono font-bold text-white" x-text="'45'">45</div>
                        <div class="text-[10px] text-gray-500">دقيقة</div>
                    </div>
                    <div class="bg-[#0c0c0c] border border-gray-800 p-3 rounded-lg w-14 md:w-20">
                        <div class="text-xl md:text-3xl font-mono font-bold text-white" x-text="'20'">20</div>
                        <div class="text-[10px] text-gray-500">ثانية</div>
                    </div>
                </div>
            </div>
            <div class="flex-1">
                <img src="https://images.unsplash.com/photo-1556821840-3a63f95609a7?q=80&w=800&auto=format&fit=crop" alt="Winter Sale" class="rounded-2xl border border-gray-700 shadow-2xl w-full h-64 md:h-80 object-cover">
            </div>
        </div>
    </section>

    <!-- ================= NEW SECTION: TESTIMONIALS ================= -->
    <section class="py-20 bg-[#0c0c0c]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">آراء <span class="text-gray-400">عملائنا</span></h2>
                <p class="text-gray-500 max-w-xl mx-auto">ما يقوله الناس عن تجربتهم مع Viking Store.</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="bg-[#181818] p-6 rounded-2xl border border-gray-800 hover:border-gray-600 transition duration-300">
                    <div class="flex text-yellow-500 text-sm mb-2">★★★★★</div>
                    <p class="text-gray-300 text-sm mb-4 leading-relaxed">"الخامة ممتازة جدًا والتصميم فريد. المقاس جاء مضبوط، والتوصيل كان سريعًا."</p>
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 bg-gray-700 rounded-full"></div>
                        <span class="text-white font-bold text-sm">أحمد المالكي</span>
                    </div>
                </div>
                <div class="bg-[#181818] p-6 rounded-2xl border border-gray-800 hover:border-gray-600 transition duration-300">
                    <div class="flex text-yellow-500 text-sm mb-2">★★★★★</div>
                    <p class="text-gray-300 text-sm mb-4 leading-relaxed">"أحببت الهودي جدًا. النقشات دقيقة والملمس ناعم. متجر يستحق الثقة."</p>
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 bg-gray-700 rounded-full"></div>
                        <span class="text-white font-bold text-sm">سارة الناصر</span>
                    </div>
                </div>
                <div class="bg-[#181818] p-6 rounded-2xl border border-gray-800 hover:border-gray-600 transition duration-300">
                    <div class="flex text-yellow-500 text-sm mb-2">★★★★★</div>
                    <p class="text-gray-300 text-sm mb-4 leading-relaxed">"Viking Store دائماً مميز. التشكيلة الشتوية كانت رائعة والسعر مناسب."</p>
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 bg-gray-700 rounded-full"></div>
                        <span class="text-white font-bold text-sm">محمود الحسني</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ================= NEW SECTION: FAQ ================= -->
    <section class="py-20 bg-[#0c0c0c] border-t border-gray-800">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">الأسئلة <span class="text-gray-400">الشائعة</span></h2>
            </div>
            <div class="space-y-4">
                <!-- Question 1 -->
                <div class="bg-[#181818] border border-gray-800 rounded-xl overflow-hidden">
                    <button @click="faqOpen = (faqOpen === 1 ? null : 1)" class="w-full flex justify-between items-center p-5 text-right text-white font-bold transition hover:bg-gray-900">
                        ما هي مدة التوصيل؟
                        <svg class="w-5 h-5 transition transform" :class="faqOpen === 1 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </button>
                    <div x-show="faqOpen === 1" x-collapse class="p-5 text-gray-400 text-sm border-t border-gray-800">
                        يتم التوصيل خلال 3-5 أيام عمل داخل المدن الكبرى، و5-7 أيام للمناطق الأخرى. نرسل لك رقم تتبع بمجرد شحن الطلب.
                    </div>
                </div>
                <!-- Question 2 -->
                <div class="bg-[#181818] border border-gray-800 rounded-xl overflow-hidden">
                    <button @click="faqOpen = (faqOpen === 2 ? null : 2)" class="w-full flex justify-between items-center p-5 text-right text-white font-bold transition hover:bg-gray-900">
                        كيف يمكنني إرجاع المنتج؟
                        <svg class="w-5 h-5 transition transform" :class="faqOpen === 2 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </button>
                    <div x-show="faqOpen === 2" x-collapse class="p-5 text-gray-400 text-sm border-t border-gray-800">
                        سياسة الإرجاع لدينا تتيح لك إرجاع المنتج خلال 14 يومًا من تاريخ الاستلام، بشرط أن يكون المنتج بحالته الأصلية ولم يتم استخدامه.
                    </div>
                </div>
                 <!-- Question 3 -->
                 <div class="bg-[#181818] border border-gray-800 rounded-xl overflow-hidden">
                    <button @click="faqOpen = (faqOpen === 3 ? null : 3)" class="w-full flex justify-between items-center p-5 text-right text-white font-bold transition hover:bg-gray-900">
                        هل لديكم خدمة دعم للعملاء؟
                        <svg class="w-5 h-5 transition transform" :class="faqOpen === 3 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </button>
                    <div x-show="faqOpen === 3" x-collapse class="p-5 text-gray-400 text-sm border-t border-gray-800">
                        نعم، فريق الدعم لدينا متواجد طوال أيام الأسبوع من 9:00 صباحًا إلى 10:00 مساءً عبر صفحة الفيسبوك أو البريد الإلكتروني.
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ================= NEW SECTION: BLOG/JOURNAL ================= -->
    <section class="py-20 bg-[#0c0c0c]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">مدونة <span class="text-gray-400">Viking Store</span></h2>
                <p class="text-gray-500 max-w-xl mx-auto">آخر الأخبار والنصائح حول الموضة والأناقة.</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <div class="bg-[#181818] rounded-2xl overflow-hidden border border-gray-800 hover:border-gray-600 transition duration-300 group">
                    <img src="https://images.unsplash.com/photo-1489987707025-afc232f7ea0f?q=80&w=600&auto=format&fit=crop" class="w-full h-48 object-cover group-hover:scale-105 transition duration-500">
                    <div class="p-5">
                        <div class="text-gray-500 text-[10px] uppercase tracking-wider mb-2">موضة • 5 يناير 2026</div>
                        <h3 class="text-lg font-bold text-white mb-2 group-hover:text-gray-300 transition">أحدث صيحات الملابس الشتوية</h3>
                        <p class="text-gray-400 text-sm line-clamp-2">تعرف على كيفية تنسيق الملابس الثقيلة لإطلالة أنيقة ومريحة هذا الموسم.</p>
                    </div>
                </div>
                <div class="bg-[#181818] rounded-2xl overflow-hidden border border-gray-800 hover:border-gray-600 transition duration-300 group">
                    <img src="https://images.unsplash.com/photo-1489987707025-afc232f7ea0f?q=80&w=600&auto=format&fit=crop" class="w-full h-48 object-cover group-hover:scale-105 transition duration-500">
                    <div class="p-5">
                        <div class="text-gray-500 text-[10px] uppercase tracking-wider mb-2">أناقة • 12 يناير 2026</div>
                        <h3 class="text-lg font-bold text-white mb-2 group-hover:text-gray-300 transition">كيف تختار القميص المثالي</h3>
                        <p class="text-gray-400 text-sm line-clamp-2">دليل بسيط لاختيار القميص المناسب لنوع جسمك وللحصول على إطلالة مميزة.</p>
                    </div>
                </div>
                 <div class="bg-[#181818] rounded-2xl overflow-hidden border border-gray-800 hover:border-gray-600 transition duration-300 group">
                    <img src="https://images.unsplash.com/photo-1520006403909-838d6b92c22e?q=80&w=600&auto=format&fit=crop" class="w-full h-48 object-cover group-hover:scale-105 transition duration-500">
                    <div class="p-5">
                        <div class="text-gray-500 text-[10px] uppercase tracking-wider mb-2">حياة • 20 يناير 2026</div>
                        <h3 class="text-lg font-bold text-white mb-2 group-hover:text-gray-300 transition">إطلالات كاجوال للعمل</h3>
                        <p class="text-gray-400 text-sm line-clamp-2">أفكار وتنسيقات ملابس كاجوال تناسب بيئة العمل وتكون مريحة في نفس الوقت.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ================= NEWSLETTER / CTA ================= -->
    <section class="py-20 bg-gradient-to-r from-[#151515] to-[#0c0c0c] border-y border-gray-800">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">انضم لعائلة Viking Store</h2>
            <p class="text-gray-400 text-lg mb-8">كن أول من يعلم عن العروض الحصرية والمجموعات الجديدة. اشترك الآن واحصل على خصم 15% على طلبك الأول.</p>
            
            <form class="max-w-lg mx-auto relative">
                <div class="relative">
                    <input type="email" placeholder="أدخل بريدك الإلكتروني" class="w-full pl-4 pr-24 py-4 bg-[#181818] border border-gray-700 rounded-full text-white placeholder-gray-500 focus:outline-none focus:border-gray-400 focus:ring-1 focus:ring-gray-400 transition">
                    <button type="submit" class="absolute left-1 top-1 bottom-1 bg-gradient-to-r from-gray-200 to-gray-400 text-black font-bold px-6 rounded-full hover:from-gray-100 hover:to-gray-300 transition shadow-lg">اشتراك</button>
                </div>
            </form>
        </div>
    </section>

    <!-- ================= FOOTER ================= -->
    <footer id="contact" class="bg-[#050505] pt-16 pb-8 border-t border-gray-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 mb-12 text-right">
                <div class="col-span-2 md:col-span-1">
                    <div class="font-bold text-2xl text-white mb-2 tracking-wider">Viking Store</div>
                    <p class="text-gray-500 text-sm leading-relaxed">رحلة عبر التاريخ في عالم الموضة.</p>
                </div>
                
                <div>
                    <h4 class="text-white font-bold mb-4 text-lg">روابط سريعة</h4>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li><a href="#" class="hover:text-white transition">الرئيسية</a></li>
                        <li><a href="#collections" class="hover:text-white transition">المجموعات</a></li>
                        <li><a href="#about" class="hover:text-white transition">من نحن</a></li>
                    </ul>
                </div>
                
                <div>
                    <h4 class="text-white font-bold mb-4 text-lg">الدعم</h4>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li><a href="#" class="hover:text-white transition">سياسة الشحن</a></li>
                        <li><a href="#" class="hover:text-white transition">سياسة الإرجاع</a></li>
                        <li><a href="#" class="hover:text-white transition">تواصل معنا</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-white font-bold mb-4 text-lg">تابعنا</h4>
                    <div class="flex gap-4">
                        <a href="https://web.facebook.com/Vikingstoredz" target="_blank" class="bg-[#181818] p-2 rounded-full hover:bg-gray-700 transition text-gray-400 hover:text-white">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                        </a>
                        <a href="#" class="bg-[#181818] p-2 rounded-full hover:bg-gray-700 transition text-gray-400 hover:text-white">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 0C5.373 0 0 5.373 0 12c0 5.302 3.438 9.8 8.205 11.387.6.113.82-.26.82-.58v-2.045c-3.338.726-4.042-1.416-4.042-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.082-.73.082-.73 1.205.085 1.84 1.237 1.84 1.237 1.07 1.834 2.807 1.304 3.492.997.108-.775.418-1.305.762-1.605-2.665-.3-5.466-1.332-5.466-5.93 0-1.31.468-2.38 1.235-3.22-.123-.3-.535-1.51.117-3.15 0 0 1.008-.322 3.3 1.23.96-.267 1.98-.4 3-.405 1.02.005 2.04.138 3 .405 2.29-1.552 3.297-1.23 3.297-1.23.653 1.64.24 2.85.118 3.15.768.84 1.233 1.91 1.233 3.22 0 4.61-2.804 5.62-5.476 5.92.43.37.824 1.102.824 2.22v3.293c0 .32.216.694.824.576C20.565 21.795 24 17.3 24 12c0-6.627-5.373-12-12-12z"/></svg>
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="border-t border-gray-800 pt-8 text-center text-gray-600 text-xs">
                &copy; 2026 Viking Store. جميع الحقوق محفوظة. | صمم بقوة الفايكنج.
            </div>
        </div>
    </footer>

</body>
</html>