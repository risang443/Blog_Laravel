<x-guest-layout>
    <h2 class="text-2xl text-center text-[#2C1810] mb-3" style="font-family:'Playfair Display',serif; font-style:italic;">
        Lupa Password?
    </h2>
    <p class="text-sm text-[#5C3D2E] text-center mb-6 leading-relaxed" style="font-family:'Lora',serif;">
        Masukkan email kamu dan kami akan mengirimkan tautan untuk mereset password.
    </p>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}">
        @csrf
        <div class="mb-5">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>
        <x-primary-button class="w-full justify-center">
            {{ __('Kirim Tautan Reset') }}
        </x-primary-button>
        <div class="mt-4 text-center">
            <a href="{{ route('login') }}" class="text-xs text-[#A0522D] hover:underline" style="font-family:'Lora',serif;">← Kembali ke halaman masuk</a>
        </div>
    </form>
</x-guest-layout>
