<x-guest-layout>
    <!-- Header -->
    <div class="text-center mb-6">
        <h2 class="text-2xl font-bold text-white mb-1">مرحباً بعودتك</h2>
        <p class="text-sm text-gray-400">سجل الدخول لإدارة طلباتك ومتابعة منتجاتك</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div class="mb-4">
            <x-input-label for="email" :value="__('البريد الإلكتروني')" class="text-gray-300 font-bold mb-2 block text-right" />
            <x-text-input id="email" class="block mt-1 w-full bg-[#0c0c0c] border-gray-700 text-gray-300 placeholder-gray-600 focus:border-gray-500 focus:ring-gray-500 rounded-xl py-3 px-4" 
                          type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-400 text-sm" />
        </div>

        <!-- Password -->
        <div class="mt-4 mb-4">
            <x-input-label for="password" :value="__('كلمة المرور')" class="text-gray-300 font-bold mb-2 block text-right" />
            <x-text-input id="password" class="block mt-1 w-full bg-[#0c0c0c] border-gray-700 text-gray-300 placeholder-gray-600 focus:border-gray-500 focus:ring-gray-500 rounded-xl py-3 px-4"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-400 text-sm" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-4 mb-6">
            <label for="remember_me" class="inline-flex items-center cursor-pointer">
                <input id="remember_me" type="checkbox" class="rounded bg-[#0c0c0c] border-gray-600 text-gray-400 focus:ring-gray-500" name="remember">
                <span class="ms-2 text-sm text-gray-400 hover:text-white transition">{{ __('تذكرني') }}</span>
            </label>
        </div>

        <div class="flex items-center justify-between mt-4">
            @if (Route::has('password.request'))
                <a class="underline text-sm text-gray-500 hover:text-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 transition" href="{{ route('password.request') }}">
                    {{ __('نسيت كلمة المرور؟') }}
                </a>
            @endif

            <x-primary-button class="ms-3 py-3 bg-gradient-to-r from-gray-200 to-gray-400 text-black font-bold rounded-xl hover:from-gray-100 hover:to-gray-300 transition shadow-lg transform hover:scale-[1.02] duration-200 px-6">
                {{ __('تسجيل الدخول') }}
            </x-primary-button>
        </div>
        
        <div class="mt-6 text-center border-t border-gray-800 pt-4">
            <p class="text-sm text-gray-500">
                ليس لديك حساب؟ 
                <a href="{{ route('register') }}" class="text-gray-300 hover:text-white font-medium underline transition">انضم لنا الآن</a>
            </p>
        </div>
    </form>
</x-guest-layout>