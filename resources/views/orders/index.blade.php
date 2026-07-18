@extends('layouts.app')

@section('title', 'Viking Store | طلباتي')

@section('content')



<!-- ================= ORDERS LIST ================= -->
<section class="py-12 bg-[#0c0c0c] min-h-[60vh]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        @if($orders->count() > 0)
            <div class="bg-[#151515] border border-gray-800 rounded-2xl p-6 shadow-[0_0_30px_rgba(0,0,0,0.5)] relative overflow-hidden">
                <!-- Subtle Top Glow -->
                <div class="absolute top-0 left-0 right-0 h-[2px] bg-gradient-to-r from-transparent via-gray-400 to-transparent opacity-30"></div>

                <!-- Responsive Table Wrapper -->
                <div class="overflow-x-auto">
                    <table class="w-full text-right border-collapse">
                        <thead>
                            <tr class="border-b border-gray-800 text-sm text-gray-400 uppercase tracking-wider">
                                <th class="py-4 px-4 font-bold text-white">رقم الطلب</th>
                                <th class="py-4 px-4 font-bold text-white">المنتج</th>
                                <th class="py-4 px-4 font-bold text-white text-center">الكمية</th>
                                <th class="py-4 px-4 font-bold text-white">السعر الإجمالي</th>
                                <th class="py-4 px-4 font-bold text-white text-center">الحالة</th>
                                <th class="py-4 px-4 font-bold text-white text-center">حالة التوصيل</th>
                                <th class="py-4 px-4 font-bold text-white">التاريخ</th>
                                <th class="py-4 px-4 font-bold text-white text-center">إجراءات</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-800/50">
                            @foreach($orders as $order)
                                <tr class="hover:bg-[#1f1f1f] transition duration-200 group">
                                    <td class="py-4 px-4 text-gray-300 font-semibold text-sm">#{{ $order->id }}</td>
                                    <td class="py-4 px-4 text-white font-medium text-sm truncate max-w-[150px]">{{ $order->produit->nom_produit }}</td>
                                    <td class="py-4 px-4 text-gray-300 text-sm text-center">{{ $order->Qte }}</td>
                                    <td class="py-4 px-4 text-gray-300 font-bold text-sm">{{ number_format($order->Qte * $order->produit->prix, 2) }} <span class="text-xs text-gray-500">د.ج</span></td>
                                    
                                    <!-- Order Status -->
                                    <td class="py-4 px-4 text-center">
                                        @if($order->etat == 0)
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-900/30 text-yellow-400 border border-yellow-800/50">
                                                <span class="w-1.5 h-1.5 bg-yellow-400 rounded-full mr-2"></span> قيد الانتظار
                                            </span>
                                        @elseif($order->etat == 1)
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-900/30 text-blue-400 border border-blue-800/50">
                                                <span class="w-1.5 h-1.5 bg-blue-400 rounded-full mr-2"></span> قيد المعالجة
                                            </span>
                                        @elseif($order->etat == 2)
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-900/30 text-green-400 border border-green-800/50">
                                                <span class="w-1.5 h-1.5 bg-green-400 rounded-full mr-2"></span> مكتمل
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-900/30 text-red-400 border border-red-800/50">
                                                <span class="w-1.5 h-1.5 bg-red-400 rounded-full mr-2"></span> ملغي
                                            </span>
                                        @endif
                                    </td>
                                    
                                    <!-- Delivery Status -->
                                    <td class="py-4 px-4 text-center">
                                        @if($order->etat_de_livraison == 0)
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-700/30 text-gray-400 border border-gray-600/50">
                                                <span class="w-1.5 h-1.5 bg-gray-400 rounded-full mr-2"></span> قيد الانتظار
                                            </span>
                                        @elseif($order->etat_de_livraison == 1)
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-indigo-900/30 text-indigo-400 border border-indigo-800/50">
                                                <span class="w-1.5 h-1.5 bg-indigo-400 rounded-full mr-2"></span> شحن
                                            </span>
                                        @elseif($order->etat_de_livraison == 2)
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-900/30 text-green-400 border border-green-800/50">
                                                <span class="w-1.5 h-1.5 bg-green-400 rounded-full mr-2"></span> تم التوصيل
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-orange-900/30 text-orange-400 border border-orange-800/50">
                                                <span class="w-1.5 h-1.5 bg-orange-400 rounded-full mr-2"></span> إرجاع
                                            </span>
                                        @endif
                                    </td>
                                    
                                    <td class="py-4 px-4 text-gray-400 text-sm">{{ $order->created_at->format('Y-m-d') }}</td>
                                    
                                    <!-- Actions -->
                                    <td class="py-4 px-4 text-center flex flex-col sm:flex-row gap-2 justify-center">
                                        <a href="{{ route('orders.show', $order->id) }}" class="inline-flex items-center justify-center px-3 py-1.5 border border-gray-700 text-xs font-bold rounded-lg text-gray-300 bg-transparent hover:bg-gray-900 hover:text-white hover:border-gray-500 transition-all duration-300">
                                            التفاصيل
                                        </a>
                                        
                                        @if(in_array($order->etat, [0, 1]))
                                            <form action="{{ route('orders.cancel', $order->id) }}" method="POST" class="inline-block">
                                                @csrf
                                                @method('POST')
                                                <button type="submit" class="inline-flex items-center justify-center px-3 py-1.5 border border-red-900/50 text-xs font-bold rounded-lg text-red-400 bg-transparent hover:bg-red-900/20 hover:text-red-300 hover:border-red-800 transition-all duration-300" onclick="return confirm('هل أنت متأكد من إلغاء هذا الطلب؟')">
                                                    إلغاء
                                                </button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                <!-- Pagination -->
                <div class="mt-6 flex justify-center border-t border-gray-800 pt-6">
                    {{ $orders->appends(request()->query())->links('pagination::tailwind') }}
                </div>
            </div>
            
        @else
            <!-- Empty State -->
            <div class="bg-[#151515] border border-gray-800 rounded-2xl p-12 text-center shadow-[0_0_30px_rgba(0,0,0,0.5)] relative overflow-hidden max-w-lg mx-auto">
                <div class="absolute top-0 left-0 right-0 h-[2px] bg-gradient-to-r from-transparent via-gray-400 to-transparent opacity-30"></div>
                
                <div class="w-20 h-20 bg-[#0c0c0c] rounded-full flex items-center justify-center mx-auto mb-4 border border-gray-700">
                    <i class="fas fa-box-open text-3xl text-gray-500"></i>
                </div>
                <h5 class="text-xl font-bold text-white mb-2">لا توجد طلبات بعد</h5>
                <p class="text-gray-400 text-sm mb-6">ابدأ رحلة التسوق الخاصة بك مع Viking Store واستمتع بأفضل الملابس.</p>
                <a href="{{ route('products.index') }}" class="inline-flex items-center justify-center px-6 py-3 bg-gradient-to-r from-gray-200 to-gray-400 text-black font-bold rounded-xl hover:from-gray-100 hover:to-gray-300 transition shadow-lg transform hover:scale-[1.02] duration-200">
                    <i class="fas fa-shopping-bag mr-2"></i> ابدأ التسوق الآن
                </a>
            </div>
        @endif
        
    </div>
</section>

@endsection