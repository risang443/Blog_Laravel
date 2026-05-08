<x-guest-layout>
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <h2 class="text-2xl text-center text-[#2C1810] mb-6" style="font-family:'Playfair Display',serif; font-style:italic;">
        Selamat Datang
    </h2>

    <div class="flex items-center justify-center gap-3 text-[#C8861A] text-xs tracking-[0.3em] mb-6">
        <div class="h-px w-12 bg-gradient-to-r from-transparent to-[#C8861A]"></div>
        ✦
        <div class="h-px w-12 bg-gradient-to-l from-transparent to-[#C8861A]"></div>
    </div>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="mb-4">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mb-4">
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="flex items-center justify-between mb-6">
            <label class="flex items-center gap-2 text-sm text-[#5C3D2E] cursor-pointer" style="font-family:'Lora',serif;">
                <input type="checkbox" name="remember" class="rounded border-[#D6C9A8] text-[#5C3D2E] shadow-sm focus:ring-[#A0522D]">
                {{ __('Ingat Saya') }}
            </label>
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="text-xs text-[#A0522D] hover:text-[#5C3D2E] transition-colors underline" style="font-family:'Lora',serif;">
                    Lupa password?
                </a>
            @endif
        </div>

        <x-primary-button class="w-full justify-center">
            {{ __('Masuk') }}
        </x-primary-button>

        <p class="mt-5 text-center text-sm text-[#5C3D2E]" style="font-family:'Lora',serif;">
            Belum punya akun?
            <a href="{{ route('register') }}" class="text-[#A0522D] hover:underline">Daftar sekarang</a>
        </p>
    </form>
</x-guest-layout>
