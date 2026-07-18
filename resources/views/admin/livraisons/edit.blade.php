@extends('layouts.admin')

@section('title', 'تعديل شركة توصيل')
@section('header', 'تعديل شركة التوصيل: ' . $livraison->nom_entrprise)

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-[#181818] border border-gray-800 rounded-2xl p-6 md:p-8 shadow-lg relative overflow-hidden">
        <div class="absolute top-0 left-0 right-0 h-[2px] bg-gradient-to-r from-transparent via-gray-400 to-transparent opacity-30"></div>
        
        <h5 class="text-lg font-bold text-white mb-6 border-b border-gray-800/50 pb-4 text-right">
            تعديل معلومات شركة التوصيل
        </h5>
        
        <form action="{{ route('admin.livraisons.update', $livraison->id) }}" method="POST" class="space-y-6 text-right">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                
                <!-- Company Name -->
                <div>
                    <label class="block text-sm font-bold text-gray-300 mb-2">اسم الشركة <span class="text-red-400">*</span></label>
                    <input type="text" name="nom_entrprise" 
                           class="w-full bg-[#0c0c0c] border border-gray-700 rounded-xl py-3 px-4 text-gray-300 placeholder-gray-600 focus:outline-none focus:border-gray-500 focus:ring-1 focus:ring-gray-500 transition @error('nom_entrprise') border-red-500 focus:border-red-500 focus:ring-red-500 @enderror" 
                           value="{{ old('nom_entrprise', $livraison->nom_entrprise) }}" required>
                    @error('nom_entrprise')
                        <div class="text-sm text-red-400 mt-1">{{ $message }}</div>
                    @enderror
                </div>
                
                <!-- Wilaya -->
                <div>
                    <label class="block text-sm font-bold text-gray-300 mb-2">الولاية <span class="text-red-400">*</span></label>
                    <select name="wilaya" 
                            class="w-full bg-[#0c0c0c] border border-gray-700 rounded-xl py-3 px-4 text-gray-300 focus:outline-none focus:border-gray-500 focus:ring-1 focus:ring-gray-500 transition appearance-none @error('wilaya') border-red-500 focus:border-red-500 focus:ring-red-500 @enderror" 
                            required>
                        <option value="">اختر الولاية</option>
                        @foreach($wilayas as $wilaya)
                            <option value="{{ $wilaya->name }}" {{ old('wilaya', $livraison->wilaya) == $wilaya->name ? 'selected' : '' }}>
                                {{ $wilaya->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('wilaya')
                        <div class="text-sm text-red-400 mt-1">{{ $message }}</div>
                    @enderror
                </div>
                
                <!-- Delivery Fee -->
                <div>
                    <label class="block text-sm font-bold text-gray-300 mb-2">رسوم التوصيل (د.ج)</label>
                    <input type="number" step="0.01" name="tarif" 
                           class="w-full bg-[#0c0c0c] border border-gray-700 rounded-xl py-3 px-4 text-gray-300 placeholder-gray-600 focus:outline-none focus:border-gray-500 focus:ring-1 focus:ring-gray-500 transition @error('tarif') border-red-500 focus:border-red-500 focus:ring-red-500 @enderror" 
                           value="{{ old('tarif', $livraison->tarif) }}" placeholder="مثال: 500">
                    @error('tarif')
                        <div class="text-sm text-red-400 mt-1">{{ $message }}</div>
                    @enderror
                    <p class="text-xs text-gray-500 mt-1">رسوم التوصيل القياسية لهذه الولاية</p>
                </div>
                
                <!-- Stop Desk Fee -->
                <div>
                    <label class="block text-sm font-bold text-gray-300 mb-2">رسوم نقطة التوقف (د.ج)</label>
                    <input type="number" step="0.01" name="stop_desk" 
                           class="w-full bg-[#0c0c0c] border border-gray-700 rounded-xl py-3 px-4 text-gray-300 placeholder-gray-600 focus:outline-none focus:border-gray-500 focus:ring-1 focus:ring-gray-500 transition @error('stop_desk') border-red-500 focus:border-red-500 focus:ring-red-500 @enderror" 
                           value="{{ old('stop_desk', $livraison->stop_desk) }}" placeholder="مثال: 200">
                    @error('stop_desk')
                        <div class="text-sm text-red-400 mt-1">{{ $message }}</div>
                    @enderror
                    <p class="text-xs text-gray-500 mt-1">رسوم التوصيل إلى نقطة التوقف / المركز</p>
                </div>
            </div>
            
            <!-- Deactivate Checkbox -->
            <div class="flex items-start gap-3 pt-2">
                <div class="flex items-center h-5">
                    <input id="annule" name="annule" type="checkbox" value="1" 
                           class="w-4 h-4 bg-[#0c0c0c] border-gray-700 rounded focus:ring-gray-500 focus:ring-2 accent-gray-400 @error('annule') border-red-500 @enderror"
                           {{ old('annule', $livraison->annule) ? 'checked' : '' }}>
                </div>
                <div class="text-sm">
                    <label for="annule" class="font-medium text-gray-300 cursor-pointer hover:text-white transition">
                        تعطيل شركة التوصيل هذه
                    </label>
                    <p class="text-xs text-gray-500">إذا تم التحديد، لن تكون هذه الشركة متاحة للعملاء</p>
                </div>
            </div>
            
            <!-- Timestamp Info Banner -->
            <div class="bg-[#0c0c0c] border border-gray-700 rounded-xl p-4 mt-2 flex flex-col sm:flex-row justify-between gap-2 text-xs">
                <div class="flex items-center gap-2 text-gray-400">
                    <i class="fas fa-calendar-alt text-gray-500"></i>
                    <span>تاريخ الإنشاء:</span>
                    <span class="text-gray-300 font-medium">{{ $livraison->created_at->format('F d, Y H:i') }}</span>
                </div>
                <div class="flex items-center gap-2 text-gray-400">
                    <i class="fas fa-edit text-gray-500"></i>
                    <span>آخر تحديث:</span>
                    <span class="text-gray-300 font-medium">{{ $livraison->updated_at->format('F d, Y H:i') }}</span>
                </div>
            </div>
            
            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row-reverse gap-3 pt-4 border-t border-gray-800/50 mt-6">
                <!-- Save -->
                <button type="submit" class="flex-1 sm:flex-none px-8 py-3 bg-gradient-to-r from-gray-200 to-gray-400 text-black font-bold rounded-xl hover:from-gray-100 hover:to-gray-300 transition shadow-lg transform hover:scale-[1.02] duration-200">
                    <i class="fas fa-save mr-2"></i> تحديث شركة التوصيل
                </button>
                
                <!-- Cancel -->
                <a href="{{ route('admin.livraisons.index') }}" class="flex-1 sm:flex-none px-8 py-3 border border-gray-700 text-gray-400 font-bold rounded-xl hover:bg-gray-900 hover:text-white transition text-center">
                    إلغاء
                </a>
                
                <!-- Delete -->
                <form action="{{ route('admin.livraisons.destroy', $livraison->id) }}" method="POST" class="flex-1 sm:flex-none">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-full px-8 py-3 border border-red-900/50 text-red-400 font-bold rounded-xl hover:bg-red-900/20 hover:text-red-300 hover:border-red-800 transition-all duration-300" onclick="return confirm('هل أنت متأكد من حذف شركة التوصيل هذه؟')">
                        <i class="fas fa-trash mr-2"></i> حذف الشركة
                    </button>
                </form>
            </div>
        </form>
    </div>
</div>
@endsection