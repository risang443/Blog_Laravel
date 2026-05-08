<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Blogegong') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=playfair-display:400,400i,700,700i|lora:400,400i,600&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#F5ECD7] text-[#2C1810] antialiased" style="font-family:'Lora',Georgia,serif;">

    <div class="h-1.5 w-full bg-[#5C3D2E]"></div>

    {{-- NAVBAR --}}
    <header class="bg-[#EDE0C4] border-b border-[#D6C9A8] sticky top-0 z-50">
        <div class="max-w-6xl mx-auto px-6 lg:px-8 h-16 flex items-center justify-between">
            <a href="{{ url('/') }}" class="text-xl text-[#2C1810]" style="font-family:'Playfair Display',serif; font-style:italic; text-decoration:none;">
                Blogegong
            </a>
            <nav class="flex items-center gap-5">
                <a href="{{ route('posts.index') }}" class="text-sm text-[#5C3D2E] hover:text-[#2C1810] transition-colors" style="font-family:'Lora',serif;">Blog</a>
                @auth
                    <a href="{{ route('dashboard') }}" class="text-sm text-[#5C3D2E] hover:text-[#2C1810] transition-colors" style="font-family:'Lora',serif;">Dashboard</a>
                    <a href="{{ route('posts.create') }}" class="text-xs uppercase tracking-widest px-5 py-2 bg-[#5C3D2E] text-[#F5ECD7] border-2 border-[#5C3D2E] rounded-sm hover:bg-transparent hover:text-[#5C3D2E] transition-all duration-200" style="font-family:'Playfair Display',serif;">Tulis Post</a>
                @else
                    <a href="{{ route('login') }}" class="text-sm text-[#5C3D2E] hover:text-[#2C1810] transition-colors" style="font-family:'Lora',serif;">Masuk</a>
                    <a href="{{ route('register') }}" class="text-xs uppercase tracking-widest px-5 py-2 bg-[#5C3D2E] text-[#F5ECD7] border-2 border-[#5C3D2E] rounded-sm hover:bg-transparent hover:text-[#5C3D2E] transition-all duration-200" style="font-family:'Playfair Display',serif;">Mulai Nulis</a>
                @endauth
            </nav>
        </div>
    </header>

    {{-- HERO --}}
    <section class="bg-[#F5ECD7] border-b border-[#D6C9A8] overflow-hidden relative">
        <div class="absolute inset-0 flex items-center justify-center pointer-events-none overflow-hidden">
            <span class="text-[20vw] text-[#EDE0C4] leading-none select-none" style="font-family:'Playfair Display',serif; font-style:italic;">Blog</span>
        </div>
        <div class="relative max-w-4xl mx-auto px-6 lg:px-8 py-24 text-center">
            <span class="inline-block bg-[#4A5240] text-[#F5ECD7] text-xs uppercase tracking-[0.2em] px-4 py-1.5 rounded-sm mb-6">✦ Platform Menulis</span>
            <h1 class="text-5xl sm:text-6xl text-[#2C1810] leading-tight mb-5" style="font-family:'Playfair Display',serif; font-style:italic;">
                Tempat Berbagi<br>
                <span class="text-[#A0522D]">Ide & Cerita</span>
            </h1>
            <p class="text-[#5C3D2E] text-lg max-w-md mx-auto mb-10 leading-relaxed" style="font-style:italic;">
                Baca artikel menarik, bagikan pengalamanmu, dan terhubung bersama komunitas penulis.
            </p>
            <div class="flex justify-center gap-3 flex-wrap">
                <a href="{{ route('posts.index') }}" class="text-xs uppercase tracking-widest px-7 py-3 bg-[#5C3D2E] text-[#F5ECD7] border-2 border-[#5C3D2E] rounded-sm hover:bg-transparent hover:text-[#5C3D2E] transition-all duration-200" style="font-family:'Playfair Display',serif;">Baca Artikel</a>
                @guest
                    <a href="{{ route('register') }}" class="text-xs uppercase tracking-widest px-7 py-3 bg-transparent text-[#5C3D2E] border-2 border-[#5C3D2E] rounded-sm hover:bg-[#5C3D2E] hover:text-[#F5ECD7] transition-all duration-200" style="font-family:'Playfair Display',serif;">Daftar Gratis →</a>
                @endguest
            </div>
            <div class="flex items-center justify-center gap-3 mt-12 text-[#C8861A] text-xs tracking-[0.3em]">
                <div class="h-px w-24 bg-gradient-to-r from-transparent to-[#C8861A]"></div>
                ✦ ✦ ✦
                <div class="h-px w-24 bg-gradient-to-l from-transparent to-[#C8861A]"></div>
            </div>
        </div>
    </section>

    {{-- FITUR --}}
    <section class="bg-[#EDE0C4] border-b border-[#D6C9A8]">
        <div class="max-w-6xl mx-auto px-6 lg:px-8 py-20">
            <div class="text-center mb-12">
                <span class="inline-block bg-[#4A5240] text-[#F5ECD7] text-xs uppercase tracking-[0.2em] px-4 py-1.5 rounded-sm">Mengapa Blogegong?</span>
                <h2 class="mt-4 text-3xl text-[#2C1810]" style="font-family:'Playfair Display',serif; font-style:italic;">Tuliskan Blog-mu di Sini</h2>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                @foreach ([['✍️','Mudah Menulis','Buat dan publikasikan artikel hanya dalam beberapa langkah mudah.'],['🏷️','Kategori Teratur','Setiap artikel dikelompokkan dalam kategori agar mudah ditemukan.'],['💬','Diskusi Aktif','Tinggalkan komentar dan berdiskusi dengan penulis lainnya.']] as $f)
                <div class="bg-[#F5ECD7] border border-[#D6C9A8] rounded-sm shadow-[3px_3px_0_#D6C9A8] hover:-translate-x-0.5 hover:-translate-y-0.5 hover:shadow-[5px_5px_0_#D6C9A8] transition-all duration-200 p-8 text-center">
                    <div class="w-16 h-16 rounded-full border-[3px] border-double border-[#A0522D] bg-[#EDE0C4] flex items-center justify-center mx-auto mb-5 text-3xl">{{ $f[0] }}</div>
                    <h3 class="text-lg text-[#2C1810] mb-2" style="font-family:'Playfair Display',serif;">{{ $f[1] }}</h3>
                    <p class="text-sm text-[#5C3D2E] leading-relaxed">{{ $f[2] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- CTA --}}
    @guest
        <section class="bg-[#5C3D2E]">
            <div class="max-w-3xl mx-auto px-6 lg:px-8 py-16 text-center">
                <div class="flex items-center justify-center gap-3 text-[#D6C9A8] text-xs tracking-[0.3em] mb-6">
                    <div class="h-px w-16 bg-[#D6C9A8] opacity-40"></div>— ✦ —<div class="h-px w-16 bg-[#D6C9A8] opacity-40"></div>
                </div>
                <h2 class="text-3xl text-[#F5ECD7] mb-3" style="font-family:'Playfair Display',serif; font-style:italic;">Siap Mulai Menulis?</h2>
                <p class="text-[#D6C9A8] text-sm mb-8 leading-relaxed">Bergabung sekarang dan bagikan ceritamu kepada dunia.</p>
                <a href="{{ route('register') }}" class="inline-block text-xs uppercase tracking-widest px-8 py-3 bg-[#F5ECD7] text-[#5C3D2E] border-2 border-[#F5ECD7] rounded-sm hover:bg-transparent hover:text-[#F5ECD7] transition-all duration-200" style="font-family:'Playfair Display',serif;">Daftar Sekarang — Gratis</a>
            </div>
        </section>
    @endguest

    <footer class="bg-[#2C1810] py-8 text-center">
        <p class="text-xl text-[#D6C9A8] mb-2" style="font-family:'Playfair Display',serif; font-style:italic;">Blogegong</p>
        <div class="flex items-center justify-center gap-2 text-[#5a4a3a] text-xs tracking-[0.3em] mb-3">✦ ✦ ✦</div>
        <p class="text-xs text-[#6b5a4a] tracking-wide">© {{ date('Y') }} Blogegong &mdash; Dibuat dengan ❤️ menggunakan Laravel</p>
    </footer>

</body>
</html>
