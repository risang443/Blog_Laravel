<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl text-[#2C1810]" style="font-family:'Playfair Display',serif; font-style:italic;">
            Profil Saya
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="bg-[#EDE0C4] border border-[#D6C9A8] rounded-sm shadow-[3px_3px_0_#D6C9A8] p-6 sm:p-8">
                @include('profile.partials.update-profile-information-form')
            </div>

            <div class="bg-[#EDE0C4] border border-[#D6C9A8] rounded-sm shadow-[3px_3px_0_#D6C9A8] p-6 sm:p-8">
                @include('profile.partials.update-password-form')
            </div>

            <div class="bg-[#EDE0C4] border border-[#D6C9A8] rounded-sm shadow-[3px_3px_0_#D6C9A8] p-6 sm:p-8">
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </div>
</x-app-layout>
