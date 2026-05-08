<section>
    <h3 class="text-lg text-[#2C1810] mb-1" style="font-family:'Playfair Display',serif; font-style:italic;">
        Ubah Password
    </h3>
    <p class="text-sm text-[#5C3D2E] mb-5" style="font-family:'Lora',serif;">Gunakan password yang panjang dan acak agar akun tetap aman.</p>

    <form method="post" action="{{ route('password.update') }}" class="space-y-5">
        @csrf
        @method('put')

        <div>
            <x-input-label for="update_password_current_password" :value="__('Password Saat Ini')" />
            <x-text-input id="update_password_current_password" name="current_password" type="password" class="mt-1 block w-full" autocomplete="current-password" />
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="update_password_password" :value="__('Password Baru')" />
            <x-text-input id="update_password_password" name="password" type="password" class="mt-1 block w-full" autocomplete="new-password" />
            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="update_password_password_confirmation" :value="__('Konfirmasi Password')" />
            <x-text-input id="update_password_password_confirmation" name="password_confirmation" type="password" class="mt-1 block w-full" autocomplete="new-password" />
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center gap-4 pt-2">
            <x-primary-button>Simpan</x-primary-button>
            @if (session('status') === 'password-updated')
                <p class="text-sm text-[#4A5240]" style="font-family:'Lora',serif;">✦ Password berhasil diubah.</p>
            @endif
        </div>
    </form>
</section>
