@extends('layouts.app')

@section('title', 'Viking Store | تفاصيل الطلب #' . $order->id)

@section('content')

<!-- ================= PAGE HEADER ================= -->
<section class="relative pt-20 pb-10 bg-gradient-to-b from-[#0c0c0c] via-[#151515] to-[#0c0c0c] border-b border-gray-800">
    <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/black-felt.png')] opacity-10 pointer-events-none"></div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-right">
        <div class="flex items-center gap-2 text-sm text-gray-400 mb-2">
            <a href="{{ route('orders.index') }}" class="hover:text-white transition">طلباتي</a>
            <span class="text-gray-600">/</span>
            <span class="text-gray-200">طلب رقم #{{ $order->id }}</span>
        </div>
        <h1 class="text-3xl md:text-4xl font-black text-white tracking-tight mb-2">
            تفاصيل الطلب <span class="text-transparent bg-clip-text bg-gradient-to-r from-gray-300 to-gray-500">#{{ $order->id }}</span>
        </h1>
        <p class="text-gray-400 text-sm">مراجعة كاملة لمعلومات الطلب وحالة التوصيل</p>
    </div>
</section>

<!-- ================= ORDER DETAILS ================= -->
<section class="py-12 bg-[#0c0c0c] min-h-[60vh]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <!-- ================= MAIN DETAILS (2/3 width) ================= -->
            <div class="lg:col-span-2">
                <div class="bg-[#151515] border border-gray-800 rounded-2xl p-6 md:p-8 shadow-[0_0_30px_rgba(0,0,0,0.5)] relative overflow-hidden">
                    <!-- Subtle Top Glow -->
                    <div class="absolute top-0 left-0 right-0 h-[2px] bg-gradient-to-r from-transparent via-gray-400 to-transparent opacity-30"></div>
                    
                    <!-- Status Grid -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 mb-8 border-b border-gray-800/50 pb-8 text-right">
                        <div>
                            <div class="text-xs text-gray-500 uppercase tracking-wider mb-1">تاريخ الطلب</div>
                            <div class="text-white font-medium">{{ $order->created_at->format('F d, Y H:i') }}</div>
                        </div>
                        <div>
                            <div class="text-xs text-gray-500 uppercase tracking-wider mb-1">حالة الطلب</div>
                            <div>
                                @if($order->etat == 0)
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-yellow-900/30 text-yellow-400 border border-yellow-800/50">
                                        <span class="w-1.5 h-1.5 bg-yellow-400 rounded-full mr-2"></span> قيد الانتظار
                                    </span>
                                @elseif($order->etat == 1)
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-blue-900/30 text-blue-400 border border-blue-800/50">
                                        <span class="w-1.5 h-1.5 bg-blue-400 rounded-full mr-2"></span> قيد المعالجة
                                    </span>
                                @elseif($order->etat == 2)
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-900/30 text-green-400 border border-green-800/50">
                                        <span class="w-1.5 h-1.5 bg-green-400 rounded-full mr-2"></span> مكتمل
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-red-900/30 text-red-400 border border-red-800/50">
                                        <span class="w-1.5 h-1.5 bg-red-400 rounded-full mr-2"></span> ملغي
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                    
                    <!-- Delivery & Type Grid -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 mb-8 border-b border-gray-800/50 pb-8 text-right">
                        <div>
                            <div class="text-xs text-gray-500 uppercase tracking-wider mb-1">حالة التوصيل</div>
                            <div>
                                @if($order->etat_de_livraison == 0)
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-gray-700/30 text-gray-400 border border-gray-600/50">
                                        <span class="w-1.5 h-1.5 bg-gray-400 rounded-full mr-2"></span> قيد الانتظار
                                    </span>
                                @elseif($order->etat_de_livraison == 1)
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-indigo-900/30 text-indigo-400 border border-indigo-800/50">
                                        <span class="w-1.5 h-1.5 bg-indigo-400 rounded-full mr-2"></span> شحن
                                    </span>
                                @elseif($order->etat_de_livraison == 2)
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-900/30 text-green-400 border border-green-800/50">
                                        <span class="w-1.5 h-1.5 bg-green-400 rounded-full mr-2"></span> تم التوصيل
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-orange-900/30 text-orange-400 border border-orange-800/50">
                                        <span class="w-1.5 h-1.5 bg-orange-400 rounded-full mr-2"></span> إرجاع
                                    </span>
                                @endif
                            </div>
                        </div>
                        <div>
                            <div class="text-xs text-gray-500 uppercase tracking-wider mb-1">نوع التوصيل</div>
                            <div class="text-white font-medium">{{ ucfirst($order->type_de_livraison ?? 'استلام من المتجر') }}</div>
                        </div>
                    </div>

                    <!-- Product Table -->
                    <h5 class="text-lg font-bold text-white mb-4 text-right">المنتجات</h5>
                    <div class="overflow-x-auto rounded-xl border border-gray-800">
                        <table class="w-full text-right border-collapse">
                            <thead>
                                <tr class="bg-[#0c0c0c] border-b border-gray-800 text-xs text-gray-400 uppercase tracking-wider">
                                    <th class="py-4 px-4 font-bold text-white">المنتج</th>
                                    <th class="py-4 px-4 font-bold text-white text-center">السعر</th>
                                    <th class="py-4 px-4 font-bold text-white text-center">الكمية</th>
                                    <th class="py-4 px-4 font-bold text-white text-center">الإجمالي</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-800/50">
                                <tr class="hover:bg-[#1f1f1f] transition duration-200">
                                    <td class="py-4 px-4 text-white font-medium text-sm">{{ $order->produit->nom_produit ?? 'N/A' }}</td>
                                    <td class="py-4 px-4 text-gray-300 text-sm text-center">{{ number_format($order->produit->prix ?? 0, 2) }} <span class="text-xs text-gray-500">د.ج</span></td>
                                    <td class="py-4 px-4 text-gray-300 text-sm text-center">{{ $order->Qte }}</td>
                                    <td class="py-4 px-4 text-gray-300 font-bold text-sm text-center">{{ number_format(($order->produit->prix ?? 0) * $order->Qte, 2) }} <span class="text-xs text-gray-500">د.ج</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Cancel Button -->
                    @if(in_array($order->etat, [0, 1]))
                        <div class="mt-8 text-right border-t border-gray-800/50 pt-6">
                            <form action="{{ route('orders.cancel', $order->id) }}" method="POST" class="inline-block">
                                @csrf
                                @method('POST')
                                <button type="submit" class="inline-flex items-center justify-center px-6 py-3 border border-red-900/50 text-sm font-bold rounded-xl text-red-400 bg-transparent hover:bg-red-900/20 hover:text-red-300 hover:border-red-800 transition-all duration-300 shadow-lg" onclick="return confirm('هل أنت متأكد من إلغاء هذا الطلب؟')">
                                    <i class="fas fa-times-circle mr-2"></i> إلغاء الطلب
                                </button>
                            </form>
                        </div>
                    @endif
                </div>
            </div>

            <!-- ================= CUSTOMER INFO (1/3 width) ================= -->
            <div class="lg:col-span-1">
                <div class="bg-[#151515] border border-gray-800 rounded-2xl p-6 shadow-[0_0_30px_rgba(0,0,0,0.5)] relative overflow-hidden sticky top-24">
                    <div class="absolute top-0 left-0 right-0 h-[2px] bg-gradient-to-r from-transparent via-gray-400 to-transparent opacity-30"></div>
                    
                    <h5 class="text-lg font-bold text-white mb-6 text-right border-b border-gray-800/50 pb-4">
                        <i class="fas fa-user-circle mr-2 text-gray-400"></i> معلومات العميل
                    </h5>
                    
                    <div class="space-y-4 text-right">
                        <div>
                            <div class="text-xs text-gray-500 uppercase tracking-wider mb-1">الاسم</div>
                            <div class="text-white font-medium text-sm">{{ $order->user->name ?? 'غير متوفر' }}</div>
                        </div>
                        <div>
                            <div class="text-xs text-gray-500 uppercase tracking-wider mb-1">البريد الإلكتروني</div>
                            <div class="text-gray-300 text-sm break-all">{{ $order->user->email ?? 'غير متوفر' }}</div>
                        </div>
                        <div>
                            <div class="text-xs text-gray-500 uppercase tracking-wider mb-1">رقم الهاتف</div>
                            <div class="text-gray-300 text-sm">{{ $order->user->tel ?? 'غير متوفر' }}</div>
                        </div>
                    </div>
                    
                    <div class="mt-6 pt-4 border-t border-gray-800/50 text-center">
                        <a href="{{ route('products.index') }}" class="inline-flex items-center justify-center w-full py-2.5 border border-gray-700 text-sm font-bold rounded-xl text-gray-300 bg-transparent hover:bg-gray-900 hover:text-white hover:border-gray-500 transition-all duration-300">
                            <i class="fas fa-shopping-bag mr-2"></i> استمر بالتسوق
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection