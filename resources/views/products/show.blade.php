@extends('layouts.app')

@section('title', $product->nom_produit . ' | Viking Store')

@section('content')

<!-- ================= PAGE HEADER ================= -->
<section class="relative pt-20 pb-8 bg-gradient-to-b from-[#0c0c0c] via-[#151515] to-[#0c0c0c] border-b border-gray-800">
    <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/black-felt.png')] opacity-10 pointer-events-none"></div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Breadcrumb -->
        <nav class="flex text-sm text-gray-500 mb-4" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 space-x-reverse md:space-x-3">
                <li class="inline-flex items-center">
                    <a href="/" class="hover:text-white transition">الرئيسية</a>
                </li>
                <li>
                    <div class="flex items-center">
                        <svg class="w-3 h-3 mx-1 text-gray-600 rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        <a href="{{ route('products.index') }}" class="ml-1 text-gray-400 hover:text-white transition md:ml-2">المنتجات</a>
                    </div>
                </li>
                <li aria-current="page">
                    <div class="flex items-center">
                        <svg class="w-3 h-3 mx-1 text-gray-600 rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        <span class="ml-1 text-gray-200 md:ml-2 font-medium">{{ $product->nom_produit }}</span>
                    </div>
                </li>
            </ol>
        </nav>
        <h1 class="text-3xl md:text-4xl font-black text-white tracking-tight">تفاصيل المنتج</h1>
    </div>
</section>

<!-- ================= PRODUCT MAIN SECTION ================= -->
<section class="py-12 bg-[#0c0c0c]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
            
            <!-- LEFT: PRODUCT IMAGE GALLERY -->
            <div class="flex flex-col gap-4 order-2 lg:order-1">
                <!-- Main Image -->
                <div class="relative bg-[#181818] rounded-2xl border border-gray-800 overflow-hidden shadow-2xl h-[400px] md:h-[500px] flex items-center justify-center">
                    @if($product->images->first())
                        <img id="mainProductImage" src="{{ asset('storage/' . $product->images->first()->image_path) }}" 
                             class="w-full h-full object-cover transition-all duration-300"
                             alt="{{ $product->nom_produit }}">
                    @else
                        <div class="flex items-center justify-center text-gray-600">
                            <svg class="w-24 h-24 opacity-20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        </div>
                    @endif

                    <!-- Stock Badge -->
                    <div class="absolute top-4 right-4">
                        @if($product->nb_rest > 0)
                            <span class="bg-green-900/80 backdrop-blur-sm text-green-300 text-xs font-bold px-3 py-1.5 rounded-full border border-green-800">
                                متوفر ({{ $product->nb_rest }} قطع)
                            </span>
                        @else
                            <span class="bg-red-900/80 backdrop-blur-sm text-red-300 text-xs font-bold px-3 py-1.5 rounded-full border border-red-800">
                                نفد من المخزون
                            </span>
                        @endif
                    </div>
                </div>

                <!-- Thumbnails -->
                @if($product->images->count() > 1)
                <div class="grid grid-cols-4 gap-3">
                    @foreach($product->images as $key => $image)
                    <div class="cursor-pointer rounded-xl overflow-hidden border-2 border-transparent hover:border-gray-500 transition-all duration-300 bg-[#181818] h-20 md:h-24"
                         onclick="document.getElementById('mainProductImage').src = '{{ asset('storage/' . $image->image_path) }}'; this.classList.add('border-gray-400')">
                        <img src="{{ asset('storage/' . $image->image_path) }}" 
                             class="w-full h-full object-cover hover:opacity-90 transition"
                             alt="Product thumbnail {{ $key+1 }}">
                    </div>
                    @endforeach
                </div>
                @endif
            </div>

            <!-- RIGHT: PRODUCT DETAILS -->
            <div class="flex flex-col justify-start order-1 lg:order-2 text-right">
                <h1 class="text-4xl md:text-5xl font-black text-white mb-3">{{ $product->nom_produit }}</h1>
                
                <!-- Category & Rating -->
                <div class="flex flex-wrap items-center justify-between gap-4 mb-6 border-b border-gray-800 pb-4">
                    <div class="flex items-center gap-3">
                        <a href="{{ route('categories.show', $product->categorie_id) }}" class="text-sm font-semibold text-gray-400 hover:text-white border border-gray-700 rounded-full px-4 py-1 transition bg-[#181818]">
                            {{ $product->categorie->nom }}
                        </a>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="flex text-yellow-500 text-sm">
                            @for($i = 1; $i <= 5; $i++)
                                <svg class="w-4 h-4 {{ $i <= round($avgRating) ? 'text-yellow-500' : 'text-gray-600' }}" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                            @endfor
                        </div>
                        <span class="text-sm text-gray-400 border-r border-gray-700 pr-3 pl-1">({{ $reviewsCount }} تقييم)</span>
                    </div>
                </div>
                
                <!-- Price -->
                <div class="mb-6">
                    <div class="flex items-baseline gap-2">
                        <span class="text-4xl font-black text-white">{{ number_format($product->prix, 2) }}</span>
                        <span class="text-xl text-gray-400 font-semibold">د.ج</span>
                    </div>
                </div>
                
                <!-- Description -->
                <div class="mb-8">
                    <h4 class="text-lg font-bold text-white mb-2">الوصف</h4>
                    <p class="text-gray-400 leading-relaxed text-sm">{{ $product->description }}</p>
                </div>
                
                <!-- Add to Cart Form -->
                @if($product->nb_rest > 0)
                    <form action="{{ route('cart.add', $product->id) }}" method="POST" class="mb-8">
                        @csrf
                        <div class="flex flex-wrap items-end gap-4">
                            <div>
                                <label for="quantity" class="block text-sm font-bold text-gray-300 mb-2">الكمية</label>
                                <div class="relative flex items-center bg-[#181818] border border-gray-700 rounded-xl shadow-inner">
                                    <button type="button" onclick="decrementQty()" class="px-3 py-2 text-gray-400 hover:text-white transition">-</button>
                                    <input type="number" id="quantity" name="quantity" value="1" min="1" max="{{ $product->nb_rest }}" 
                                           class="w-14 bg-transparent text-white text-center font-bold focus:outline-none appearance-none border-x border-gray-700 py-2" readonly>
                                    <button type="button" onclick="incrementQty({{ $product->nb_rest }})" class="px-3 py-2 text-gray-400 hover:text-white transition">+</button>
                                </div>
                            </div>
                            <div class="flex-1">
                                <button type="submit" class="w-full flex justify-center items-center gap-3 py-4 bg-gradient-to-r from-gray-200 to-gray-400 text-black font-bold rounded-xl hover:from-gray-100 hover:to-gray-300 transition shadow-lg transform hover:scale-[1.02] duration-200">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z" /></svg>
                                    إضافة إلى السلة
                                </button>
                            </div>
                        </div>
                    </form>
                @else
                    <div class="bg-red-900/20 border border-red-800/50 text-red-300 p-4 rounded-xl text-center font-medium mb-8">
                        عذراً، هذا المنتج غير متوفر حالياً.
                    </div>
                @endif

            </div>
        </div>
    </div>
</section>

<!-- ================= RELATED PRODUCTS ================= -->
@if($relatedProducts->count() > 0)
<section class="py-16 bg-[#0c0c0c] border-t border-gray-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-end mb-8 border-b border-gray-800 pb-4">
            <h3 class="text-2xl md:text-3xl font-bold text-white">منتجات <span class="text-gray-400">ذات صلة</span></h3>
            <a href="{{ route('products.index', ['category' => $product->categorie_id]) }}" class="text-sm font-medium text-gray-400 hover:text-white transition border-b border-transparent hover:border-gray-400 pb-1">عرض الكل</a>
        </div>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($relatedProducts as $related)
                <div class="group relative bg-[#181818] rounded-2xl overflow-hidden border border-gray-800 hover:border-gray-600 transition-all duration-300">
                    <div class="relative h-48 bg-gray-800 overflow-hidden">
                        @if($related->images->first())
                            <img src="{{ asset('storage/' . $related->images->first()->image_path) }}" 
                                 class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500 opacity-90 group-hover:opacity-100"
                                 alt="{{ $related->nom_produit }}">
                        @endif
                    </div>
                    <div class="p-5 text-right">
                        <h6 class="text-md font-bold text-white truncate mb-1">{{ $related->nom_produit }}</h6>
                        <p class="text-gray-400 font-medium mb-3">{{ number_format($related->prix, 2) }} د.ج</p>
                        <a href="{{ route('products.show', $related->id) }}" class="block w-full text-center py-2.5 border border-gray-700 text-gray-300 text-sm font-bold rounded-lg hover:bg-gray-900 hover:text-white hover:border-gray-500 transition-all duration-300">
                            عرض التفاصيل
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- ================= REVIEWS SECTION ================= -->
<section class="py-16 bg-[#0c0c0c] border-t border-gray-800">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-10">
            <h3 class="text-3xl md:text-4xl font-bold text-white mb-2">آراء <span class="text-gray-400">العملاء</span></h3>
            <p class="text-gray-500">تعرف على تجارب الآخرين مع هذا المنتج</p>
        </div>

        <!-- Add Review Form (For logged-in users who bought it) -->
        @auth
            @if($hasPurchased && !$product->stars->where('user_id', auth()->id())->first())
                <div class="bg-[#181818] border border-gray-800 rounded-2xl p-6 md:p-8 mb-10 shadow-xl">
                    <h5 class="text-xl font-bold text-white mb-4 text-right">أضف تقييمك</h5>
                    <form action="{{ route('reviews.store', $product->id) }}" method="POST">
                        @csrf
                        <div class="mb-4 text-right">
                            <label class="block text-sm font-bold text-gray-300 mb-2">التقييم</label>
                            <div class="rating-input flex flex-row-reverse justify-end gap-1">
                                @for($i = 5; $i >= 1; $i--)
                                    <input type="radio" name="value" value="{{ $i }}" id="star{{ $i }}" required class="hidden">
                                    <label for="star{{ $i }}" class="cursor-pointer text-2xl text-gray-600 hover:text-yellow-500 hover:~label transition"><i class="fas fa-star"></i></label>
                                @endfor
                            </div>
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-bold text-gray-300 mb-2 text-right">التعليق</label>
                            <textarea name="comment" rows="3" class="w-full bg-[#0c0c0c] border border-gray-700 rounded-xl p-3 text-gray-300 placeholder-gray-600 focus:outline-none focus:border-gray-500 focus:ring-1 focus:ring-gray-500 transition"></textarea>
                        </div>
                        <button type="submit" class="w-full md:w-auto py-3 px-8 bg-gradient-to-r from-gray-200 to-gray-400 text-black font-bold rounded-xl hover:from-gray-100 hover:to-gray-300 transition shadow-lg transform hover:scale-105 duration-200">
                            إرسال التقييم
                        </button>
                    </form>
                </div>
            @endif
        @endauth

        <!-- Reviews List -->
        <div class="space-y-4 text-right">
            @forelse($product->stars as $review)
                <div class="bg-[#181818] border border-gray-800 rounded-2xl p-6 hover:border-gray-600 transition duration-300">
                    <div class="flex flex-col md:flex-row md:justify-between md:items-start gap-4">
                        <div class="flex-1">
                            <div class="flex items-center gap-3 mb-2">
                                <div class="w-8 h-8 rounded-full bg-gray-700 flex items-center justify-center text-xs font-bold text-white">
                                    {{ substr($review->user->name, 0, 1) }}
                                </div>
                                <strong class="text-white">{{ $review->user->name }}</strong>
                            </div>
                            <div class="flex text-yellow-500 text-sm mb-2">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="fas fa-star {{ $i <= $review->value ? 'text-yellow-500' : 'text-gray-600' }}"></i>
                                @endfor
                            </div>
                            @if($review->comment)
                                <p class="text-gray-400 text-sm leading-relaxed">{{ $review->comment }}</p>
                            @endif
                        </div>
                        
                        <div class="flex flex-col items-end gap-2 shrink-0">
                            <small class="text-gray-500 text-xs">{{ $review->created_at->diffForHumans() }}</small>
                            
                            @auth
                                @if($review->user_id == auth()->id())
                                    <div class="flex gap-2">
                                        <button class="text-xs text-gray-400 hover:text-gray-200 border border-gray-700 px-3 py-1 rounded-full transition bg-[#0c0c0c]">تعديل</button>
                                        <form action="{{ route('reviews.destroy', $review->id) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-xs text-red-400 hover:text-red-200 border border-red-900/50 px-3 py-1 rounded-full transition bg-[#0c0c0c]" onclick="return confirm('هل أنت متأكد من حذف هذا التقييم؟')">حذف</button>
                                        </form>
                                    </div>
                                @endif
                            @endauth
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center py-12 bg-[#181818] rounded-2xl border border-gray-800">
                    <p class="text-gray-500 text-sm">لا توجد تقييمات بعد. كن أول من يقيم هذا المنتج!</p>
                </div>
            @endforelse
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
    // Quantity Increment/Decrement Logic
    function incrementQty(max) {
        let input = document.getElementById('quantity');
        let val = parseInt(input.value);
        if(val < max) input.value = val + 1;
    }
    function decrementQty() {
        let input = document.getElementById('quantity');
        let val = parseInt(input.value);
        if(val > 1) input.value = val - 1;
    }
</script>
@endpush

@push('styles')
<style>
    /* Custom Hover for Star Rating Input */
    .rating-input input:checked ~ label,
    .rating-input label:hover,
    .rating-input label:hover ~ label {
        color: #fbbf24 !important; /* Tailwind yellow-500 */
    }
    .rating-input label {
        transition: color 0.2s;
    }
    
    /* Hide number arrows in Chrome/Safari/Edge */
    input[type=number]::-webkit-inner-spin-button, 
    input[type=number]::-webkit-outer-spin-button { 
        -webkit-appearance: none; 
        margin: 0; 
    }
    input[type=number] {
        -moz-appearance: textfield;
    }
</style>
@endpush