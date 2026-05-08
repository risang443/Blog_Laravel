<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Blogegong') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=playfair-display:400,400i,700,700i|lora:400,400i,600&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#EDE0C4] text-[#2C1810] antialiased min-h-screen" style="font-family:'Lora',Georgia,serif;">

    <div class="h-1.5 w-full bg-[#5C3D2E]"></div>

    <div class="min-h-screen flex flex-col justify-center items-center px-4 py-10">

        {{-- Tombol Kembali --}}
        <div class="w-full max-w-md mb-4">
            <a href="{{ url('/') }}"
               class="inline-flex items-center gap-2 text-sm text-[#5C3D2E] hover:text-[#2C1810] transition-colors duration-200"
               style="font-family:'Lora',serif;">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Kembali ke Beranda
            </a>
        </div>

        {{-- Logo / Brand --}}
        <a href="/" class="mb-8 text-center">
            <span class="text-3xl text-[#2C1810]" style="font-family:'Playfair Display',serif; font-style:italic;">
                Blogegong
            </span>
            <span class="block text-[#C8861A] text-xs tracking-[0.3em] uppercase mt-1" style="font-family:'Lora',serif;">
                ✦ ✦ ✦
            </span>
        </a>

        {{-- Card --}}
        <div class="w-full max-w-md bg-[#F5ECD7] border border-[#D6C9A8] rounded-sm shadow-[4px_4px_0_#D6C9A8] px-8 py-8">
            {{ $slot }}
        </div>

        <p class="mt-8 text-xs text-[#A0522D] tracking-wide">
            © {{ date('Y') }} {{ config('app.name', 'Blogegong') }}
        </p>
    </div>
</body>
</html>