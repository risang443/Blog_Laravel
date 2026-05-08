@props(['status'])

@if ($status)
    <div class="mb-4 px-4 py-3 bg-[#EDE0C4] border-l-4 border-[#4A5240] text-sm text-[#2C1810] rounded-sm"
         style="font-family:'Lora',serif;">
        ✦ {{ $status }}
    </div>
@endif
