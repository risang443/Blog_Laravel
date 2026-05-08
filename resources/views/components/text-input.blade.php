@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'block w-full bg-[#F5ECD7] border border-[#D6C9A8] text-[#2C1810] rounded-sm shadow-sm text-sm px-3 py-2 focus:border-[#A0522D] focus:ring-1 focus:ring-[#A0522D] focus:outline-none transition-colors duration-200 disabled:opacity-60']) }}
    style="font-family:'Lora',Georgia,serif;">
