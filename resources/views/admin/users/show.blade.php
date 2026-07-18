@extends('layouts.admin')

@section('title', 'تفاصيل المستخدم')
@section('header', 'الملف الشخصي: ' . $user->name)

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    
    <!-- ================= USER PROFILE CARD (1/3 width) ================= -->
    <div class="lg:col-span-1">
        <div class="bg-[#181818] border border-gray-800 rounded-2xl p-8 text-center shadow-lg relative overflow-hidden h-full">
            <div class="absolute top-0 left-0 right-0 h-[2px] bg-gradient-to-r from-transparent via-gray-400 to-transparent opacity-30"></div>
            
            <!-- Avatar -->
            <div class="w-24 h-24 mx-auto rounded-full bg-gradient-to-br from-gray-700 to-gray-900 flex items-center justify-center mb-4 border-2 border-gray-600 shadow-lg">
                <i class="fas fa-user-circle text-6xl text-gray-400"></i>
            </div>
            
            <h4 class="text-xl font-bold text-white mb-1">{{ $user->name }}</h4>
            <p class="text-sm text-gray-400">{{ $user->email }}</p>
            <p class="text-sm text-gray-400">{{ $user->tel ?? 'N/A' }}</p>
            
            <hr class="border-gray-800 my-4">
            
            <div class="space-y-2 text-sm text-right">
                <div class="flex justify-between">
                    <span class="text-gray-400">عضو منذ:</span>
                    <span class="text-gray-300">{{ $user->created_at->format('F d, Y') }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-400">إجمالي الطلبات:</span>
                    <span class="text-gray-300 font-bold">{{ $user->commandes->count() }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-400">إجمالي التقييمات:</span>
                    <span class="text-gray-300 font-bold">{{ $user->stars->count() }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-400">صلاحية الأدمن:</span>
                    @if($user->is_admin)
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-900/30 text-green-400 border border-green-800/50">
                            <span class="w-1.5 h-1.5 bg-green-400 rounded-full mr-2"></span> نعم
                        </span>
                    @else
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-700/30 text-gray-400 border border-gray-600/50">
                            <span class="w-1.5 h-1.5 bg-gray-400 rounded-full mr-2"></span> لا
                        </span>
                    @endif
                </div>
            </div>
            
            <div class="mt-6 pt-4 border-t border-gray-800/50">
                <a href="{{ route('admin.orders.index', ['search' => $user->email]) }}" class="block w-full py-3 bg-gradient-to-r from-gray-200 to-gray-400 text-black font-bold rounded-xl hover:from-gray-100 hover:to-gray-300 transition shadow-lg transform hover:scale-[1.02] duration-200 text-center">
                    <i class="fas fa-box mr-2"></i> عرض جميع الطلبات
                </a>
            </div>
        </div>
    </div>
    
    <!-- ================= RECENT ORDERS TABLE (2/3 width) ================= -->
    <div class="lg:col-span-2">
        <div class="bg-[#181818] border border-gray-800 rounded-2xl p-6 shadow-lg relative overflow-hidden h-full">
            <div class="absolute top-0 left-0 right-0 h-[2px] bg-gradient-to-r from-transparent via-gray-400 to-transparent opacity-30"></div>
            
            <h5 class="text-lg font-bold text-white mb-4 border-b border-gray-800/50 pb-3 text-right">
                <i class="fas fa-clock mr-2 text-gray-400"></i> آخر الطلبات
            </h5>
            
            <div class="overflow-x-auto">
                <table class="w-full text-right border-collapse">
                    <thead>
                        <tr class="bg-[#0c0c0c] border-b border-gray-800 text-xs text-gray-400 uppercase tracking-wider">
                            <th class="py-4 px-3 font-bold text-white text-center">رقم الطلب</th>
                            <th class="py-4 px-3 font-bold text-white text-right">المنتج</th>
                            <th class="py-4 px-3 font-bold text-white text-center">الكمية</th>
                            <th class="py-4 px-3 font-bold text-white text-center">الإجمالي</th>
                            <th class="py-4 px-3 font-bold text-white text-center">الحالة</th>
                            <th class="py-4 px-3 font-bold text-white text-center">التاريخ</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-800/50">
                        @foreach($orders as $order)
                        <tr class="hover:bg-[#1f1f1f] transition duration-200">
                            <td class="py-4 px-3 text-gray-400 text-sm text-center">#{{ $order->id }}</td>
                            <td class="py-4 px-3 text-white font-medium text-sm text-right">{{ $order->produit->nom_produit ?? 'N/A' }}</td>
                            <td class="py-4 px-3 text-gray-300 text-sm text-center">{{ $order->Qte }}</td>
                            <td class="py-4 px-3 text-gray-300 text-sm text-center">{{ number_format(($order->produit->prix ?? 0) * $order->Qte, 2) }} <span class="text-xs text-gray-500">د.ج</span></td>
                            
                            <!-- Status -->
                            <td class="py-4 px-3 text-center">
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
                            
                            <td class="py-4 px-3 text-gray-400 text-sm text-center">{{ $order->created_at->format('Y-m-d') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            <div class="mt-6 flex justify-center border-t border-gray-800 pt-6">
                {{ $orders->links('pagination::tailwind') }}
            </div>
        </div>
    </div>
</div>

@endsection