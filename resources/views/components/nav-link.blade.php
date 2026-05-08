@props(['active'])

@php
$classes = ($active ?? false)
    ? 'inline-flex items-center border-b-2 border-[#C8861A] text-sm text-[#2C1810] font-medium leading-5 transition duration-150 ease-in-out'
    : 'inline-flex items-center border-b-2 border-transparent text-sm text-[#5C3D2E] leading-5 hover:text-[#2C1810] hover:border-[#D6C9A8] transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }} style="font-family:'Lora',serif;">
    {{ $slot }}
</a>
