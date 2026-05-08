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
<body class="bg-[#F5ECD7] text-[#2C1810] antialiased min-h-screen" style="font-family:'Lora',Georgia,serif;">

    {{-- Wood grain border --}}
    <div class="h-1.5 w-full bg-[#5C3D2E]"></div>

    <div class="min-h-screen flex flex-col">
        @include('layouts.navigation')

        @if (isset($header))
            <header class="bg-[#EDE0C4] border-b border-[#D6C9A8]">
                <div class="max-w-7xl mx-auto py-5 px-4 sm:px-6 lg:px-8">
                    {{ $header }}
                </div>
            </header>
        @endif

        <main class="flex-1">
            {{ $slot }}
        </main>

        <footer class="bg-[#2C1810] py-6 text-center">
            <p class="text-xs text-[#D6C9A8] tracking-wide" style="font-style:italic;">
                © {{ date('Y') }} {{ config('app.name', 'Blogegong') }} &mdash; Dibuat dengan ❤️ menggunakan Laravel
            </p>
        </footer>
    </div>
</body>
</html>
