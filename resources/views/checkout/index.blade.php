@extends('layouts.app')

@section('title', 'Viking Store | إتمام الطلب')

@section('content')

<!-- ================= PAGE HEADER ================= -->
<section class="relative pt-20 pb-10 bg-gradient-to-b from-[#0c0c0c] via-[#151515] to-[#0c0c0c] border-b border-gray-800">
    <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/black-felt.png')] opacity-10 pointer-events-none"></div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-right">
        <h1 class="text-3xl md:text-4xl font-black text-white tracking-tight mb-2">
            إتمام <span class="text-transparent bg-clip-text bg-gradient-to-r from-gray-300 to-gray-500">الطلب</span>
        </h1>
        <p class="text-gray-400 text-sm">أدخل معلومات التوصيل الخاصة بك لإتمام عملية الشراء</p>
    </div>
</section>

<!-- ================= CHECKOUT SECTION ================= -->
<section class="py-12 bg-[#0c0c0c] min-h-[60vh]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <!-- ================= CHECKOUT FORM (2/3 width) ================= -->
            <div class="lg:col-span-2">
                <div class="bg-[#151515] border border-gray-800 rounded-2xl p-6 md:p-8 shadow-[0_0_30px_rgba(0,0,0,0.5)] relative overflow-hidden">
                    <!-- Subtle Top Glow -->
                    <div class="absolute top-0 left-0 right-0 h-[2px] bg-gradient-to-r from-transparent via-gray-400 to-transparent opacity-30"></div>
                    
                    <form action="{{ route('checkout.process') }}" method="POST" id="checkoutForm" class="space-y-6 text-right">
                        @csrf
                        
                        <!-- Contact Information -->
                        <div>
                            <h5 class="text-lg font-bold text-white mb-4 border-b border-gray-800/50 pb-3">معلومات الاتصال</h5>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-bold text-gray-300 mb-2">الاسم الكامل</label>
                                    <input type="text" class="w-full bg-[#0c0c0c] border border-gray-700 rounded-xl py-3 px-4 text-gray-300 cursor-not-allowed opacity-70" value="{{ $user->name }}" readonly>
                                </div>
                                <div>
                                    <label class="block text-sm font-bold text-gray-300 mb-2">البريد الإلكتروني</label>
                                    <input type="email" class="w-full bg-[#0c0c0c] border border-gray-700 rounded-xl py-3 px-4 text-gray-300 cursor-not-allowed opacity-70" value="{{ $user->email }}" readonly>
                                </div>
                            </div>
                            <div class="mt-4">
                                <label class="block text-sm font-bold text-gray-300 mb-2">رقم الهاتف</label>
                                <input type="tel" class="w-full bg-[#0c0c0c] border border-gray-700 rounded-xl py-3 px-4 text-gray-300 cursor-not-allowed opacity-70" value="{{ $user->tel }}" readonly>
                            </div>
                        </div>
                        
                        <!-- Delivery Options -->
                        <div class="mt-6">
                            <h5 class="text-lg font-bold text-white mb-4 border-b border-gray-800/50 pb-3">خيارات التوصيل</h5>
                            <div class="space-y-3">
                                <label class="flex items-center gap-3 p-4 bg-[#0c0c0c] border border-gray-700 rounded-xl cursor-pointer hover:bg-[#1f1f1f] transition group">
                                    <input type="radio" name="delivery_type" value="pickup" checked class="w-4 h-4 text-gray-400 bg-[#0c0c0c] border-gray-600 focus:ring-gray-500 focus:ring-2 accent-gray-400">
                                    <span class="text-white font-medium group-hover:text-gray-300">استلام من المتجر (مجاني)</span>
                                </label>
                                <label class="flex items-center gap-3 p-4 bg-[#0c0c0c] border border-gray-700 rounded-xl cursor-pointer hover:bg-[#1f1f1f] transition group">
                                    <input type="radio" name="delivery_type" value="delivery" class="w-4 h-4 text-gray-400 bg-[#0c0c0c] border-gray-600 focus:ring-gray-500 focus:ring-2 accent-gray-400">
                                    <span class="text-white font-medium group-hover:text-gray-300">توصيل إلى المنزل</span>
                                </label>
                            </div>
                        </div>
                        
                        <!-- Delivery Address (Hidden initially) -->
                        <div id="deliveryAddress" style="display: none;" class="mt-6 pt-4 border-t border-gray-800/50">
                            <h5 class="text-lg font-bold text-white mb-4">عنوان التوصيل</h5>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-bold text-gray-300 mb-2">الولاية</label>
                                    <select name="wilaya_id" id="wilaya_id" class="w-full bg-[#0c0c0c] border border-gray-700 rounded-xl py-3 px-4 text-gray-300 focus:outline-none focus:border-gray-500 focus:ring-1 focus:ring-gray-500 transition appearance-none">
                                        <option value="">اختر الولاية</option>
                                        @foreach($wilayas as $wilaya)
                                            <option value="{{ $wilaya->id }}">{{ $wilaya->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-bold text-gray-300 mb-2">البلدية</label>
                                    <select name="commune_id" id="commune_id" class="w-full bg-[#0c0c0c] border border-gray-700 rounded-xl py-3 px-4 text-gray-300 focus:outline-none focus:border-gray-500 focus:ring-1 focus:ring-gray-500 transition appearance-none">
                                        <option value="">اختر البلدية</option>
                                    </select>
                                </div>
                            </div>
                            <div class="mt-4">
                                <label class="block text-sm font-bold text-gray-300 mb-2">العنوان الكامل</label>
                                <textarea name="address" class="w-full bg-[#0c0c0c] border border-gray-700 rounded-xl py-3 px-4 text-gray-300 placeholder-gray-600 focus:outline-none focus:border-gray-500 focus:ring-1 focus:ring-gray-500 transition" rows="3" placeholder="الشارع، المبنى، رقم الشقة..."></textarea>
                            </div>
                        </div>
                        
                        <!-- Submit Button -->
                        <button type="submit" class="w-full py-4 bg-gradient-to-r from-gray-200 to-gray-400 text-black font-bold rounded-xl hover:from-gray-100 hover:to-gray-300 transition shadow-lg transform hover:scale-[1.01] duration-200 mt-6 text-lg">
                            <i class="fas fa-check-circle mr-2"></i> تأكيد الطلب
                        </button>
                    </form>
                </div>
            </div>

            <!-- ================= ORDER SUMMARY (1/3 width) ================= -->
            <div class="lg:col-span-1">
                <div class="bg-[#151515] border border-gray-800 rounded-2xl p-6 shadow-[0_0_30px_rgba(0,0,0,0.5)] relative overflow-hidden sticky top-24">
                    <div class="absolute top-0 left-0 right-0 h-[2px] bg-gradient-to-r from-transparent via-gray-400 to-transparent opacity-30"></div>
                    
                    <h5 class="text-lg font-bold text-white mb-6 text-right border-b border-gray-800/50 pb-4">
                        <i class="fas fa-receipt mr-2 text-gray-400"></i> ملخص الطلب
                    </h5>
                    
                    <div class="space-y-3 text-right">
                        @foreach($cartItems as $item)
                            <div class="flex justify-between items-center text-sm group py-1">
                                <div class="flex flex-col">
                                    <span class="text-gray-300 group-hover:text-white transition">{{ $item['product']->nom_produit }}</span>
                                    <span class="text-xs text-gray-500">الكمية: {{ $item['quantity'] }}</span>
                                </div>
                                <span class="text-white font-medium">{{ number_format($item['subtotal'], 2) }} <span class="text-xs text-gray-500">د.ج</span></span>
                            </div>
                        @endforeach
                    </div>
                    
                    <div class="mt-6 pt-4 border-t border-gray-800/50">
                        <div class="flex justify-between items-center text-lg">
                            <span class="text-gray-400 font-bold">الإجمالي:</span>
                            <span class="text-white font-black text-2xl bg-gradient-to-r from-gray-200 to-gray-400 bg-clip-text text-transparent">{{ number_format($total, 2) }} <span class="text-xs text-gray-500 font-bold">د.ج</span></span>
                        </div>
                    </div>
                    
                    <div class="mt-6 pt-4 border-t border-gray-800/50 text-center">
                        <a href="{{ route('cart.index') }}" class="inline-flex items-center justify-center w-full py-2.5 border border-gray-700 text-sm font-bold rounded-xl text-gray-300 bg-transparent hover:bg-gray-900 hover:text-white hover:border-gray-500 transition-all duration-300">
                            <i class="fas fa-arrow-left mr-2"></i> تعديل السلة
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection

@push('scripts')
<!-- jQuery is needed for your Dynamic Wilaya/Commune logic. Kept here at the bottom. -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        // Toggle Delivery Address section
        $('input[name="delivery_type"]').change(function() {
            if ($(this).val() === 'delivery') {
                $('#deliveryAddress').fadeIn(200);
            } else {
                $('#deliveryAddress').fadeOut(200);
            }
        });
        
        // Dynamic Commune loading based on Wilaya selection
        $('#wilaya_id').change(function() {
            var wilayaId = $(this).val();
            if (wilayaId) {
                $.get('/api/communes/' + wilayaId, function(data) {
                    $('#commune_id').empty().append('<option value="">اختر البلدية</option>');
                    $.each(data, function(key, value) {
                        $('#commune_id').append('<option value="' + value.id + '">' + value.name + '</option>');
                    });
                });
            } else {
                $('#commune_id').empty().append('<option value="">اختر البلدية</option>');
            }
        });
    });
</script>
@endpush