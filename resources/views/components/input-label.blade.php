@props(['value'])

<label {{ $attributes->merge(['class' => 'block text-sm font-medium text-[#5C3D2E] mb-1 tracking-wide']) }}
    style="font-family:'Lora',serif;">
    {{ $value ?? $slot }}
</label>
