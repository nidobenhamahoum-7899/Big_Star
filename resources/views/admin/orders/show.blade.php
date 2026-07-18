@extends('layouts.admin')

@section('title', 'تفاصيل الطلب')
@section('header', 'طلب #' . str_pad($order->id, 6, '0', STR_PAD_LEFT))

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    
    <!-- ================= MAIN ORDER DETAILS (2/3 width) ================= -->
    <div class="lg:col-span-2">
        <div class="bg-[#181818] border border-gray-800 rounded-2xl p-6 md:p-8 shadow-lg relative overflow-hidden">
            <div class="absolute top-0 left-0 right-0 h-[2px] bg-gradient-to-r from-transparent via-gray-400 to-transparent opacity-30"></div>
            
            <!-- Info Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 mb-8 border-b border-gray-800/50 pb-8 text-right">
                <div>
                    <div class="text-xs text-gray-500 uppercase tracking-wider mb-1">تاريخ الطلب</div>
                    <div class="text-white font-medium">{{ $order->created_at->format('F d, Y H:i:s') }}</div>
                </div>
                <div>
                    <div class="text-xs text-gray-500 uppercase tracking-wider mb-1">آخر تحديث</div>
                    <div class="text-white font-medium">{{ $order->updated_at->format('F d, Y H:i:s') }}</div>
                </div>
            </div>

            <!-- Status Update Forms -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 mb-8 border-b border-gray-800/50 pb-8 text-right">
                <!-- Order Status -->
                <div>
                    <label class="block text-sm font-bold text-gray-300 mb-2">حالة الطلب</label>
                    <form action="{{ route('admin.orders.update-status', $order->id) }}" method="POST" class="flex items-center gap-2">
                        @csrf
                        @method('PUT')
                        <select name="status" class="flex-1 bg-[#0c0c0c] border border-gray-700 rounded-lg py-2 px-3 text-gray-300 focus:outline-none focus:border-gray-500 focus:ring-1 focus:ring-gray-500 transition appearance-none">
                            <option value="0" {{ $order->etat == 0 ? 'selected' : '' }}>قيد الانتظار</option>
                            <option value="1" {{ $order->etat == 1 ? 'selected' : '' }}>قيد المعالجة</option>
                            <option value="2" {{ $order->etat == 2 ? 'selected' : '' }}>مكتمل</option>
                            <option value="3" {{ $order->etat == 3 ? 'selected' : '' }}>ملغي</option>
                        </select>
                        <button type="submit" class="px-4 py-2 bg-gradient-to-r from-gray-200 to-gray-400 text-black font-bold rounded-lg hover:from-gray-100 hover:to-gray-300 transition shadow-lg text-sm">
                            تحديث
                        </button>
                    </form>
                </div>

                <!-- Delivery Status -->
                <div>
                    <label class="block text-sm font-bold text-gray-300 mb-2">حالة التوصيل</label>
                    <form action="{{ route('admin.orders.update-delivery', $order->id) }}" method="POST" class="flex items-center gap-2">
                        @csrf
                        @method('PUT')
                        <select name="delivery_status" class="flex-1 bg-[#0c0c0c] border border-gray-700 rounded-lg py-2 px-3 text-gray-300 focus:outline-none focus:border-gray-500 focus:ring-1 focus:ring-gray-500 transition appearance-none">
                            <option value="0" {{ $order->etat_de_livraison == 0 ? 'selected' : '' }}>قيد الانتظار</option>
                            <option value="1" {{ $order->etat_de_livraison == 1 ? 'selected' : '' }}>شحن</option>
                            <option value="2" {{ $order->etat_de_livraison == 2 ? 'selected' : '' }}>تم التوصيل</option>
                            <option value="3" {{ $order->etat_de_livraison == 3 ? 'selected' : '' }}>إرجاع</option>
                        </select>
                        <button type="submit" class="px-4 py-2 bg-gradient-to-r from-gray-200 to-gray-400 text-black font-bold rounded-lg hover:from-gray-100 hover:to-gray-300 transition shadow-lg text-sm">
                            تحديث
                        </button>
                    </form>
                </div>
            </div>

            <!-- Delivery & Payment Info -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 mb-8 border-b border-gray-800/50 pb-8 text-right">
                <div>
                    <div class="text-xs text-gray-500 uppercase tracking-wider mb-1">نوع التوصيل</div>
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-blue-900/30 text-blue-400 border border-blue-800/50">
                        <span class="w-1.5 h-1.5 bg-blue-400 rounded-full mr-2"></span> 
                        {{ ucfirst($order->type_de_livraison ?? 'استلام من المتجر') }}
                    </span>
                </div>
                <div>
                    <div class="text-xs text-gray-500 uppercase tracking-wider mb-1">حالة الدفع</div>
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-900/30 text-green-400 border border-green-800/50">
                        <span class="w-1.5 h-1.5 bg-green-400 rounded-full mr-2"></span> تم الدفع
                    </span>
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
                            <th class="py-4 px-4 font-bold text-white text-center">المجموع</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-800/50">
                        <tr class="hover:bg-[#1f1f1f] transition duration-200">
                            <td class="py-4 px-4">
                                <div class="flex items-center gap-3">
                                    @if($order->produit->images->first())
                                        <img src="{{ asset('storage/' . $order->produit->images->first()->image_path) }}" 
                                             class="w-12 h-12 rounded-lg object-cover border border-gray-700"
                                             alt="{{ $order->produit->nom_produit }}">
                                    @endif
                                    <span class="text-white font-medium text-sm">{{ $order->produit->nom_produit ?? 'N/A' }}</span>
                                </div>
                            </td>
                            <td class="py-4 px-4 text-gray-300 text-sm text-center">{{ number_format($order->produit->prix ?? 0, 2) }} <span class="text-xs text-gray-500">د.ج</span></td>
                            <td class="py-4 px-4 text-gray-300 text-sm text-center">{{ $order->Qte }}</td>
                            <td class="py-4 px-4 text-white font-bold text-sm text-center">{{ number_format(($order->produit->prix ?? 0) * $order->Qte, 2) }} <span class="text-xs text-gray-500 font-normal">د.ج</span></td>
                        </tr>
                    </tbody>
                    <tfoot class="border-t border-gray-800">
                        <tr class="bg-[#0c0c0c]">
                            <th colspan="3" class="py-4 px-4 text-left text-gray-400 font-medium text-sm">الإجمالي:</th>
                            <th class="py-4 px-4 text-white font-bold text-lg text-center">
                                {{ number_format(($order->produit->prix ?? 0) * $order->Qte, 2) }} 
                                <span class="text-xs text-gray-500 font-normal">د.ج</span>
                            </th>
                        </tr>
                    </tfoot>
                </table>
            </div>
            
            @if($order->etat != 3 && $order->etat != 2)
                <div class="mt-6 p-4 bg-blue-900/20 border border-blue-800/30 rounded-xl text-blue-300 text-sm flex items-center gap-3">
                    <i class="fas fa-info-circle text-blue-400"></i>
                    يمكن تحديث الطلب طالما أنه قيد الانتظار أو المعالجة.
                </div>
            @endif
        </div>
    </div>

    <!-- ================= SIDEBAR (1/3 width) ================= -->
    <div class="lg:col-span-1 space-y-6">
        
        <!-- Customer Information -->
        <div class="bg-[#181818] border border-gray-800 rounded-2xl p-6 shadow-lg relative overflow-hidden">
            <div class="absolute top-0 left-0 right-0 h-[2px] bg-gradient-to-r from-transparent via-gray-400 to-transparent opacity-30"></div>
            
            <h5 class="text-lg font-bold text-white mb-4 border-b border-gray-800/50 pb-3 text-right">
                <i class="fas fa-user-circle mr-2 text-gray-400"></i> معلومات العميل
            </h5>
            
            <div class="space-y-3 text-right text-sm">
                <div>
                    <span class="text-xs text-gray-500 block mb-1">الاسم</span>
                    <span class="text-white font-medium">{{ $order->user->name ?? 'N/A' }}</span>
                </div>
                <div>
                    <span class="text-xs text-gray-500 block mb-1">البريد الإلكتروني</span>
                    <span class="text-gray-300 break-all">{{ $order->user->email ?? 'N/A' }}</span>
                </div>
                <div>
                    <span class="text-xs text-gray-500 block mb-1">رقم الهاتف</span>
                    <span class="text-gray-300">{{ $order->user->tel ?? 'N/A' }}</span>
                </div>
                @if($order->user->wilaya && $order->user->commune)
                    <div>
                        <span class="text-xs text-gray-500 block mb-1">الموقع</span>
                        <span class="text-gray-300">{{ $order->user->commune->name }}, {{ $order->user->wilaya->name }}</span>
                    </div>
                @endif
            </div>
            
            <div class="mt-4 pt-4 border-t border-gray-800/50 flex justify-between items-center">
                <span class="text-xs text-gray-500">إجمالي الطلبات: <span class="text-white font-bold">{{ $userOrders->count() }}</span></span>
                <a href="{{ route('admin.users.show', $order->user_id) }}" class="inline-flex items-center px-3 py-1.5 border border-gray-700 text-xs font-bold rounded-lg text-gray-300 bg-transparent hover:bg-gray-900 hover:text-white hover:border-gray-500 transition-all duration-300">
                    <i class="fas fa-user mr-1"></i> الملف الشخصي
                </a>
            </div>
        </div>
        
        <!-- Customer Order History -->
        <div class="bg-[#181818] border border-gray-800 rounded-2xl p-6 shadow-lg relative overflow-hidden">
            <div class="absolute top-0 left-0 right-0 h-[2px] bg-gradient-to-r from-transparent via-gray-400 to-transparent opacity-30"></div>
            
            <h5 class="text-lg font-bold text-white mb-4 border-b border-gray-800/50 pb-3 text-right">
                <i class="fas fa-history mr-2 text-gray-400"></i> تاريخ الطلبات
            </h5>
            
            <div class="space-y-4 max-h-[300px] overflow-y-auto pr-1 custom-scrollbar text-right">
                @forelse($userOrders as $userOrder)
                    <div class="border-b border-gray-800/50 pb-3 last:border-0 last:pb-0 group">
                        <div class="flex justify-between items-start">
                            <div>
                                <div class="text-white font-medium text-sm flex items-center gap-2">
                                    <span class="text-gray-500 text-xs">طلب #{{ str_pad($userOrder->id, 6, '0', STR_PAD_LEFT) }}</span>
                                </div>
                                <div class="text-xs text-gray-500 mt-1">{{ $userOrder->created_at->format('Y-m-d') }}</div>
                                <div class="text-xs text-gray-400 mt-1">{{ $userOrder->produit->nom_produit ?? 'N/A' }} x {{ $userOrder->Qte }}</div>
                            </div>
                            <div>
                                @if($userOrder->etat == 0)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-medium bg-yellow-900/30 text-yellow-400 border border-yellow-800/50">
                                        <span class="w-1 h-1 bg-yellow-400 rounded-full mr-1"></span> معلق
                                    </span>
                                @elseif($userOrder->etat == 1)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-medium bg-blue-900/30 text-blue-400 border border-blue-800/50">
                                        <span class="w-1 h-1 bg-blue-400 rounded-full mr-1"></span> معالجة
                                    </span>
                                @elseif($userOrder->etat == 2)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-medium bg-green-900/30 text-green-400 border border-green-800/50">
                                        <span class="w-1 h-1 bg-green-400 rounded-full mr-1"></span> مكتمل
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-medium bg-red-900/30 text-red-400 border border-red-800/50">
                                        <span class="w-1 h-1 bg-red-400 rounded-full mr-1"></span> ملغي
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center text-gray-500 text-sm py-4">
                        <i class="fas fa-box-open text-2xl block mb-2 text-gray-600"></i>
                        لا توجد طلبات سابقة.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    /* Custom Scrollbar for the order history sidebar */
    .custom-scrollbar::-webkit-scrollbar {
        width: 4px;
    }
    .custom-scrollbar::-webkit-scrollbar-track {
        background: #1f1f1f;
        border-radius: 4px;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb {
        background: #4b5563;
        border-radius: 4px;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb:hover {
        background: #6b7280;
    }
</style>
@endpush
@endsection