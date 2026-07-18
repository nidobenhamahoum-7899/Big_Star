@extends('layouts.app')

@section('title', 'Viking Store | منتجاتنا')

@section('content')


<!-- ================= MAIN CONTENT ================= -->
<section class="py-12 bg-[#0c0c0c]">
    <div class="max-w-9xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
            
            <!-- ================= SIDEBAR FILTERS ================= -->
            <div class="lg:col-span-1 order-2 lg:order-1">
                <div class="bg-[#181818] border border-gray-800 rounded-2xl p-6 sticky top-24 shadow-xl">
                    <div class="flex items-center justify-between mb-6 border-b border-gray-800 pb-4">
                        <h5 class="text-xl font-bold text-white">تصفية البحث</h5>
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 text-gray-400">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3c2.755 0 5.455.232 8.083.678.533.09.917.556.917 1.096v1.044a2.25 2.25 0 01-.659 1.591l-5.432 5.432a2.25 2.25 0 00-.659 1.591v2.927a2.25 2.25 0 01-1.244 2.013L9.75 21v-6.568a2.25 2.25 0 00-.659-1.591L3.659 7.409A2.25 2.25 0 013 5.818V4.774c0-.54.384-1.006.917-1.096A48.32 48.32 0 0112 3z" />
                        </svg>
                    </div>
                    
                    <form method="GET" action="{{ route('products.index') }}" class="space-y-6 text-right">
                        <!-- Categories -->
                        <div>
                            <label class="block text-sm font-bold text-gray-300 mb-2">الفئة</label>
                            <select name="category" class="w-full bg-[#0c0c0c] border border-gray-700 rounded-lg py-2.5 px-3 text-gray-300 focus:outline-none focus:border-gray-500 focus:ring-1 focus:ring-gray-500 transition appearance-none" onchange="this.form.submit()">
                                <option value="">جميع الفئات</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                        {{ $category->nom }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        
                        <!-- Price Range -->
                        <div>
                            <label class="block text-sm font-bold text-gray-300 mb-2">السعر (د.ج)</label>
                            <div class="flex gap-2">
                                <div class="relative w-1/2">
                                    <input type="number" name="min_price" placeholder="الحد الأدنى" value="{{ request('min_price') }}" class="w-full bg-[#0c0c0c] border border-gray-700 rounded-lg py-2 px-3 text-gray-300 placeholder-gray-600 focus:outline-none focus:border-gray-500 focus:ring-1 focus:ring-gray-500 transition">
                                </div>
                                <div class="relative w-1/2">
                                    <input type="number" name="max_price" placeholder="الحد الأقصى" value="{{ request('max_price') }}" class="w-full bg-[#0c0c0c] border border-gray-700 rounded-lg py-2 px-3 text-gray-300 placeholder-gray-600 focus:outline-none focus:border-gray-500 focus:ring-1 focus:ring-gray-500 transition">
                                </div>
                            </div>
                        </div>
                        
                        <!-- Sort By -->
                        <div>
                            <label class="block text-sm font-bold text-gray-300 mb-2">ترتيب حسب</label>
                            <select name="sort" class="w-full bg-[#0c0c0c] border border-gray-700 rounded-lg py-2.5 px-3 text-gray-300 focus:outline-none focus:border-gray-500 focus:ring-1 focus:ring-gray-500 transition appearance-none" onchange="this.form.submit()">
                                <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>الأحدث</option>
                                <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>السعر: من الأقل للأعلى</option>
                                <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>السعر: من الأعلى للأقل</option>
                                <option value="popular" {{ request('sort') == 'popular' ? 'selected' : '' }}>الأكثر رواجاً</option>
                            </select>
                        </div>
                        
                        <!-- Buttons -->
                        <div class="space-y-3 pt-2">
                            <button type="submit" class="w-full py-3 bg-gradient-to-r from-gray-200 to-gray-400 text-black font-bold rounded-xl hover:from-gray-100 hover:to-gray-300 transition shadow-lg transform hover:scale-[1.02] duration-200">
                                تطبيق الفلاتر
                            </button>
                            <a href="{{ route('products.index') }}" class="block w-full py-3 border border-gray-700 text-gray-400 text-center font-semibold rounded-xl hover:bg-gray-900 hover:text-white transition">
                                إعادة تعيين
                            </a>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- ================= PRODUCTS GRID ================= -->
            <div class="lg:col-span-3 order-1 lg:order-2">
                
                <!-- Results Summary -->
                <div class="flex justify-between items-center mb-8 border-b border-gray-800 pb-4">
                    <div class="text-gray-400 text-sm font-medium">
                        عرض <span class="text-white">{{ $products->firstItem() ?? 0 }}</span> - <span class="text-white">{{ $products->lastItem() ?? 0 }}</span> من أصل <span class="text-white font-bold">{{ $products->total() }}</span> منتج
                    </div>
                    <div class="hidden md:flex items-center gap-3 text-sm text-gray-400">
                        <span>عرض كـ:</span>
                        <button class="bg-[#181818] p-2 rounded border border-gray-700 text-white"><svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M5 3a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2V5a2 2 0 00-2-2H5zM5 11a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2v-2a2 2 0 00-2-2H5zM11 5a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V5zM11 13a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg></button>
                        <button class="p-2 rounded text-gray-500 hover:text-gray-300 transition"><svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M2 4a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H3a1 1 0 01-1-1V4zM2 10a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H3a1 1 0 01-1-1v-2zM2 16a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H3a1 1 0 01-1-1v-2z"></path></svg></button>
                    </div>
                </div>

                <!-- Grid -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @forelse($products as $product)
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
                    @empty
                        <div class="col-span-full py-16 text-center">
                            <div class="bg-[#181818] border border-gray-800 rounded-2xl p-12 max-w-md mx-auto">
                                <svg class="w-16 h-16 text-gray-600 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                                <h4 class="text-xl font-bold text-white mb-2">لا توجد منتجات</h4>
                                <p class="text-gray-400 text-sm">لم نعثر على منتجات تطابق معايير البحث الخاصة بك.</p>
                            </div>
                        </div>
                    @endforelse
                </div>
                
                <!-- ================= PAGINATION ================= -->
                <div class="mt-10 flex justify-center">
                    <div class="flex items-center gap-2 bg-[#181818] border border-gray-800 rounded-xl p-2 shadow-xl">
                        {{ $products->appends(request()->query())->onEachSide(1)->links('pagination::tailwind') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection