@extends('layouts.admin')

@section('title', 'تعديل فئة')
@section('header', 'تعديل الفئة: ' . $category->nom)

@section('content')
<div class="max-w-4xl mx-auto">
    
    <!-- ================= EDIT FORM ================= -->
    <div class="bg-[#181818] border border-gray-800 rounded-2xl p-6 md:p-8 shadow-lg relative overflow-hidden">
        <div class="absolute top-0 left-0 right-0 h-[2px] bg-gradient-to-r from-transparent via-gray-400 to-transparent opacity-30"></div>
        
        <h5 class="text-lg font-bold text-white mb-6 border-b border-gray-800/50 pb-4 text-right">
            تعديل معلومات الفئة
        </h5>
        
        <form action="{{ route('admin.categories.update', $category->id) }}" method="POST" class="space-y-6 text-right">
            @csrf
            @method('PUT')
            
            <!-- Category Name -->
            <div>
                <label class="block text-sm font-bold text-gray-300 mb-2">اسم الفئة <span class="text-red-400">*</span></label>
                <input type="text" name="nom" 
                       class="w-full bg-[#0c0c0c] border border-gray-700 rounded-xl py-3 px-4 text-gray-300 placeholder-gray-600 focus:outline-none focus:border-gray-500 focus:ring-1 focus:ring-gray-500 transition @error('nom') border-red-500 focus:border-red-500 focus:ring-red-500 @enderror" 
                       value="{{ old('nom', $category->nom) }}" required>
                @error('nom')
                    <div class="text-sm text-red-400 mt-1">{{ $message }}</div>
                @enderror
            </div>
            
            <!-- Description -->
            <div>
                <label class="block text-sm font-bold text-gray-300 mb-2">الوصف</label>
                <textarea name="description" 
                          class="w-full bg-[#0c0c0c] border border-gray-700 rounded-xl py-3 px-4 text-gray-300 placeholder-gray-600 focus:outline-none focus:border-gray-500 focus:ring-1 focus:ring-gray-500 transition @error('description') border-red-500 focus:border-red-500 focus:ring-red-500 @enderror" 
                          rows="5">{{ old('description', $category->description) }}</textarea>
                @error('description')
                    <div class="text-sm text-red-400 mt-1">{{ $message }}</div>
                @enderror
                <p class="text-xs text-gray-500 mt-1">اختياري. يرجى تقديم وصف مختصر للفئة.</p>
            </div>
            
            <!-- Category Statistics (Dark Info Banner) -->
            <div class="bg-[#0c0c0c] border border-gray-700 rounded-xl p-4 flex flex-col sm:flex-row justify-between gap-3 text-sm">
                <div class="flex items-center gap-3 text-gray-400">
                    <i class="fas fa-box text-blue-400"></i>
                    <span>المنتجات في هذه الفئة:</span>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-900/30 text-blue-400 border border-blue-800/50">
                        {{ $category->produits()->count() }}
                    </span>
                </div>
                <div class="flex items-center gap-3 text-gray-400">
                    <i class="fas fa-calendar-alt text-gray-500"></i>
                    <span>تاريخ الإنشاء:</span>
                    <span class="text-gray-300 font-medium">{{ $category->created_at->format('F d, Y') }}</span>
                </div>
            </div>
            
            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row-reverse gap-3 pt-4 border-t border-gray-800/50 mt-6">
                <!-- Save -->
                <button type="submit" class="flex-1 sm:flex-none px-8 py-3 bg-gradient-to-r from-gray-200 to-gray-400 text-black font-bold rounded-xl hover:from-gray-100 hover:to-gray-300 transition shadow-lg transform hover:scale-[1.02] duration-200">
                    <i class="fas fa-save mr-2"></i> تحديث الفئة
                </button>
                
                <!-- Cancel -->
                <a href="{{ route('admin.categories.index') }}" class="flex-1 sm:flex-none px-8 py-3 border border-gray-700 text-gray-400 font-bold rounded-xl hover:bg-gray-900 hover:text-white transition text-center">
                    إلغاء
                </a>
                
                <!-- Delete (Only if no products) -->
                @if($category->produits()->count() == 0)
                    <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" class="flex-1 sm:flex-none">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full px-8 py-3 border border-red-900/50 text-red-400 font-bold rounded-xl hover:bg-red-900/20 hover:text-red-300 hover:border-red-800 transition-all duration-300" onclick="return confirm('هل أنت متأكد من حذف هذه الفئة؟ لا يمكن التراجع عن هذا الإجراء.')">
                            <i class="fas fa-trash mr-2"></i> حذف الفئة
                        </button>
                    </form>
                @endif
            </div>
        </form>
    </div>

    <!-- ================= PRODUCTS IN THIS CATEGORY ================= -->
    <div class="mt-8 bg-[#181818] border border-gray-800 rounded-2xl p-6 md:p-8 shadow-lg relative overflow-hidden">
        <div class="absolute top-0 left-0 right-0 h-[2px] bg-gradient-to-r from-transparent via-gray-400 to-transparent opacity-30"></div>
        
        <h5 class="text-lg font-bold text-white mb-4 border-b border-gray-800/50 pb-3 text-right">
            <i class="fas fa-boxes mr-2 text-gray-400"></i> المنتجات في هذه الفئة
        </h5>
        
        @if($category->produits()->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full text-right border-collapse">
                    <thead>
                        <tr class="bg-[#0c0c0c] border-b border-gray-800 text-xs text-gray-400 uppercase tracking-wider">
                            <th class="py-3 px-3 font-bold text-white text-center">#</th>
                            <th class="py-3 px-3 font-bold text-white text-right">اسم المنتج</th>
                            <th class="py-3 px-3 font-bold text-white text-center">السعر</th>
                            <th class="py-3 px-3 font-bold text-white text-center">المخزون</th>
                            <th class="py-3 px-3 font-bold text-white text-center">إجراء</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-800/50">
                        @foreach($category->produits()->limit(10)->get() as $product)
                        <tr class="hover:bg-[#1f1f1f] transition duration-200">
                            <td class="py-3 px-3 text-gray-400 text-sm text-center">{{ $product->id }}</td>
                            <td class="py-3 px-3 text-white font-medium text-sm text-right">{{ $product->nom_produit }}</td>
                            <td class="py-3 px-3 text-gray-300 text-sm text-center">{{ number_format($product->prix, 2) }} <span class="text-xs text-gray-500">د.ج</span></td>
                            <td class="py-3 px-3 text-center">
                                @if($product->nb_rest < 5)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-medium bg-red-900/30 text-red-400 border border-red-800/50">
                                        {{ $product->nb_rest }}
                                    </span>
                                @else
                                    <span class="text-gray-300 text-sm">{{ $product->nb_rest }}</span>
                                @endif
                            </td>
                            <td class="py-3 px-3 text-center">
                                <a href="{{ route('admin.products.edit', $product->id) }}" class="inline-flex items-center px-3 py-1.5 border border-gray-700 text-xs font-bold rounded-lg text-gray-300 bg-transparent hover:bg-gray-900 hover:text-white hover:border-gray-500 transition-all duration-300">
                                    <i class="fas fa-edit mr-1"></i> تعديل
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            @if($category->produits()->count() > 10)
                <p class="text-gray-500 text-xs mt-3 text-right">
                    عرض أول 10 منتجات. الإجمالي: {{ $category->produits()->count() }} منتج.
                </p>
            @endif
        @else
            <div class="py-8 text-center">
                <div class="w-16 h-16 bg-[#0c0c0c] rounded-full flex items-center justify-center mx-auto mb-3 border border-gray-700">
                    <i class="fas fa-box-open text-2xl text-gray-500"></i>
                </div>
                <p class="text-gray-400 text-sm mb-4">لا توجد منتجات في هذه الفئة حتى الآن.</p>
                <a href="{{ route('admin.products.create') }}" class="inline-flex items-center px-5 py-2.5 bg-gradient-to-r from-gray-200 to-gray-400 text-black font-bold rounded-xl hover:from-gray-100 hover:to-gray-300 transition shadow-lg text-sm transform hover:scale-[1.02] duration-200">
                    <i class="fas fa-plus mr-2"></i> إضافة منتج
                </a>
            </div>
        @endif
    </div>
</div>

@endsection