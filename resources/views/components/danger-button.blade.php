<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center px-5 py-2 bg-transparent text-[#8B1A1A] text-xs uppercase tracking-widest border-2 border-[#8B1A1A] rounded-sm hover:bg-[#8B1A1A] hover:text-[#F5ECD7] focus:outline-none transition-all duration-200']) }}
    style="font-family: 'Playfair Display', serif;">
    {{ $slot }}
</button>
