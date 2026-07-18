@extends('layouts.app')

@section('title', 'Viking Store | إنشاء حساب')

@section('content')



<!-- ================= REGISTER FORM ================= -->
<section class="py-12 bg-[#0c0c0c] min-h-[60vh]">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Form Card -->
        <div class="bg-[#151515] border border-gray-800 rounded-2xl p-6 md:p-8 shadow-[0_0_30px_rgba(0,0,0,0.5)] relative overflow-hidden">
            <!-- Subtle Top Glow Border -->
            <div class="absolute top-0 left-0 right-0 h-[2px] bg-gradient-to-r from-transparent via-gray-400 to-transparent opacity-30"></div>

            <div class="card-body">
                <form method="POST" action="{{ route('register') }}" class="space-y-6 text-right">
                    @csrf

                    <!-- Name -->
                    <div>
                        <label for="name" class="block text-sm font-bold text-gray-300 mb-2">الاسم الكامل</label>
                        <input id="name" type="text" 
                               class="w-full bg-[#0c0c0c] border border-gray-700 rounded-xl py-3 px-4 text-gray-300 placeholder-gray-600 focus:outline-none focus:border-gray-500 focus:ring-1 focus:ring-gray-500 transition shadow-inner @error('name') border-red-500 focus:border-red-500 focus:ring-red-500 @enderror" 
                               name="name" value="{{ old('name') }}" required autocomplete="name" autofocus 
                               placeholder="أدخل اسمك الكامل">
                        @error('name')
                            <span class="text-sm text-red-400 mt-1 block" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    <!-- Phone Number -->
                    <div>
                        <label for="tel" class="block text-sm font-bold text-gray-300 mb-2">رقم الهاتف</label>
                        <input id="tel" type="tel" 
                               class="w-full bg-[#0c0c0c] border border-gray-700 rounded-xl py-3 px-4 text-gray-300 placeholder-gray-600 focus:outline-none focus:border-gray-500 focus:ring-1 focus:ring-gray-500 transition shadow-inner @error('tel') border-red-500 focus:border-red-500 focus:ring-red-500 @enderror" 
                               name="tel" value="{{ old('tel') }}" autocomplete="tel"
                               placeholder="أدخل رقم هاتفك">
                        @error('tel')
                            <span class="text-sm text-red-400 mt-1 block" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    <!-- Email Address -->
                    <div>
                        <label for="email" class="block text-sm font-bold text-gray-300 mb-2">البريد الإلكتروني</label>
                        <input id="email" type="email" 
                               class="w-full bg-[#0c0c0c] border border-gray-700 rounded-xl py-3 px-4 text-gray-300 placeholder-gray-600 focus:outline-none focus:border-gray-500 focus:ring-1 focus:ring-gray-500 transition shadow-inner @error('email') border-red-500 focus:border-red-500 focus:ring-red-500 @enderror" 
                               name="email" value="{{ old('email') }}" required autocomplete="email"
                               placeholder="example@email.com">
                        @error('email')
                            <span class="text-sm text-red-400 mt-1 block" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    <!-- Password -->
                    <div>
                        <label for="password" class="block text-sm font-bold text-gray-300 mb-2">كلمة المرور</label>
                        <input id="password" type="password" 
                               class="w-full bg-[#0c0c0c] border border-gray-700 rounded-xl py-3 px-4 text-gray-300 placeholder-gray-600 focus:outline-none focus:border-gray-500 focus:ring-1 focus:ring-gray-500 transition shadow-inner @error('password') border-red-500 focus:border-red-500 focus:ring-red-500 @enderror" 
                               name="password" required autocomplete="new-password"
                               placeholder="أدخل كلمة مرور قوية">
                        @error('password')
                            <span class="text-sm text-red-400 mt-1 block" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    <!-- Confirm Password -->
                    <div>
                        <label for="password-confirm" class="block text-sm font-bold text-gray-300 mb-2">تأكيد كلمة المرور</label>
                        <input id="password-confirm" type="password" 
                               class="w-full bg-[#0c0c0c] border border-gray-700 rounded-xl py-3 px-4 text-gray-300 placeholder-gray-600 focus:outline-none focus:border-gray-500 focus:ring-1 focus:ring-gray-500 transition shadow-inner" 
                               name="password_confirmation" required autocomplete="new-password"
                               placeholder="أعد إدخال كلمة المرور">
                    </div>

                    <!-- Submit Button -->
                    <div class="pt-4">
                        <button type="submit" class="w-full py-3 bg-gradient-to-r from-gray-200 to-gray-400 text-black font-bold rounded-xl hover:from-gray-100 hover:to-gray-300 transition shadow-lg transform hover:scale-[1.02] duration-200">
                            <i class="fas fa-user-plus me-2"></i> إنشاء الحساب
                        </button>
                        
                        <div class="mt-6 text-center border-t border-gray-800 pt-4">
                            <p class="text-sm text-gray-500">
                                لديك حساب بالفعل؟ 
                                <a href="{{ route('login') }}" class="text-gray-300 hover:text-white font-medium underline transition">تسجيل الدخول</a>
                            </p>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection