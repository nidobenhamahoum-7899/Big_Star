@extends('layouts.app')

@section('title', 'Viking Store | سلة التسوق')

@section('content')

<!-- ================= PAGE HEADER ================= -->
<section class="relative pt-20 pb-10 bg-gradient-to-b from-[#0c0c0c] via-[#151515] to-[#0c0c0c] border-b border-gray-800">
    <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/black-felt.png')] opacity-10 pointer-events-none"></div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-right">
        <h1 class="text-3xl md:text-4xl font-black text-white tracking-tight mb-2">
            <span class="text-transparent bg-clip-text bg-gradient-to-r from-gray-300 to-gray-500">Viking Store</span> | سلة التسوق
        </h1>
        <p class="text-gray-400 text-sm">مراجعة منتجاتك وتعديل الكميات قبل إتمام الطلب</p>
    </div>
</section>

<!-- ================= CART SECTION ================= -->
<section class="py-12 bg-[#0c0c0c] min-h-[60vh]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        @if(count($cartItems) > 0)
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                
                <!-- ================= CART ITEMS (2/3 width) ================= -->
                <div class="lg:col-span-2">
                    <div class="bg-[#151515] border border-gray-800 rounded-2xl p-6 md:p-8 shadow-[0_0_30px_rgba(0,0,0,0.5)] relative overflow-hidden">
                        <!-- Subtle Top Glow -->
                        <div class="absolute top-0 left-0 right-0 h-[2px] bg-gradient-to-r from-transparent via-gray-400 to-transparent opacity-30"></div>
                        
                        <div class="overflow-x-auto">
                            <table class="w-full text-right border-collapse">
                                <thead>
                                    <tr class="border-b border-gray-800 text-xs text-gray-400 uppercase tracking-wider">
                                        <th class="py-4 px-4 font-bold text-white text-right">المنتج</th>
                                        <th class="py-4 px-4 font-bold text-white text-center">السعر</th>
                                        <th class="py-4 px-4 font-bold text-white text-center">الكمية</th>
                                        <th class="py-4 px-4 font-bold text-white text-center">المجموع</th>
                                        <th class="py-4 px-4 font-bold text-white text-center">إجراء</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-800/50">
                                    @foreach($cartItems as $item)
                                        <tr class="hover:bg-[#1f1f1f] transition duration-200 group">
                                            <td class="py-4 px-4">
                                                <div class="flex items-center gap-4">
                                                    @if($item['product']->images->first())
                                                        <img src="{{ asset('storage/' . $item['product']->images->first()->image_path) }}" 
                                                             class="w-16 h-16 rounded-xl object-cover border border-gray-700 group-hover:border-gray-500 transition"
                                                             alt="{{ $item['product']->nom_produit }}">
                                                    @else
                                                        <div class="w-16 h-16 bg-[#0c0c0c] rounded-xl flex items-center justify-center border border-gray-700">
                                                            <i class="fas fa-image text-gray-600"></i>
                                                        </div>
                                                    @endif
                                                    <div>
                                                        <div class="text-white font-bold text-sm group-hover:text-gray-300 transition">
                                                            {{ $item['product']->nom_produit }}
                                                        </div>
                                                        <div class="text-xs text-gray-500 mt-1">
                                                            <span class="border border-gray-700/50 rounded-full px-2 py-0.5 bg-[#0c0c0c]">
                                                                في المخزون: {{ $item['product']->nb_rest }}
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="py-4 px-4 text-gray-300 text-sm text-center">{{ number_format($item['product']->prix, 2) }} <span class="text-xs text-gray-500">د.ج</span></td>
                                            
                                            <td class="py-4 px-4 text-center">
                                                <form action="{{ route('cart.update', $item['product']->id) }}" method="POST" class="inline-block quantity-form">
                                                    @csrf
                                                    @method('PATCH')
                                                    <div class="relative inline-flex items-center bg-[#0c0c0c] border border-gray-700 rounded-lg">
                                                        <button type="button" onclick="decrementQty(this)" class="px-2 py-1 text-gray-400 hover:text-white transition">-</button>
                                                        <input type="number" name="quantity" value="{{ $item['quantity'] }}" 
                                                               min="1" max="{{ $item['product']->nb_rest }}" 
                                                               class="w-12 bg-transparent text-white text-center font-bold focus:outline-none appearance-none quantity-input"
                                                               data-product-id="{{ $item['product']->id }}" readonly>
                                                        <button type="button" onclick="incrementQty(this, {{ $item['product']->nb_rest }})" class="px-2 py-1 text-gray-400 hover:text-white transition">+</button>
                                                    </div>
                                                </form>
                                            </td>
                                            
                                            <td class="py-4 px-4 text-white font-bold text-sm text-center">{{ number_format($item['subtotal'], 2) }} <span class="text-xs text-gray-500 font-normal">د.ج</span></td>
                                            
                                            <td class="py-4 px-4 text-center">
                                                <form action="{{ route('cart.remove', $item['product']->id) }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="inline-flex items-center justify-center p-2 border border-red-900/50 rounded-lg text-red-400 bg-transparent hover:bg-red-900/20 hover:text-red-300 hover:border-red-800 transition-all duration-200" onclick="return confirm('هل أنت متأكد من حذف هذا المنتج؟')">
                                                        <i class="fas fa-trash-alt text-sm"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        
                        <!-- Clear Cart Button -->
                        <div class="mt-6 pt-4 border-t border-gray-800/50 flex justify-end">
                            <form action="{{ route('cart.clear') }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="inline-flex items-center gap-2 px-5 py-2.5 border border-gray-700 text-sm font-bold rounded-xl text-gray-400 bg-transparent hover:bg-gray-900 hover:text-white hover:border-gray-500 transition-all duration-300" onclick="return confirm('هل أنت متأكد من حذف جميع المنتجات من السلة؟')">
                                    <i class="fas fa-trash-alt text-xs"></i> تفريغ السلة
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- ================= CART SUMMARY (1/3 width) ================= -->
                <div class="lg:col-span-1">
                    <div class="bg-[#151515] border border-gray-800 rounded-2xl p-6 shadow-[0_0_30px_rgba(0,0,0,0.5)] relative overflow-hidden sticky top-24">
                        <div class="absolute top-0 left-0 right-0 h-[2px] bg-gradient-to-r from-transparent via-gray-400 to-transparent opacity-30"></div>
                        
                        <h5 class="text-lg font-bold text-white mb-6 text-right border-b border-gray-800/50 pb-4">
                            <i class="fas fa-receipt mr-2 text-gray-400"></i> ملخص السلة
                        </h5>
                        
                        <div class="space-y-3 text-right">
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-400">المجموع الفرعي:</span>
                                <span class="text-white font-medium">{{ number_format($total, 2) }} <span class="text-xs text-gray-500">د.ج</span></span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-400">رسوم التوصيل:</span>
                                <span class="text-gray-500">يتم حسابها لاحقاً</span>
                            </div>
                        </div>
                        
                        <div class="mt-6 pt-4 border-t border-gray-800/50">
                            <div class="flex justify-between items-center text-lg">
                                <span class="text-gray-400 font-bold">الإجمالي النهائي:</span>
                                <span class="text-white font-black text-2xl bg-gradient-to-r from-gray-200 to-gray-400 bg-clip-text text-transparent">
                                    {{ number_format($total, 2) }} <span class="text-xs text-gray-500 font-bold">د.ج</span>
                                </span>
                            </div>
                        </div>
                        
                        <div class="mt-6 pt-4 border-t border-gray-800/50">
                            <a href="{{ route('checkout.index') }}" class="block w-full py-3.5 bg-gradient-to-r from-gray-200 to-gray-400 text-black font-bold rounded-xl hover:from-gray-100 hover:to-gray-300 transition shadow-lg transform hover:scale-[1.02] duration-200 text-center text-lg">
                                <i class="fas fa-lock mr-2"></i> إتمام الطلب
                            </a>
                        </div>
                        
                        <div class="mt-4 text-center">
                            <a href="{{ route('products.index') }}" class="text-sm text-gray-500 hover:text-gray-300 transition underline">
                                <i class="fas fa-arrow-left mr-1"></i> متابعة التسوق
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            
        @else
            <!-- Empty State -->
            <div class="bg-[#151515] border border-gray-800 rounded-2xl p-12 text-center shadow-[0_0_30px_rgba(0,0,0,0.5)] relative overflow-hidden max-w-lg mx-auto">
                <div class="absolute top-0 left-0 right-0 h-[2px] bg-gradient-to-r from-transparent via-gray-400 to-transparent opacity-30"></div>
                
                <div class="w-20 h-20 bg-[#0c0c0c] rounded-full flex items-center justify-center mx-auto mb-4 border border-gray-700">
                    <i class="fas fa-shopping-cart text-3xl text-gray-500"></i>
                </div>
                <h5 class="text-xl font-bold text-white mb-2">سلتك فارغة</h5>
                <p class="text-gray-400 text-sm mb-6">يبدو أنك لم تضف أي منتجات بعد. استكشف تشكيلتنا وابدأ التسوق الآن!</p>
                <a href="{{ route('products.index') }}" class="inline-flex items-center justify-center px-6 py-3 bg-gradient-to-r from-gray-200 to-gray-400 text-black font-bold rounded-xl hover:from-gray-100 hover:to-gray-300 transition shadow-lg transform hover:scale-[1.02] duration-200">
                    <i class="fas fa-store mr-2"></i> استكشاف المنتجات
                </a>
            </div>
        @endif
        
    </div>
</section>

@endsection

@push('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        // Auto-submit when quantity changes
        $('.quantity-input').on('change', function() {
            $(this).closest('form').submit();
        });
    });

    // Custom Increment/Decrement functions for the + and - buttons
    function incrementQty(btn, max) {
        let input = $(btn).closest('.inline-flex').find('.quantity-input');
        let val = parseInt(input.val());
        if (val < max) {
            input.val(val + 1).trigger('change');
        }
    }

    function decrementQty(btn) {
        let input = $(btn).closest('.inline-flex').find('.quantity-input');
        let val = parseInt(input.val());
        if (val > 1) {
            input.val(val - 1).trigger('change');
        }
    }
</script>
@endpush