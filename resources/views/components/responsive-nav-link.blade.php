@props(['active'])

@php
$classes = ($active ?? false)
    ? 'block w-full ps-3 pe-4 py-2 border-l-4 border-[#C8861A] text-sm text-[#2C1810] bg-[#F5ECD7] font-medium transition duration-150 ease-in-out'
    : 'block w-full ps-3 pe-4 py-2 border-l-4 border-transparent text-sm text-[#5C3D2E] hover:text-[#2C1810] hover:bg-[#F5ECD7] hover:border-[#D6C9A8] transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }} style="font-family:'Lora',serif;">
    {{ $slot }}
</a>
