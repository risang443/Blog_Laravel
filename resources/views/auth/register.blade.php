<x-guest-layout>
    <h2 class="text-2xl text-center text-[#2C1810] mb-6" style="font-family:'Playfair Display',serif; font-style:italic;">
        Buat Akun Baru
    </h2>

    <div class="flex items-center justify-center gap-3 text-[#C8861A] text-xs tracking-[0.3em] mb-6">
        <div class="h-px w-12 bg-gradient-to-r from-transparent to-[#C8861A]"></div>
        ✦
        <div class="h-px w-12 bg-gradient-to-l from-transparent to-[#C8861A]"></div>
    </div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="mb-4">
            <x-input-label for="name" :value="__('Nama')" />
            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <div class="mb-4">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mb-4">
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="mb-6">
            <x-input-label for="password_confirmation" :value="__('Konfirmasi Password')" />
            <x-text-input id="password_confirmation" class="block mt-1 w-full" type="password" name="password_confirmation" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <x-primary-button class="w-full justify-center">
            {{ __('Daftar') }}
        </x-primary-button>

        <p class="mt-5 text-center text-sm text-[#5C3D2E]" style="font-family:'Lora',serif;">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="text-[#A0522D] hover:underline">Masuk di sini</a>
        </p>
    </form>
</x-guest-layout>
