<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex items-center justify-center px-5 py-2 bg-transparent text-[#5C3D2E] text-xs uppercase tracking-widest border-2 border-[#D6C9A8] rounded-sm hover:border-[#5C3D2E] focus:outline-none transition-all duration-200']) }}
    style="font-family: 'Playfair Display', serif;">
    {{ $slot }}
</button>
