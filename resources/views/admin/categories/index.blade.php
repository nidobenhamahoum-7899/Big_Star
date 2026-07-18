@extends('layouts.admin')

@section('title', 'إدارة الفئات')
@section('header', 'الفئات')

@section('content')
<!-- ================= MAIN CARD ================= -->
<div class="bg-[#181818] border border-gray-800 rounded-2xl p-6 shadow-lg relative overflow-hidden">
    <div class="absolute top-0 left-0 right-0 h-[2px] bg-gradient-to-r from-transparent via-gray-400 to-transparent opacity-30"></div>
    
    <!-- Header & Add Button -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6 border-b border-gray-800/50 pb-4 text-right">
        <h5 class="text-xl font-bold text-white">جميع الفئات</h5>
        <a href="{{ route('admin.categories.create') }}" class="inline-flex items-center px-5 py-2.5 bg-gradient-to-r from-gray-200 to-gray-400 text-black font-bold rounded-xl hover:from-gray-100 hover:to-gray-300 transition shadow-lg transform hover:scale-[1.02] duration-200 text-sm">
            <i class="fas fa-plus mr-2"></i> إضافة فئة جديدة
        </a>
    </div>

    <!-- Search Filter -->
    <div class="bg-[#0c0c0c] border border-gray-700 rounded-xl p-4 mb-6">
        <form method="GET" action="{{ route('admin.categories.index') }}" class="flex flex-col sm:flex-row items-end gap-3">
            <div class="flex-1 w-full">
                <label class="block text-sm font-medium text-gray-300 mb-1 text-right">البحث عن فئات</label>
                <input type="text" name="search" class="w-full bg-[#0c0c0c] border border-gray-700 rounded-lg py-2 px-3 text-gray-300 placeholder-gray-600 focus:outline-none focus:border-gray-500 focus:ring-1 focus:ring-gray-500 transition" placeholder="ابحث باسم الفئة..." value="{{ request('search') }}">
            </div>
            <div class="flex gap-2 shrink-0">
                <button type="submit" class="px-5 py-2 bg-gradient-to-r from-gray-200 to-gray-400 text-black font-bold rounded-lg hover:from-gray-100 hover:to-gray-300 transition shadow-lg text-sm">
                    <i class="fas fa-search mr-2"></i> بحث
                </button>
                <a href="{{ route('admin.categories.index') }}" class="px-5 py-2 border border-gray-700 text-gray-400 font-bold rounded-lg hover:bg-gray-900 hover:text-white transition text-sm text-center">
                    <i class="fas fa-sync mr-2"></i> إعادة
                </a>
            </div>
        </form>
    </div>
    
    <!-- Categories Table -->
    <div class="overflow-x-auto">
        <table class="w-full text-right border-collapse">
            <thead>
                <tr class="bg-[#0c0c0c] border-b border-gray-800 text-xs text-gray-400 uppercase tracking-wider">
                    <th class="py-4 px-4 font-bold text-white text-center">#</th>
                    <th class="py-4 px-4 font-bold text-white text-right">الاسم</th>
                    <th class="py-4 px-4 font-bold text-white text-right">الوصف</th>
                    <th class="py-4 px-4 font-bold text-white text-center">عدد المنتجات</th>
                    <th class="py-4 px-4 font-bold text-white text-center">تاريخ الإنشاء</th>
                    <th class="py-4 px-4 font-bold text-white text-center">إجراءات</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-800/50">
                @forelse($categories as $category)
                <tr class="hover:bg-[#1f1f1f] transition duration-200">
                    <td class="py-4 px-4 text-gray-400 text-sm text-center">{{ $category->id }}</td>
                    <td class="py-4 px-4 text-white font-medium text-sm text-right">{{ $category->nom }}</td>
                    <td class="py-4 px-4 text-gray-400 text-sm text-right max-w-[200px] truncate">
                        {{ Str::limit($category->description, 60) ?: 'لا يوجد وصف' }}
                    </td>
                    
                    <!-- Products Count -->
                    <td class="py-4 px-4 text-center">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-900/30 text-blue-400 border border-blue-800/50">
                            {{ $category->produits_count ?? $category->produits()->count() }}
                        </span>
                    </td>
                    
                    <td class="py-4 px-4 text-gray-400 text-sm text-center">{{ $category->created_at->format('Y-m-d') }}</td>
                    
                    <!-- Actions -->
                    <td class="py-4 px-4 text-center">
                        <div class="flex items-center justify-center gap-2">
                            <!-- Edit -->
                            <a href="{{ route('admin.categories.edit', $category->id) }}" class="inline-flex items-center px-3 py-1.5 border border-gray-700 text-xs font-bold rounded-lg text-gray-300 bg-transparent hover:bg-gray-900 hover:text-white hover:border-gray-500 transition-all duration-300">
                                <i class="fas fa-edit mr-1"></i> تعديل
                            </a>

                            <!-- Delete (Enabled or Disabled based on product count) -->
                            @if(($category->produits_count ?? $category->produits()->count()) == 0)
                                <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" class="inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex items-center px-3 py-1.5 border border-red-900/50 text-xs font-bold rounded-lg text-red-400 bg-transparent hover:bg-red-900/20 hover:text-red-300 hover:border-red-800 transition-all duration-300" onclick="return confirm('هل أنت متأكد من حذف هذه الفئة؟ لا يمكن التراجع عن هذا الإجراء.')">
                                        <i class="fas fa-trash mr-1"></i> حذف
                                    </button>
                                </form>
                            @else
                                <button class="inline-flex items-center px-3 py-1.5 border border-gray-700/50 text-xs font-bold rounded-lg text-gray-600 bg-transparent cursor-not-allowed" disabled title="لا يمكن حذف فئة تحتوي على منتجات">
                                    <i class="fas fa-trash mr-1"></i> حذف
                                </button>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="py-8 text-center text-gray-500 text-sm">
                        <i class="fas fa-tags text-3xl block mb-2 text-gray-600"></i>
                        لا توجد فئات مضافة.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <!-- Pagination -->
    <div class="mt-6 flex justify-center border-t border-gray-800 pt-6">
        {{ $categories->appends(request()->query())->links('pagination::tailwind') }}
    </div>
</div>

@endsection