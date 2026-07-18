@extends('layouts.admin')

@section('title', 'إدارة المستخدمين')
@section('header', 'المستخدمين')

@section('content')
<!-- ================= MAIN CARD ================= -->
<div class="bg-[#181818] border border-gray-800 rounded-2xl p-6 shadow-lg relative overflow-hidden">
    <div class="absolute top-0 left-0 right-0 h-[2px] bg-gradient-to-r from-transparent via-gray-400 to-transparent opacity-30"></div>
    
    <!-- Header & Add Button -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6 border-b border-gray-800/50 pb-4 text-right">
        <h5 class="text-xl font-bold text-white">جميع المستخدمين</h5>
        <a href="{{ route('admin.users.create') }}" class="inline-flex items-center px-5 py-2.5 bg-gradient-to-r from-gray-200 to-gray-400 text-black font-bold rounded-xl hover:from-gray-100 hover:to-gray-300 transition shadow-lg transform hover:scale-[1.02] duration-200 text-sm">
            <i class="fas fa-plus mr-2"></i> إضافة مستخدم جديد
        </a>
    </div>

    <!-- Search Filter -->
    <div class="bg-[#0c0c0c] border border-gray-700 rounded-xl p-4 mb-6">
        <form method="GET" action="{{ route('admin.users.index') }}" class="flex flex-col sm:flex-row items-end gap-3">
            <div class="flex-1 w-full">
                <label class="block text-sm font-medium text-gray-300 mb-1 text-right">بحث</label>
                <input type="text" name="search" class="w-full bg-[#0c0c0c] border border-gray-700 rounded-lg py-2 px-3 text-gray-300 placeholder-gray-600 focus:outline-none focus:border-gray-500 focus:ring-1 focus:ring-gray-500 transition" placeholder="ابحث بالاسم أو البريد الإلكتروني أو الهاتف..." value="{{ request('search') }}">
            </div>
            <div class="flex gap-2 shrink-0">
                <button type="submit" class="px-5 py-2 bg-gradient-to-r from-gray-200 to-gray-400 text-black font-bold rounded-lg hover:from-gray-100 hover:to-gray-300 transition shadow-lg text-sm">
                    <i class="fas fa-search mr-2"></i> بحث
                </button>
                <a href="{{ route('admin.users.index') }}" class="px-5 py-2 border border-gray-700 text-gray-400 font-bold rounded-lg hover:bg-gray-900 hover:text-white transition text-sm text-center">
                    <i class="fas fa-sync mr-2"></i> إعادة
                </a>
            </div>
        </form>
    </div>
    
    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 mb-8">
        <!-- Total Users -->
        <div class="bg-[#181818] border border-gray-800 rounded-2xl p-6 shadow-lg hover:border-gray-600 transition duration-300 relative overflow-hidden">
            <div class="absolute inset-0 bg-gradient-to-br from-blue-900/10 to-transparent opacity-0 group-hover:opacity-100 transition duration-300"></div>
            <div class="flex justify-between items-start relative z-10">
                <div>
                    <p class="text-sm text-gray-400 font-medium mb-1">إجمالي المستخدمين</p>
                    <h3 class="text-3xl font-black text-white">{{ $totalUsers }}</h3>
                </div>
                <div class="w-12 h-12 bg-blue-900/30 rounded-xl flex items-center justify-center border border-blue-800/50">
                    <i class="fas fa-users text-blue-400 text-xl"></i>
                </div>
            </div>
        </div>

        <!-- New This Month -->
        <div class="bg-[#181818] border border-gray-800 rounded-2xl p-6 shadow-lg hover:border-gray-600 transition duration-300 relative overflow-hidden">
            <div class="absolute inset-0 bg-gradient-to-br from-green-900/10 to-transparent opacity-0 group-hover:opacity-100 transition duration-300"></div>
            <div class="flex justify-between items-start relative z-10">
                <div>
                    <p class="text-sm text-gray-400 font-medium mb-1">جدد هذا الشهر</p>
                    <h3 class="text-3xl font-black text-white">{{ $newUsersThisMonth }}</h3>
                </div>
                <div class="w-12 h-12 bg-green-900/30 rounded-xl flex items-center justify-center border border-green-800/50">
                    <i class="fas fa-calendar-alt text-green-400 text-xl"></i>
                </div>
            </div>
        </div>

        <!-- Active Customers -->
        <div class="bg-[#181818] border border-gray-800 rounded-2xl p-6 shadow-lg hover:border-gray-600 transition duration-300 relative overflow-hidden">
            <div class="absolute inset-0 bg-gradient-to-br from-purple-900/10 to-transparent opacity-0 group-hover:opacity-100 transition duration-300"></div>
            <div class="flex justify-between items-start relative z-10">
                <div>
                    <p class="text-sm text-gray-400 font-medium mb-1">العملاء النشطين</p>
                    <h3 class="text-3xl font-black text-white">{{ $activeUsers }}</h3>
                </div>
                <div class="w-12 h-12 bg-purple-900/30 rounded-xl flex items-center justify-center border border-purple-800/50">
                    <i class="fas fa-shopping-cart text-purple-400 text-xl"></i>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Users Table -->
    <div class="overflow-x-auto">
        <table class="w-full text-right border-collapse">
            <thead>
                <tr class="bg-[#0c0c0c] border-b border-gray-800 text-xs text-gray-400 uppercase tracking-wider">
                    <th class="py-4 px-3 font-bold text-white text-center">#</th>
                    <th class="py-4 px-3 font-bold text-white text-center">الصورة</th>
                    <th class="py-4 px-3 font-bold text-white text-right">الاسم</th>
                    <th class="py-4 px-3 font-bold text-white text-right">البريد الإلكتروني</th>
                    <th class="py-4 px-3 font-bold text-white text-right">الهاتف</th>
                    <th class="py-4 px-3 font-bold text-white text-right">الموقع</th>
                    <th class="py-4 px-3 font-bold text-white text-center">الطلبات</th>
                    <th class="py-4 px-3 font-bold text-white text-center">التقييمات</th>
                    <th class="py-4 px-3 font-bold text-white text-center">تاريخ التسجيل</th>
                    <th class="py-4 px-3 font-bold text-white text-center">أدمن</th>
                    <th class="py-4 px-3 font-bold text-white text-center">إجراءات</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-800/50">
                @forelse($users as $user)
                <tr class="hover:bg-[#1f1f1f] transition duration-200">
                    <td class="py-4 px-3 text-gray-400 text-sm text-center">{{ $user->id }}</td>
                    <td class="py-4 px-3 text-center">
                        <img src="https://ui-avatars.com/api/?background=667eea&color=fff&name={{ urlencode($user->name) }}" 
                             class="rounded-full w-10 h-10 border border-gray-700 mx-auto">
                    </td>
                    <td class="py-4 px-3 text-white font-medium text-sm text-right">{{ $user->name }}</td>
                    <td class="py-4 px-3 text-gray-300 text-sm text-right truncate max-w-[150px]">{{ $user->email }}</td>
                    <td class="py-4 px-3 text-gray-300 text-sm text-right">{{ $user->tel ?? 'N/A' }}</td>
                    
                    <!-- Location -->
                    <td class="py-4 px-3 text-gray-400 text-sm text-right">
                        @if($user->commune && $user->wilaya)
                            {{ $user->commune->name }}, {{ $user->wilaya->name }}
                        @else
                            <span class="text-gray-500 text-xs">غير محدد</span>
                        @endif
                    </td>
                    
                    <!-- Orders Badge -->
                    <td class="py-4 px-3 text-center">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-900/30 text-blue-400 border border-blue-800/50">
                            {{ $user->commandes->count() }}
                        </span>
                    </td>
                    
                    <!-- Reviews Badge -->
                    <td class="py-4 px-3 text-center">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-900/30 text-yellow-400 border border-yellow-800/50">
                            {{ $user->stars->count() }}
                        </span>
                    </td>
                    
                    <td class="py-4 px-3 text-gray-400 text-sm text-center">{{ $user->created_at->format('Y-m-d') }}</td>
                    
                    <!-- Admin Status -->
                    <td class="py-4 px-3 text-center">
                        @if($user->is_admin)
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-900/30 text-green-400 border border-green-800/50">
                                <span class="w-1.5 h-1.5 bg-green-400 rounded-full mr-2"></span> نعم
                            </span>
                        @else
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-700/30 text-gray-400 border border-gray-600/50">
                                <span class="w-1.5 h-1.5 bg-gray-400 rounded-full mr-2"></span> لا
                            </span>
                        @endif
                    </td>
                    
                    <!-- Actions -->
                    <td class="py-4 px-3 text-center">
                        <div class="flex flex-col sm:flex-row items-center justify-center gap-2">
                            <a href="{{ route('admin.users.show', $user->id) }}" class="inline-flex items-center px-3 py-1.5 border border-gray-700 text-xs font-bold rounded-lg text-gray-300 bg-transparent hover:bg-gray-900 hover:text-white hover:border-gray-500 transition-all duration-300">
                                <i class="fas fa-eye mr-1"></i> عرض
                            </a>
                            <a href="{{ route('admin.users.edit', $user->id) }}" class="inline-flex items-center px-3 py-1.5 border border-gray-700 text-xs font-bold rounded-lg text-gray-300 bg-transparent hover:bg-gray-900 hover:text-white hover:border-gray-500 transition-all duration-300">
                                <i class="fas fa-edit mr-1"></i> تعديل
                            </a>
                            
                            @if(!$user->is_admin || $user->id != auth()->id())
                                <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" class="inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex items-center px-3 py-1.5 border border-red-900/50 text-xs font-bold rounded-lg text-red-400 bg-transparent hover:bg-red-900/20 hover:text-red-300 hover:border-red-800 transition-all duration-300" onclick="return confirm('هل أنت متأكد من حذف هذا المستخدم؟ لا يمكن التراجع عن هذا الإجراء.')">
                                        <i class="fas fa-trash mr-1"></i> حذف
                                    </button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="11" class="py-8 text-center text-gray-500 text-sm">
                        <i class="fas fa-users text-3xl block mb-2 text-gray-600"></i>
                        لا توجد مستخدمين مضافة.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <!-- Pagination -->
    <div class="mt-6 flex justify-center border-t border-gray-800 pt-6">
        {{ $users->appends(request()->query())->links('pagination::tailwind') }}
    </div>
</div>

@endsection