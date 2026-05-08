<section>
    <h3 class="text-lg text-[#2C1810] mb-1" style="font-family:'Playfair Display',serif; font-style:italic;">
        Informasi Profil
    </h3>
    <p class="text-sm text-[#5C3D2E] mb-5" style="font-family:'Lora',serif;">Perbarui nama dan email akun kamu.</p>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">@csrf</form>

    <form method="post" action="{{ route('profile.update') }}" class="space-y-5">
        @csrf
        @method('patch')

        <div>
            <x-input-label for="name" :value="__('Nama')" />
            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $user->name)" required autofocus autocomplete="name" />
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $user->email)" required autocomplete="username" />
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="mt-2">
                    <p class="text-sm text-[#5C3D2E]" style="font-family:'Lora',serif;">
                        Email belum terverifikasi.
                        <button form="send-verification" class="text-[#A0522D] underline hover:text-[#5C3D2E]">Kirim ulang verifikasi.</button>
                    </p>
                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-1 text-sm text-[#4A5240]" style="font-family:'Lora',serif;">✦ Tautan verifikasi baru telah dikirim.</p>
                    @endif
                </div>
            @endif
        </div>

        <div class="flex items-center gap-4 pt-2">
            <x-primary-button>Simpan</x-primary-button>
            @if (session('status') === 'profile-updated')
                <p class="text-sm text-[#4A5240]" style="font-family:'Lora',serif;">✦ Berhasil disimpan.</p>
            @endif
        </div>
    </form>
</section>
