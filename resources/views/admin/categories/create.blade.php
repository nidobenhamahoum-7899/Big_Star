@extends('layouts.admin')

@section('title', 'إضافة فئة')
@section('header', 'إضافة فئة جديدة')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-[#181818] border border-gray-800 rounded-2xl p-6 md:p-8 shadow-lg relative overflow-hidden">
        <div class="absolute top-0 left-0 right-0 h-[2px] bg-gradient-to-r from-transparent via-gray-400 to-transparent opacity-30"></div>
        
        <h5 class="text-lg font-bold text-white mb-6 border-b border-gray-800/50 pb-4 text-right">
            إنشاء فئة جديدة
        </h5>
        
        <form action="{{ route('admin.categories.store') }}" method="POST" class="space-y-6 text-right">
            @csrf
            
            <!-- Category Name -->
            <div>
                <label class="block text-sm font-bold text-gray-300 mb-2">اسم الفئة <span class="text-red-400">*</span></label>
                <input type="text" name="nom" 
                       class="w-full bg-[#0c0c0c] border border-gray-700 rounded-xl py-3 px-4 text-gray-300 placeholder-gray-600 focus:outline-none focus:border-gray-500 focus:ring-1 focus:ring-gray-500 transition @error('nom') border-red-500 focus:border-red-500 focus:ring-red-500 @enderror" 
                       value="{{ old('nom') }}" required autofocus>
                @error('nom')
                    <div class="text-sm text-red-400 mt-1">{{ $message }}</div>
                @enderror
            </div>
            
            <!-- Description -->
            <div>
                <label class="block text-sm font-bold text-gray-300 mb-2">الوصف</label>
                <textarea name="description" 
                          class="w-full bg-[#0c0c0c] border border-gray-700 rounded-xl py-3 px-4 text-gray-300 placeholder-gray-600 focus:outline-none focus:border-gray-500 focus:ring-1 focus:ring-gray-500 transition @error('description') border-red-500 focus:border-red-500 focus:ring-red-500 @enderror" 
                          rows="5">{{ old('description') }}</textarea>
                @error('description')
                    <div class="text-sm text-red-400 mt-1">{{ $message }}</div>
                @enderror
                <p class="text-xs text-gray-500 mt-1">اختياري. يرجى تقديم وصف مختصر للفئة.</p>
            </div>
            
            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row-reverse gap-3 pt-4 border-t border-gray-800/50 mt-6">
                <button type="submit" class="flex-1 sm:flex-none px-8 py-3 bg-gradient-to-r from-gray-200 to-gray-400 text-black font-bold rounded-xl hover:from-gray-100 hover:to-gray-300 transition shadow-lg transform hover:scale-[1.02] duration-200">
                    <i class="fas fa-save mr-2"></i> إنشاء الفئة
                </button>
                <a href="{{ route('admin.categories.index') }}" class="flex-1 sm:flex-none px-8 py-3 border border-gray-700 text-gray-400 font-bold rounded-xl hover:bg-gray-900 hover:text-white transition text-center">
                    إلغاء
                </a>
            </div>
        </form>
    </div>
</div>

@endsection