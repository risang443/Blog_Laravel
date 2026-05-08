<section>
    <h3 class="text-lg text-[#8B1A1A] mb-1" style="font-family:'Playfair Display',serif; font-style:italic;">
        Hapus Akun
    </h3>
    <p class="text-sm text-[#5C3D2E] mb-5" style="font-family:'Lora',serif;">
        Setelah akun dihapus, semua data akan hilang permanen. Harap unduh data penting sebelum melanjutkan.
    </p>

    <x-danger-button x-data="" x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')">
        Hapus Akun
    </x-danger-button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-6 bg-[#F5ECD7]">
            @csrf
            @method('delete')

            <h2 class="text-lg text-[#2C1810] mb-2" style="font-family:'Playfair Display',serif; font-style:italic;">
                Yakin ingin menghapus akun?
            </h2>
            <p class="text-sm text-[#5C3D2E] mb-5" style="font-family:'Lora',serif;">
                Tindakan ini tidak dapat dibatalkan. Semua data akan dihapus permanen.
            </p>

            <div class="mb-5">
                <x-input-label for="password" :value="__('Password')" class="sr-only" />
                <x-text-input id="password" name="password" type="password" class="block w-full" placeholder="Masukkan password kamu" />
                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2" />
            </div>

            <div class="flex justify-end gap-3">
                <x-secondary-button x-on:click="$dispatch('close')">Batal</x-secondary-button>
                <x-danger-button>Hapus Akun</x-danger-button>
            </div>
        </form>
    </x-modal>
</section>
