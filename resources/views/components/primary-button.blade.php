<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center px-5 py-2 bg-[#5C3D2E] text-[#F5ECD7] text-xs uppercase tracking-widest border-2 border-[#5C3D2E] rounded-sm hover:bg-transparent hover:text-[#5C3D2E] focus:outline-none transition-all duration-200']) }}
    style="font-family: 'Playfair Display', serif;">
    {{ $slot }}
</button>
