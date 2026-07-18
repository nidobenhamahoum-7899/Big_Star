@extends('layouts.app')

@section('title', $category->nom . ' | Viking Store')

@section('content')

<!-- ================= CATEGORY HEADER ================= -->
<section class="relative pt-20 pb-10 bg-gradient-to-b from-[#0c0c0c] via-[#151515] to-[#0c0c0c] border-b border-gray-800">
    <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/black-felt.png')] opacity-10 pointer-events-none"></div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-right">
        <div class="flex items-center gap-2 text-sm text-gray-400 mb-2">
            <a href="/" class="hover:text-white transition">الفئات</a>
            <span class="text-gray-600">/</span>
            <span class="text-gray-200">{{ $category->nom }}</span>
        </div>
        
        <h1 class="text-3xl md:text-4xl font-black text-white tracking-tight mb-2">
            <span class="text-transparent bg-clip-text bg-gradient-to-r from-gray-300 to-gray-500">{{ $category->nom }}</span>
        </h1>
        
        @if($category->description)
            <p class="text-gray-400 text-sm max-w-2xl">{{ $category->description }}</p>
        @endif
        
        <div class="mt-3 inline-flex items-center gap-2 px-4 py-1.5 bg-[#181818] border border-gray-700 rounded-full text-xs text-gray-400">
            <i class="fas fa-box text-gray-500"></i> 
            إجمالي المنتجات: <span class="text-white font-bold">{{ $products->total() }}</span>
        </div>
    </div>
</section>

<!-- ================= PRODUCTS GRID ================= -->
<section class="py-12 bg-[#0c0c0c] min-h-[60vh]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        @if($products->count() > 0)
            <!-- WIDE GRID: 3 columns for wider cards -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($products as $product)
                    <div class="group relative bg-[#181818] rounded-2xl overflow-hidden border border-gray-800 hover:border-gray-600 hover:shadow-[0_0_30px_rgba(255,255,255,0.05)] transition-all duration-300 flex flex-col h-full">
                        
                        <!-- Image Area -->
                        <div class="relative h-64 bg-gray-800 overflow-hidden">
                            @if($product->images->first())
                                <img src="{{ asset('storage/' . $product->images->first()->image_path) }}" 
                                     class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500 opacity-90 group-hover:opacity-100"
                                     alt="{{ $product->nom_produit }}">
                            @else
                                <div class="w-full h-full flex items-center justify-center bg-[#222] text-gray-600">
                                    <svg class="w-16 h-16 opacity-20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                </div>
                            @endif
                            
                            <!-- Stock Badge -->
                            <div class="absolute top-4 right-4">
                                @if($product->nb_rest > 0)
                                    <span class="bg-green-900/80 backdrop-blur-sm text-green-300 text-[10px] font-bold px-3 py-1 rounded-full border border-green-800 shadow-lg">
                                        متوفر
                                    </span>
                                @else
                                    <span class="bg-red-900/80 backdrop-blur-sm text-red-300 text-[10px] font-bold px-3 py-1 rounded-full border border-red-800 shadow-lg">
                                        نفد من المخزون
                                    </span>
                                @endif
                            </div>
                        </div>

                        <!-- Content Area -->
                        <div class="p-6 flex flex-col flex-grow">
                            <div class="flex justify-between items-start mb-2 gap-2">
                                <h3 class="text-lg font-bold text-white group-hover:text-gray-300 transition truncate">
                                    {{ $product->nom_produit }}
                                </h3>
                            </div>
                            
                            <p class="text-gray-400 text-sm mb-4 line-clamp-2 flex-grow leading-relaxed">
                                {{ Str::limit($product->description, 80) }}
                            </p>
                            
                            <div class="border-t border-gray-800 pt-4 mt-auto flex items-end justify-between">
                                <div class="flex flex-col">
                                    <span class="text-2xl font-black text-white">
                                        {{ number_format($product->prix, 2) }} <span class="text-xs text-gray-500 font-normal">د.ج</span>
                                    </span>
                                </div>
                                <a href="{{ route('products.show', $product->id) }}" class="inline-flex items-center justify-center px-4 py-2 border border-gray-700 text-xs font-bold rounded-lg text-gray-300 bg-transparent hover:bg-gray-900 hover:text-white hover:border-gray-500 transition-all duration-300">
                                    التفاصيل
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-3 h-3 mr-1 -ml-1"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" /></svg>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-10 flex justify-center">
                <div class="flex items-center gap-2 bg-[#181818] border border-gray-800 rounded-xl p-2 shadow-xl">
                    {{ $products->appends(request()->query())->links('pagination::tailwind') }}
                </div>
            </div>
            
        @else
            <!-- Empty State -->
            <div class="bg-[#151515] border border-gray-800 rounded-2xl p-12 text-center shadow-[0_0_30px_rgba(0,0,0,0.5)] relative overflow-hidden max-w-lg mx-auto">
                <div class="absolute top-0 left-0 right-0 h-[2px] bg-gradient-to-r from-transparent via-gray-400 to-transparent opacity-30"></div>
                
                <div class="w-20 h-20 bg-[#0c0c0c] rounded-full flex items-center justify-center mx-auto mb-4 border border-gray-700">
                    <i class="fas fa-box-open text-3xl text-gray-500"></i>
                </div>
                <h5 class="text-xl font-bold text-white mb-2">لا توجد منتجات</h5>
                <p class="text-gray-400 text-sm mb-6">لم يتم العثور على منتجات في هذه الفئة حالياً.</p>
                <a href="{{ route('products.index') }}" class="inline-flex items-center justify-center px-6 py-3 bg-gradient-to-r from-gray-200 to-gray-400 text-black font-bold rounded-xl hover:from-gray-100 hover:to-gray-300 transition shadow-lg transform hover:scale-[1.02] duration-200">
                    <i class="fas fa-store mr-2"></i> تصفح جميع المنتجات
                </a>
            </div>
        @endif
        
    </div>
</section>

@endsection