<x-guest-layout>
    <h2 class="text-2xl text-center text-[#2C1810] mb-3" style="font-family:'Playfair Display',serif; font-style:italic;">Verifikasi Email</h2>
    <p class="text-sm text-[#5C3D2E] text-center mb-6 leading-relaxed" style="font-family:'Lora',serif;">
        Terima kasih telah mendaftar! Sebelum mulai, mohon verifikasi alamat email kamu dengan mengklik tautan yang kami kirimkan.
    </p>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-4 px-4 py-3 bg-[#EDE0C4] border-l-4 border-[#4A5240] text-sm text-[#2C1810] rounded-sm" style="font-family:'Lora',serif;">
            ✦ Tautan verifikasi baru telah dikirim ke email kamu.
        </div>
    @endif

    <div class="flex flex-col gap-3">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <x-primary-button class="w-full justify-center">{{ __('Kirim Ulang Email Verifikasi') }}</x-primary-button>
        </form>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <x-secondary-button class="w-full justify-center">{{ __('Keluar') }}</x-secondary-button>
        </form>
    </div>
</x-guest-layout>
