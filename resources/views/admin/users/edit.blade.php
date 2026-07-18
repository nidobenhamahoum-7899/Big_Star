@extends('layouts.admin')

@section('title', 'تعديل مستخدم')
@section('header', 'تعديل المستخدم: ' . $user->name)

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-[#181818] border border-gray-800 rounded-2xl p-6 md:p-8 shadow-lg relative overflow-hidden">
        <div class="absolute top-0 left-0 right-0 h-[2px] bg-gradient-to-r from-transparent via-gray-400 to-transparent opacity-30"></div>
        
        <h5 class="text-lg font-bold text-white mb-6 border-b border-gray-800/50 pb-4 text-right">
            تعديل معلومات المستخدم
        </h5>
        
        <form action="{{ route('admin.users.update', $user->id) }}" method="POST" class="space-y-6 text-right">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                
                <!-- Full Name -->
                <div>
                    <label class="block text-sm font-bold text-gray-300 mb-2">الاسم الكامل <span class="text-red-400">*</span></label>
                    <input type="text" name="name" 
                           class="w-full bg-[#0c0c0c] border border-gray-700 rounded-xl py-3 px-4 text-gray-300 placeholder-gray-600 focus:outline-none focus:border-gray-500 focus:ring-1 focus:ring-gray-500 transition @error('name') border-red-500 focus:border-red-500 focus:ring-red-500 @enderror" 
                           value="{{ old('name', $user->name) }}" required>
                    @error('name')
                        <div class="text-sm text-red-400 mt-1">{{ $message }}</div>
                    @enderror
                </div>
                
                <!-- Email -->
                <div>
                    <label class="block text-sm font-bold text-gray-300 mb-2">البريد الإلكتروني <span class="text-red-400">*</span></label>
                    <input type="email" name="email" 
                           class="w-full bg-[#0c0c0c] border border-gray-700 rounded-xl py-3 px-4 text-gray-300 placeholder-gray-600 focus:outline-none focus:border-gray-500 focus:ring-1 focus:ring-gray-500 transition @error('email') border-red-500 focus:border-red-500 focus:ring-red-500 @enderror" 
                           value="{{ old('email', $user->email) }}" required>
                    @error('email')
                        <div class="text-sm text-red-400 mt-1">{{ $message }}</div>
                    @enderror
                </div>
                
                <!-- Phone Number -->
                <div>
                    <label class="block text-sm font-bold text-gray-300 mb-2">رقم الهاتف</label>
                    <input type="tel" name="tel" 
                           class="w-full bg-[#0c0c0c] border border-gray-700 rounded-xl py-3 px-4 text-gray-300 placeholder-gray-600 focus:outline-none focus:border-gray-500 focus:ring-1 focus:ring-gray-500 transition @error('tel') border-red-500 focus:border-red-500 focus:ring-red-500 @enderror" 
                           value="{{ old('tel', $user->tel) }}">
                    @error('tel')
                        <div class="text-sm text-red-400 mt-1">{{ $message }}</div>
                    @enderror
                </div>
                
                <!-- Admin Status -->
                <div>
                    <label class="block text-sm font-bold text-gray-300 mb-2">صلاحية الأدمن</label>
                    <select name="is_admin" 
                            class="w-full bg-[#0c0c0c] border border-gray-700 rounded-xl py-3 px-4 text-gray-300 focus:outline-none focus:border-gray-500 focus:ring-1 focus:ring-gray-500 transition appearance-none">
                        <option value="0" {{ $user->is_admin == 0 ? 'selected' : '' }}>مستخدم عادي</option>
                        <option value="1" {{ $user->is_admin == 1 ? 'selected' : '' }}>أدمن</option>
                    </select>
                </div>
                
                <!-- New Password -->
                <div>
                    <label class="block text-sm font-bold text-gray-300 mb-2">كلمة مرور جديدة (اتركها فارغة للاحتفاظ بالحالية)</label>
                    <input type="password" name="password" 
                           class="w-full bg-[#0c0c0c] border border-gray-700 rounded-xl py-3 px-4 text-gray-300 placeholder-gray-600 focus:outline-none focus:border-gray-500 focus:ring-1 focus:ring-gray-500 transition @error('password') border-red-500 focus:border-red-500 focus:ring-red-500 @enderror">
                    @error('password')
                        <div class="text-sm text-red-400 mt-1">{{ $message }}</div>
                    @enderror
                </div>
                
                <!-- Confirm New Password -->
                <div>
                    <label class="block text-sm font-bold text-gray-300 mb-2">تأكيد كلمة المرور الجديدة</label>
                    <input type="password" name="password_confirmation" 
                           class="w-full bg-[#0c0c0c] border border-gray-700 rounded-xl py-3 px-4 text-gray-300 placeholder-gray-600 focus:outline-none focus:border-gray-500 focus:ring-1 focus:ring-gray-500 transition">
                </div>
                
                <!-- Wilaya -->
                <div>
                    <label class="block text-sm font-bold text-gray-300 mb-2">الولاية</label>
                    <select name="wilaya_id" id="wilaya_id" 
                            class="w-full bg-[#0c0c0c] border border-gray-700 rounded-xl py-3 px-4 text-gray-300 focus:outline-none focus:border-gray-500 focus:ring-1 focus:ring-gray-500 transition appearance-none">
                        <option value="">اختر الولاية</option>
                        @foreach($wilayas as $wilaya)
                            <option value="{{ $wilaya->id }}" {{ old('wilaya_id', $user->wilaya_id) == $wilaya->id ? 'selected' : '' }}>
                                {{ $wilaya->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <!-- Commune (Dynamic) -->
                <div>
                    <label class="block text-sm font-bold text-gray-300 mb-2">البلدية</label>
                    <select name="commune_id" id="commune_id" 
                            class="w-full bg-[#0c0c0c] border border-gray-700 rounded-xl py-3 px-4 text-gray-300 focus:outline-none focus:border-gray-500 focus:ring-1 focus:ring-gray-500 transition appearance-none">
                        <option value="">اختر البلدية</option>
                        @if($user->commune)
                            <option value="{{ $user->commune->id }}" selected>{{ $user->commune->name }}</option>
                        @endif
                    </select>
                </div>
            </div>
            
            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row-reverse gap-3 pt-4 border-t border-gray-800/50 mt-6">
                <button type="submit" class="flex-1 sm:flex-none px-8 py-3 bg-gradient-to-r from-gray-200 to-gray-400 text-black font-bold rounded-xl hover:from-gray-100 hover:to-gray-300 transition shadow-lg transform hover:scale-[1.02] duration-200">
                    <i class="fas fa-save mr-2"></i> تحديث المستخدم
                </button>
                
                <a href="{{ route('admin.users.show', $user->id) }}" class="flex-1 sm:flex-none px-8 py-3 border border-blue-800/50 text-blue-400 font-bold rounded-xl hover:bg-blue-900/20 hover:text-blue-300 hover:border-blue-700 transition-all duration-300 text-center">
                    <i class="fas fa-eye mr-2"></i> عرض الملف الشخصي
                </a>
                
                <a href="{{ route('admin.users.index') }}" class="flex-1 sm:flex-none px-8 py-3 border border-gray-700 text-gray-400 font-bold rounded-xl hover:bg-gray-900 hover:text-white transition text-center">
                    إلغاء
                </a>
            </div>
        </form>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        // Dynamic Commune loading based on Wilaya selection
        $('#wilaya_id').on('change', function() {
            var wilayaId = $(this).val();
            if (wilayaId) {
                $.ajax({
                    url: '/api/communes/' + wilayaId,
                    type: 'GET',
                    success: function(data) {
                        $('#commune_id').empty();
                        $('#commune_id').append('<option value="">اختر البلدية</option>');
                        $.each(data, function(key, value) {
                            $('#commune_id').append('<option value="' + value.id + '">' + value.name + '</option>');
                        });
                    }
                });
            } else {
                $('#commune_id').empty().append('<option value="">اختر البلدية</option>');
            }
        });
    });
</script>
@endpush