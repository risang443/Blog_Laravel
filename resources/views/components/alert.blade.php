@if (session('success'))
    <div class="mb-5 px-4 py-3 bg-[#EDE0C4] border-l-4 border-[#4A5240] text-[#2C1810] rounded-sm flex items-center gap-2"
         style="font-family:'Lora',serif; font-size:0.875rem;">
        <span class="text-[#4A5240]">✦</span>
        {{ session('success') }}
    </div>
@endif

@if (session('error'))
    <div class="mb-5 px-4 py-3 bg-[#F5ECD7] border-l-4 border-[#8B1A1A] text-[#2C1810] rounded-sm flex items-center gap-2"
         style="font-family:'Lora',serif; font-size:0.875rem;">
        <span class="text-[#8B1A1A]">✦</span>
        {{ session('error') }}
    </div>
@endif
