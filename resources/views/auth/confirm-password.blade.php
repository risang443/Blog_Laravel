<x-guest-layout>
    <h2 class="text-2xl text-center text-[#2C1810] mb-3" style="font-family:'Playfair Display',serif; font-style:italic;">Konfirmasi Password</h2>
    <p class="text-sm text-[#5C3D2E] text-center mb-6 leading-relaxed" style="font-family:'Lora',serif;">
        Ini adalah area aman. Mohon konfirmasi password kamu sebelum melanjutkan.
    </p>

    <form method="POST" action="{{ route('password.confirm') }}">
        @csrf
        <div class="mb-5">
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>
        <x-primary-button class="w-full justify-center">{{ __('Konfirmasi') }}</x-primary-button>
    </form>
</x-guest-layout>
