@extends('layouts.admin')

@section('title', 'إدارة الطلبات')
@section('header', 'الطلبات')

@section('content')
<!-- ================= STATISTICS CARDS ================= -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Pending -->
    <div class="bg-[#181818] border border-gray-800 rounded-2xl p-6 shadow-lg hover:border-gray-600 transition duration-300 relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-yellow-900/10 to-transparent opacity-0 group-hover:opacity-100 transition duration-300"></div>
        <div class="flex justify-between items-start relative z-10">
            <div>
                <p class="text-sm text-gray-400 font-medium mb-1">قيد الانتظار</p>
                <h3 class="text-3xl font-black text-white">{{ $pendingCount }}</h3>
            </div>
            <div class="w-12 h-12 bg-yellow-900/30 rounded-xl flex items-center justify-center border border-yellow-800/50">
                <i class="fas fa-clock text-yellow-400 text-xl"></i>
            </div>
        </div>
    </div>

    <!-- Processing -->
    <div class="bg-[#181818] border border-gray-800 rounded-2xl p-6 shadow-lg hover:border-gray-600 transition duration-300 relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-blue-900/10 to-transparent opacity-0 group-hover:opacity-100 transition duration-300"></div>
        <div class="flex justify-between items-start relative z-10">
            <div>
                <p class="text-sm text-gray-400 font-medium mb-1">قيد المعالجة</p>
                <h3 class="text-3xl font-black text-white">{{ $processingCount }}</h3>
            </div>
            <div class="w-12 h-12 bg-blue-900/30 rounded-xl flex items-center justify-center border border-blue-800/50">
                <i class="fas fa-spinner text-blue-400 text-xl"></i>
            </div>
        </div>
    </div>

    <!-- Completed -->
    <div class="bg-[#181818] border border-gray-800 rounded-2xl p-6 shadow-lg hover:border-gray-600 transition duration-300 relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-green-900/10 to-transparent opacity-0 group-hover:opacity-100 transition duration-300"></div>
        <div class="flex justify-between items-start relative z-10">
            <div>
                <p class="text-sm text-gray-400 font-medium mb-1">مكتمل</p>
                <h3 class="text-3xl font-black text-white">{{ $completedCount }}</h3>
            </div>
            <div class="w-12 h-12 bg-green-900/30 rounded-xl flex items-center justify-center border border-green-800/50">
                <i class="fas fa-check-circle text-green-400 text-xl"></i>
            </div>
        </div>
    </div>

    <!-- Cancelled -->
    <div class="bg-[#181818] border border-gray-800 rounded-2xl p-6 shadow-lg hover:border-gray-600 transition duration-300 relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-red-900/10 to-transparent opacity-0 group-hover:opacity-100 transition duration-300"></div>
        <div class="flex justify-between items-start relative z-10">
            <div>
                <p class="text-sm text-gray-400 font-medium mb-1">ملغي</p>
                <h3 class="text-3xl font-black text-white">{{ $cancelledCount }}</h3>
            </div>
            <div class="w-12 h-12 bg-red-900/30 rounded-xl flex items-center justify-center border border-red-800/50">
                <i class="fas fa-ban text-red-400 text-xl"></i>
            </div>
        </div>
    </div>
</div>

<!-- ================= FILTERS ================= -->
<div class="bg-[#181818] border border-gray-800 rounded-2xl p-6 mb-8 shadow-lg relative overflow-hidden">
    <div class="absolute top-0 left-0 right-0 h-[2px] bg-gradient-to-r from-transparent via-gray-400 to-transparent opacity-30"></div>
    
    <form method="GET" action="{{ route('admin.orders.index') }}" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 text-right">
        <div>
            <label class="block text-sm font-medium text-gray-300 mb-1">حالة الطلب</label>
            <select name="status" class="w-full bg-[#0c0c0c] border border-gray-700 rounded-lg py-2 px-3 text-gray-300 focus:outline-none focus:border-gray-500 focus:ring-1 focus:ring-gray-500 transition appearance-none">
                <option value="">جميع الحالات</option>
                <option value="0" {{ request('status') == '0' ? 'selected' : '' }}>قيد الانتظار</option>
                <option value="1" {{ request('status') == '1' ? 'selected' : '' }}>قيد المعالجة</option>
                <option value="2" {{ request('status') == '2' ? 'selected' : '' }}>مكتمل</option>
                <option value="3" {{ request('status') == '3' ? 'selected' : '' }}>ملغي</option>
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-300 mb-1">حالة التوصيل</label>
            <select name="delivery_status" class="w-full bg-[#0c0c0c] border border-gray-700 rounded-lg py-2 px-3 text-gray-300 focus:outline-none focus:border-gray-500 focus:ring-1 focus:ring-gray-500 transition appearance-none">
                <option value="">الكل</option>
                <option value="0" {{ request('delivery_status') == '0' ? 'selected' : '' }}>قيد الانتظار</option>
                <option value="1" {{ request('delivery_status') == '1' ? 'selected' : '' }}>شحن</option>
                <option value="2" {{ request('delivery_status') == '2' ? 'selected' : '' }}>تم التوصيل</option>
                <option value="3" {{ request('delivery_status') == '3' ? 'selected' : '' }}>إرجاع</option>
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-300 mb-1">بحث</label>
            <input type="text" name="search" class="w-full bg-[#0c0c0c] border border-gray-700 rounded-lg py-2 px-3 text-gray-300 placeholder-gray-600 focus:outline-none focus:border-gray-500 focus:ring-1 focus:ring-gray-500 transition" placeholder="رقم الطلب أو اسم العميل..." value="{{ request('search') }}">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-300 mb-1">من تاريخ</label>
            <input type="date" name="date_from" class="w-full bg-[#0c0c0c] border border-gray-700 rounded-lg py-2 px-3 text-gray-300 focus:outline-none focus:border-gray-500 focus:ring-1 focus:ring-gray-500 transition" value="{{ request('date_from') }}">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-300 mb-1">إلى تاريخ</label>
            <input type="date" name="date_to" class="w-full bg-[#0c0c0c] border border-gray-700 rounded-lg py-2 px-3 text-gray-300 focus:outline-none focus:border-gray-500 focus:ring-1 focus:ring-gray-500 transition" value="{{ request('date_to') }}">
        </div>

        <div class="flex items-end gap-3">
            <button type="submit" class="px-5 py-2.5 bg-gradient-to-r from-gray-200 to-gray-400 text-black font-bold rounded-lg hover:from-gray-100 hover:to-gray-300 transition shadow-lg">
                <i class="fas fa-filter mr-2"></i> تصفية
            </button>
            <a href="{{ route('admin.orders.index') }}" class="px-5 py-2.5 border border-gray-700 text-gray-400 font-bold rounded-lg hover:bg-gray-900 hover:text-white transition">
                <i class="fas fa-sync mr-2"></i> إعادة
            </a>
        </div>
    </form>
</div>

<!-- ================= ORDERS TABLE ================= -->
<div class="bg-[#181818] border border-gray-800 rounded-2xl p-6 shadow-lg relative overflow-hidden">
    <div class="absolute top-0 left-0 right-0 h-[2px] bg-gradient-to-r from-transparent via-gray-400 to-transparent opacity-30"></div>
    
    <div class="overflow-x-auto">
        <table class="w-full text-right border-collapse">
            <thead>
                <tr class="bg-[#0c0c0c] border-b border-gray-800 text-xs text-gray-400 uppercase tracking-wider">
                    <th class="py-4 px-4 font-bold text-white">#</th>
                    <th class="py-4 px-4 font-bold text-white">رقم الطلب</th>
                    <th class="py-4 px-4 font-bold text-white">العميل</th>
                    <th class="py-4 px-4 font-bold text-white">المنتج</th>
                    <th class="py-4 px-4 font-bold text-white text-center">الكمية</th>
                    <th class="py-4 px-4 font-bold text-white text-center">الإجمالي</th>
                    <th class="py-4 px-4 font-bold text-white text-center">حالة الطلب</th>
                    <th class="py-4 px-4 font-bold text-white text-center">حالة التوصيل</th>
                    <th class="py-4 px-4 font-bold text-white">التاريخ</th>
                    <th class="py-4 px-4 font-bold text-white text-center">إجراءات</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-800/50">
                @forelse($orders as $order)
                <tr class="hover:bg-[#1f1f1f] transition duration-200">
                    <td class="py-4 px-4 text-gray-400 text-sm">{{ $order->id }}</td>
                    <td class="py-4 px-4 text-white font-medium text-sm">#{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</td>
                    <td class="py-4 px-4">
                        <div class="flex flex-col">
                            <span class="text-white font-medium text-sm">{{ $order->user->name ?? 'N/A' }}</span>
                            <span class="text-gray-500 text-xs">{{ $order->user->email ?? 'N/A' }}</span>
                        </div>
                    </td>
                    <td class="py-4 px-4 text-gray-300 text-sm truncate max-w-[150px]">{{ $order->produit->nom_produit ?? 'N/A' }}</td>
                    <td class="py-4 px-4 text-gray-300 text-sm text-center">{{ $order->Qte }}</td>
                    <td class="py-4 px-4 text-white font-bold text-sm text-center">{{ number_format($order->Qte * ($order->produit->prix ?? 0), 2) }} <span class="text-xs text-gray-500 font-normal">د.ج</span></td>
                    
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
                    
                    <td class="py-4 px-4 text-gray-400 text-sm">{{ $order->created_at->format('Y-m-d H:i') }}</td>
                    
                    <!-- Actions -->
                    <td class="py-4 px-4 text-center">
                        <a href="{{ route('admin.orders.show', $order->id) }}" class="inline-flex items-center justify-center px-3 py-1.5 border border-gray-700 text-xs font-bold rounded-lg text-gray-300 bg-transparent hover:bg-gray-900 hover:text-white hover:border-gray-500 transition-all duration-300">
                            <i class="fas fa-eye mr-1"></i> عرض
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="10" class="py-8 text-center text-gray-500 text-sm">
                        <i class="fas fa-box-open text-3xl block mb-2 text-gray-600"></i>
                        لا توجد طلبات مطابقة.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <!-- Pagination -->
    <div class="mt-6 flex justify-center border-t border-gray-800 pt-6">
        {{ $orders->appends(request()->query())->links('pagination::tailwind') }}
    </div>
</div>
@endsection