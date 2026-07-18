@extends('layouts.admin')

@section('title', 'لوحة التحكم')
@section('header', 'لوحة التحكم')

@section('content')
<!-- ================= STATISTICS CARDS ================= -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Total Orders -->
    <div class="bg-[#181818] border border-gray-800 rounded-2xl p-6 shadow-lg hover:border-gray-600 transition duration-300 group relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-blue-900/10 to-transparent opacity-0 group-hover:opacity-100 transition duration-300"></div>
        <div class="flex justify-between items-start relative z-10">
            <div>
                <p class="text-sm text-gray-400 font-medium mb-1">إجمالي الطلبات</p>
                <h3 class="text-3xl font-black text-white">{{ $totalOrders }}</h3>
            </div>
            <div class="w-12 h-12 bg-blue-900/30 rounded-xl flex items-center justify-center border border-blue-800/50">
                <i class="fas fa-shopping-cart text-blue-400 text-xl"></i>
            </div>
        </div>
    </div>

    <!-- Pending Orders -->
    <div class="bg-[#181818] border border-gray-800 rounded-2xl p-6 shadow-lg hover:border-gray-600 transition duration-300 group relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-yellow-900/10 to-transparent opacity-0 group-hover:opacity-100 transition duration-300"></div>
        <div class="flex justify-between items-start relative z-10">
            <div>
                <p class="text-sm text-gray-400 font-medium mb-1">طلبات معلقة</p>
                <h3 class="text-3xl font-black text-white">{{ $pendingOrders }}</h3>
            </div>
            <div class="w-12 h-12 bg-yellow-900/30 rounded-xl flex items-center justify-center border border-yellow-800/50">
                <i class="fas fa-clock text-yellow-400 text-xl"></i>
            </div>
        </div>
    </div>

    <!-- Completed Orders -->
    <div class="bg-[#181818] border border-gray-800 rounded-2xl p-6 shadow-lg hover:border-gray-600 transition duration-300 group relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-green-900/10 to-transparent opacity-0 group-hover:opacity-100 transition duration-300"></div>
        <div class="flex justify-between items-start relative z-10">
            <div>
                <p class="text-sm text-gray-400 font-medium mb-1">طلبات مكتملة</p>
                <h3 class="text-3xl font-black text-white">{{ $completedOrders }}</h3>
            </div>
            <div class="w-12 h-12 bg-green-900/30 rounded-xl flex items-center justify-center border border-green-800/50">
                <i class="fas fa-check-circle text-green-400 text-xl"></i>
            </div>
        </div>
    </div>

    <!-- Total Revenue -->
    <div class="bg-[#181818] border border-gray-800 rounded-2xl p-6 shadow-lg hover:border-gray-600 transition duration-300 group relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-purple-900/10 to-transparent opacity-0 group-hover:opacity-100 transition duration-300"></div>
        <div class="flex justify-between items-start relative z-10">
            <div>
                <p class="text-sm text-gray-400 font-medium mb-1">الإيرادات الإجمالية</p>
                <h3 class="text-3xl font-black text-white">{{ number_format($totalRevenue, 0) }} <span class="text-sm font-normal text-gray-400">د.ج</span></h3>
            </div>
            <div class="w-12 h-12 bg-purple-900/30 rounded-xl flex items-center justify-center border border-purple-800/50">
                <i class="fas fa-coins text-purple-400 text-xl"></i>
            </div>
        </div>
    </div>
</div>

<!-- ================= RECENT ORDERS & TOP PRODUCTS ================= -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
    
    <!-- Recent Orders -->
    <div class="bg-[#181818] border border-gray-800 rounded-2xl p-6 shadow-lg">
        <div class="flex justify-between items-center mb-4 border-b border-gray-800 pb-4">
            <h5 class="text-lg font-bold text-white">آخر الطلبات</h5>
            <a href="{{ route('admin.orders.index') }}" class="text-sm text-gray-400 hover:text-white transition border-b border-transparent hover:border-gray-400 pb-1">عرض الكل</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-right border-collapse">
                <thead>
                    <tr class="text-xs text-gray-500 uppercase tracking-wider border-b border-gray-800/50">
                        <th class="py-3 px-2 font-bold text-gray-300">رقم الطلب</th>
                        <th class="py-3 px-2 font-bold text-gray-300">العميل</th>
                        <th class="py-3 px-2 font-bold text-gray-300">المنتج</th>
                        <th class="py-3 px-2 font-bold text-gray-300">الإجمالي</th>
                        <th class="py-3 px-2 font-bold text-gray-300 text-center">الحالة</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-800/50">
                    @foreach($recentOrders as $order)
                    <tr class="hover:bg-[#1f1f1f] transition duration-200">
                        <td class="py-3 px-2 text-white font-medium text-sm">#{{ $order->id }}</td>
                        <td class="py-3 px-2 text-gray-300 text-sm">{{ $order->user->name ?? 'N/A' }}</td>
                        <td class="py-3 px-2 text-gray-300 text-sm truncate max-w-[100px]">{{ $order->produit->nom_produit ?? 'N/A' }}</td>
                        <td class="py-3 px-2 text-gray-300 text-sm font-medium">{{ number_format($order->Qte * ($order->produit->prix ?? 0), 2) }} <span class="text-xs text-gray-500">د.ج</span></td>
                        <td class="py-3 px-2 text-center">
                            @if($order->etat == 0)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-900/30 text-yellow-400 border border-yellow-800/50">
                                    <span class="w-1.5 h-1.5 bg-yellow-400 rounded-full mr-2"></span> معلق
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
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-4 pt-4 border-t border-gray-800/50">
            <a href="{{ route('admin.orders.index') }}" class="inline-flex items-center justify-center px-4 py-2 border border-gray-700 text-sm font-bold rounded-xl text-gray-300 bg-transparent hover:bg-gray-900 hover:text-white hover:border-gray-500 transition-all duration-300">
                عرض جميع الطلبات <i class="fas fa-arrow-left mr-2"></i>
            </a>
        </div>
    </div>

    <!-- Top Selling Products -->
    <div class="bg-[#181818] border border-gray-800 rounded-2xl p-6 shadow-lg">
        <div class="flex justify-between items-center mb-4 border-b border-gray-800 pb-4">
            <h5 class="text-lg font-bold text-white">أكثر المنتجات مبيعاً</h5>
            <a href="{{ route('admin.products.index') }}" class="text-sm text-gray-400 hover:text-white transition border-b border-transparent hover:border-gray-400 pb-1">إدارة المنتجات</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-right border-collapse">
                <thead>
                    <tr class="text-xs text-gray-500 uppercase tracking-wider border-b border-gray-800/50">
                        <th class="py-3 px-2 font-bold text-gray-300">المنتج</th>
                        <th class="py-3 px-2 font-bold text-gray-300 text-center">الطلبات</th>
                        <th class="py-3 px-2 font-bold text-gray-300 text-center">المخزون</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-800/50">
                    @foreach($topProducts as $product)
                    <tr class="hover:bg-[#1f1f1f] transition duration-200">
                        <td class="py-3 px-2 text-gray-300 text-sm font-medium">{{ $product->nom_produit }}</td>
                        <td class="py-3 px-2 text-gray-300 text-sm text-center">{{ $product->commandes_count }}</td>
                        <td class="py-3 px-2 text-center">
                            @if($product->nb_rest < 5)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-900/30 text-red-400 border border-red-800/50">
                                    <span class="w-1.5 h-1.5 bg-red-400 rounded-full mr-2"></span> منخفض ({{ $product->nb_rest }})
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-900/30 text-green-400 border border-green-800/50">
                                    <span class="w-1.5 h-1.5 bg-green-400 rounded-full mr-2"></span> {{ $product->nb_rest }}
                                </span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-4 pt-4 border-t border-gray-800/50">
            <a href="{{ route('admin.products.index') }}" class="inline-flex items-center justify-center px-4 py-2 border border-gray-700 text-sm font-bold rounded-xl text-gray-300 bg-transparent hover:bg-gray-900 hover:text-white hover:border-gray-500 transition-all duration-300">
                إدارة المنتجات <i class="fas fa-arrow-left mr-2"></i>
            </a>
        </div>
    </div>
</div>

<!-- ================= BOTTOM STAT CARDS ================= -->
<div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
    
    <!-- Total Products -->
    <div class="bg-[#181818] border border-gray-800 rounded-2xl p-6 shadow-lg text-center hover:border-gray-600 transition duration-300">
        <div class="w-14 h-14 mx-auto bg-blue-900/30 rounded-xl flex items-center justify-center mb-3 border border-blue-800/50">
            <i class="fas fa-box text-blue-400 text-xl"></i>
        </div>
        <h5 class="text-3xl font-black text-white mb-1">{{ $totalProducts }}</h5>
        <p class="text-sm text-gray-400 mb-4">إجمالي المنتجات</p>
        <a href="{{ route('admin.products.index') }}" class="inline-flex items-center justify-center px-4 py-2 border border-blue-800/50 text-xs font-bold rounded-xl text-blue-400 bg-transparent hover:bg-blue-900/20 hover:text-blue-300 hover:border-blue-700 transition-all duration-300">
            إدارة <i class="fas fa-arrow-left mr-2"></i>
        </a>
    </div>

    <!-- Low Stock Products -->
    <div class="bg-[#181818] border border-gray-800 rounded-2xl p-6 shadow-lg text-center hover:border-gray-600 transition duration-300">
        <div class="w-14 h-14 mx-auto bg-yellow-900/30 rounded-xl flex items-center justify-center mb-3 border border-yellow-800/50">
            <i class="fas fa-exclamation-triangle text-yellow-400 text-xl"></i>
        </div>
        <h5 class="text-3xl font-black text-white mb-1">{{ $lowStockProducts }}</h5>
        <p class="text-sm text-gray-400 mb-4">منتجات منخفضة المخزون</p>
        <a href="{{ route('admin.products.index', ['stock' => 'low']) }}" class="inline-flex items-center justify-center px-4 py-2 border border-yellow-800/50 text-xs font-bold rounded-xl text-yellow-400 bg-transparent hover:bg-yellow-900/20 hover:text-yellow-300 hover:border-yellow-700 transition-all duration-300">
            عرض <i class="fas fa-arrow-left mr-2"></i>
        </a>
    </div>

    <!-- Total Customers -->
    <div class="bg-[#181818] border border-gray-800 rounded-2xl p-6 shadow-lg text-center hover:border-gray-600 transition duration-300">
        <div class="w-14 h-14 mx-auto bg-purple-900/30 rounded-xl flex items-center justify-center mb-3 border border-purple-800/50">
            <i class="fas fa-users text-purple-400 text-xl"></i>
        </div>
        <h5 class="text-3xl font-black text-white mb-1">{{ $totalUsers }}</h5>
        <p class="text-sm text-gray-400 mb-4">إجمالي العملاء</p>
        <a href="{{ route('admin.users.index') }}" class="inline-flex items-center justify-center px-4 py-2 border border-purple-800/50 text-xs font-bold rounded-xl text-purple-400 bg-transparent hover:bg-purple-900/20 hover:text-purple-300 hover:border-purple-700 transition-all duration-300">
            إدارة <i class="fas fa-arrow-left mr-2"></i>
        </a>
    </div>

</div>
@endsection