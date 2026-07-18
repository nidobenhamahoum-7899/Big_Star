@extends('layouts.admin')

@section('title', 'إدارة شركات التوصيل')
@section('header', 'شركات التوصيل')

@section('content')
<!-- ================= MAIN CARD ================= -->
<div class="bg-[#181818] border border-gray-800 rounded-2xl p-6 shadow-lg relative overflow-hidden">
    <div class="absolute top-0 left-0 right-0 h-[2px] bg-gradient-to-r from-transparent via-gray-400 to-transparent opacity-30"></div>
    
    <!-- Header & Add Button -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6 border-b border-gray-800/50 pb-4 text-right">
        <h5 class="text-xl font-bold text-white">جميع شركات التوصيل</h5>
        <a href="{{ route('admin.livraisons.create') }}" class="inline-flex items-center px-5 py-2.5 bg-gradient-to-r from-gray-200 to-gray-400 text-black font-bold rounded-xl hover:from-gray-100 hover:to-gray-300 transition shadow-lg transform hover:scale-[1.02] duration-200 text-sm">
            <i class="fas fa-plus mr-2"></i> إضافة شركة توصيل
        </a>
    </div>

    <!-- Search and Filters -->
    <div class="bg-[#0c0c0c] border border-gray-700 rounded-xl p-4 mb-6">
        <form method="GET" action="{{ route('admin.livraisons.index') }}" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4 text-right">
            
            <div class="lg:col-span-2">
                <label class="block text-sm font-medium text-gray-300 mb-1">البحث باسم الشركة</label>
                <input type="text" name="search" class="w-full bg-[#0c0c0c] border border-gray-700 rounded-lg py-2 px-3 text-gray-300 placeholder-gray-600 focus:outline-none focus:border-gray-500 focus:ring-1 focus:ring-gray-500 transition" placeholder="ابحث هنا..." value="{{ request('search') }}">
            </div>

            <div class="lg:col-span-2">
                <label class="block text-sm font-medium text-gray-300 mb-1">تصفية حسب الولاية</label>
                <select name="wilaya" class="w-full bg-[#0c0c0c] border border-gray-700 rounded-lg py-2 px-3 text-gray-300 focus:outline-none focus:border-gray-500 focus:ring-1 focus:ring-gray-500 transition appearance-none">
                    <option value="">جميع الولايات</option>
                    @foreach($wilayas as $wilaya)
                        <option value="{{ $wilaya->name }}" {{ request('wilaya') == $wilaya->name ? 'selected' : '' }}>
                            {{ $wilaya->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-end gap-2">
                <button type="submit" class="flex-1 px-4 py-2 bg-gradient-to-r from-gray-200 to-gray-400 text-black font-bold rounded-lg hover:from-gray-100 hover:to-gray-300 transition shadow-lg text-sm">
                    <i class="fas fa-filter mr-2"></i> تصفية
                </button>
                <a href="{{ route('admin.livraisons.index') }}" class="flex-1 px-4 py-2 border border-gray-700 text-gray-400 font-bold rounded-lg hover:bg-gray-900 hover:text-white transition text-sm text-center">
                    <i class="fas fa-sync mr-2"></i> إعادة
                </a>
            </div>
        </form>
    </div>
    
    <!-- Delivery Companies Table -->
    <div class="overflow-x-auto">
        <table class="w-full text-right border-collapse">
            <thead>
                <tr class="bg-[#0c0c0c] border-b border-gray-800 text-xs text-gray-400 uppercase tracking-wider">
                    <th class="py-4 px-4 font-bold text-white text-center">#</th>
                    <th class="py-4 px-4 font-bold text-white text-right">اسم الشركة</th>
                    <th class="py-4 px-4 font-bold text-white text-right">الولاية</th>
                    <th class="py-4 px-4 font-bold text-white text-center">رسوم التوصيل (د.ج)</th>
                    <th class="py-4 px-4 font-bold text-white text-center">رسوم المكتب (د.ج)</th>
                    <th class="py-4 px-4 font-bold text-white text-center">الحالة</th>
                    <th class="py-4 px-4 font-bold text-white text-center">تاريخ الإنشاء</th>
                    <th class="py-4 px-4 font-bold text-white text-center">إجراءات</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-800/50">
                @forelse($livraisons as $livraison)
                <tr class="hover:bg-[#1f1f1f] transition duration-200">
                    <td class="py-4 px-4 text-gray-400 text-sm text-center">{{ $livraison->id }}</td>
                    <td class="py-4 px-4 text-white font-medium text-sm text-right">{{ $livraison->nom_entrprise }}</td>
                    <td class="py-4 px-4 text-gray-300 text-sm text-right">{{ $livraison->wilaya }}</td>
                    
                    <!-- Tarif -->
                    <td class="py-4 px-4 text-gray-300 text-sm text-center">
                        @if($livraison->tarif)
                            {{ number_format($livraison->tarif, 2) }}
                        @else
                            <span class="text-gray-500 text-xs">غير محدد</span>
                        @endif
                    </td>
                    
                    <!-- Stop Desk -->
                    <td class="py-4 px-4 text-gray-300 text-sm text-center">
                        @if($livraison->stop_desk)
                            {{ number_format($livraison->stop_desk, 2) }}
                        @else
                            <span class="text-gray-500 text-xs">غير محدد</span>
                        @endif
                    </td>
                    
                    <!-- Status -->
                    <td class="py-4 px-4 text-center">
                        @if($livraison->annule == 0)
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-900/30 text-green-400 border border-green-800/50">
                                <span class="w-1.5 h-1.5 bg-green-400 rounded-full mr-2"></span> نشط
                            </span>
                        @else
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-900/30 text-red-400 border border-red-800/50">
                                <span class="w-1.5 h-1.5 bg-red-400 rounded-full mr-2"></span> غير نشط
                            </span>
                        @endif
                    </td>
                    
                    <td class="py-4 px-4 text-gray-400 text-sm text-center">{{ $livraison->created_at->format('Y-m-d') }}</td>
                    
                    <!-- Actions -->
                    <td class="py-4 px-4 text-center">
                        <div class="flex flex-col sm:flex-row items-center justify-center gap-2">
                            <a href="{{ route('admin.livraisons.edit', $livraison->id) }}" class="inline-flex items-center px-3 py-1.5 border border-gray-700 text-xs font-bold rounded-lg text-gray-300 bg-transparent hover:bg-gray-900 hover:text-white hover:border-gray-500 transition-all duration-300">
                                <i class="fas fa-edit mr-1"></i> تعديل
                            </a>

                            <form action="{{ route('admin.livraisons.destroy', $livraison->id) }}" method="POST" class="inline-block">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="inline-flex items-center px-3 py-1.5 border border-red-900/50 text-xs font-bold rounded-lg text-red-400 bg-transparent hover:bg-red-900/20 hover:text-red-300 hover:border-red-800 transition-all duration-300" onclick="return confirm('هل أنت متأكد من حذف شركة التوصيل هذه؟')">
                                    <i class="fas fa-trash mr-1"></i> حذف
                                </button>
                            </form>

                            <form action="{{ route('admin.livraisons.toggle-status', $livraison->id) }}" method="POST" class="inline-block">
                                @csrf
                                @method('POST')
                                @if($livraison->annule == 0)
                                    <button type="submit" class="inline-flex items-center px-3 py-1.5 border border-yellow-900/50 text-xs font-bold rounded-lg text-yellow-400 bg-transparent hover:bg-yellow-900/20 hover:text-yellow-300 hover:border-yellow-800 transition-all duration-300" onclick="return confirm('هل أنت متأكد من إلغاء تنشيط هذه الشركة؟')">
                                        <i class="fas fa-ban mr-1"></i> تعطيل
                                    </button>
                                @else
                                    <button type="submit" class="inline-flex items-center px-3 py-1.5 border border-green-900/50 text-xs font-bold rounded-lg text-green-400 bg-transparent hover:bg-green-900/20 hover:text-green-300 hover:border-green-800 transition-all duration-300" onclick="return confirm('هل أنت متأكد من تنشيط هذه الشركة؟')">
                                        <i class="fas fa-check mr-1"></i> تفعيل
                                    </button>
                                @endif
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="py-8 text-center text-gray-500 text-sm">
                        <i class="fas fa-truck text-3xl block mb-2 text-gray-600"></i>
                        لا توجد شركات توصيل مضافة.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <!-- Pagination -->
    <div class="mt-6 flex justify-center border-t border-gray-800 pt-6">
        {{ $livraisons->appends(request()->query())->links('pagination::tailwind') }}
    </div>
</div>

@endsection