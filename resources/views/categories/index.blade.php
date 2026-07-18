@extends('layouts.app')

@section('title', 'Viking Store | جميع الفئات')

@section('content')

<!-- ================= PAGE HEADER ================= -->
<section class="relative pt-20 pb-10 bg-gradient-to-b from-[#0c0c0c] via-[#151515] to-[#0c0c0c] border-b border-gray-800">
    <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/black-felt.png')] opacity-10 pointer-events-none"></div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-right">
        <h1 class="text-3xl md:text-4xl font-black text-white tracking-tight mb-2">
            <span class="text-transparent bg-clip-text bg-gradient-to-r from-gray-300 to-gray-500">Viking Store</span> | تصفح حسب الفئة
        </h1>
        <p class="text-gray-400 text-sm">اكتشف تشكيلاتنا المميزة والمصنفة حسب اهتماماتك</p>
    </div>
</section>

<!-- ================= CATEGORIES GRID ================= -->
<section class="py-12 bg-[#0c0c0c] min-h-[60vh]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        @if($categories->count() > 0)
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-6">
                @foreach($categories as $category)
                    <a href="{{ route('categories.show', $category->id) }}" class="group block text-decoration-none">
                        <div class="bg-[#151515] border border-gray-800 rounded-2xl p-6 text-center h-full transition-all duration-300 group-hover:border-gray-500 group-hover:shadow-[0_0_30px_rgba(255,255,255,0.05)] group-hover:-translate-y-2 relative overflow-hidden">
                            <!-- Subtle Hover Glow Effect -->
                            <div class="absolute inset-0 bg-gradient-to-br from-gray-800/20 to-transparent opacity-0 group-hover:opacity-100 transition duration-300 pointer-events-none rounded-2xl"></div>
                            
                            <!-- Icon Container -->
                            <div class="w-16 h-16 mx-auto bg-[#0c0c0c] border border-gray-700 rounded-2xl flex items-center justify-center mb-4 transition-all duration-300 group-hover:border-gray-400 group-hover:shadow-lg">
                                <i class="fas {{ getCategoryIcon($category->nom) }} text-2xl text-gray-400 group-hover:text-gray-200 transition duration-300"></i>
                            </div>
                            
                            <!-- Category Name -->
                            <h5 class="text-white font-bold text-lg group-hover:text-gray-300 transition mb-1 truncate">
                                {{ $category->nom }}
                            </h5>
                            
                            <!-- Description -->
                            @if($category->description)
                                <p class="text-gray-500 text-xs mb-2 line-clamp-1 max-w-[80%] mx-auto group-hover:text-gray-400 transition">
                                    {{ Str::limit($category->description, 50) }}
                                </p>
                            @endif
                            
                            <!-- Product Count Badge -->
                            <div class="inline-block mt-2 px-3 py-1 bg-[#0c0c0c] border border-gray-700/50 rounded-full text-[10px] text-gray-500 group-hover:text-gray-400 group-hover:border-gray-600 transition">
                                {{ $category->produits_count ?? 0 }} منتج
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        @else
            <!-- Empty State -->
            <div class="bg-[#151515] border border-gray-800 rounded-2xl p-12 text-center shadow-[0_0_30px_rgba(0,0,0,0.5)] relative overflow-hidden max-w-lg mx-auto">
                <div class="absolute top-0 left-0 right-0 h-[2px] bg-gradient-to-r from-transparent via-gray-400 to-transparent opacity-30"></div>
                
                <div class="w-20 h-20 bg-[#0c0c0c] rounded-full flex items-center justify-center mx-auto mb-4 border border-gray-700">
                    <i class="fas fa-tags text-3xl text-gray-500"></i>
                </div>
                <h5 class="text-xl font-bold text-white mb-2">لا توجد فئات حالياً</h5>
                <p class="text-gray-400 text-sm mb-6">نحن نعمل على إضافة فئات جديدة قريباً. تابعنا للمزيد!</p>
                <a href="{{ route('products.index') }}" class="inline-flex items-center justify-center px-6 py-3 bg-gradient-to-r from-gray-200 to-gray-400 text-black font-bold rounded-xl hover:from-gray-100 hover:to-gray-300 transition shadow-lg transform hover:scale-[1.02] duration-200">
                    <i class="fas fa-store mr-2"></i> استكشاف المنتجات
                </a>
            </div>
        @endif
        
    </div>
</section>

@endsection

@push('styles')
<style>
    /* Ensure the anchor tag takes the full height of its child */
    .group {
        display: block;
        height: 100%;
    }
</style>
@endpush

@php
/**
 * Helper function to dynamically assign FontAwesome icons based on category name
 * You can add more conditions as needed.
 */
if (!function_exists('getCategoryIcon')) {
    function getCategoryIcon($name) {
        $name = strtolower($name);
        
        if (str_contains($name, 'homme') || str_contains($name, 'رجال')) return 'fa-male';
        if (str_contains($name, 'femme') || str_contains($name, 'نساء')) return 'fa-female';
        if (str_contains($name, 'enfant') || str_contains($name, 'أطفال')) return 'fa-child';
        if (str_contains($name, 'chaussure') || str_contains($name, 'حذاء')) return 'fa-shoe-prints';
        if (str_contains($name, 'sac') || str_contains($name, 'حقيبة')) return 'fa-bag-shopping';
        if (str_contains($name, 'accessoire') || str_contains($name, 'إكسسوارات')) return 'fa-gem';
        if (str_contains($name, 'vetement') || str_contains($name, 'ملابس')) return 'fa-tshirt';
        if (str_contains($name, 'sport') || str_contains($name, 'رياضة')) return 'fa-running';
        if (str_contains($name, 'hiver') || str_contains($name, 'شتاء')) return 'fa-snowflake';
        if (str_contains($name, 'été') || str_contains($name, 'صيف')) return 'fa-sun';
        if (str_contains($name, 'marque') || str_contains($name, 'علامة')) return 'fa-trademark';
        
        return 'fa-tags'; // Default icon
    }
}
@endphp