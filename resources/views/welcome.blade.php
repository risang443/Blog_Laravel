<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel Blog') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-50 text-gray-900">

    {{-- NAVBAR --}}
    <header class="bg-white border-b border-gray-100 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <a href="{{ url('/') }}" class="text-xl font-bold text-gray-800 tracking-tight">
                📝 Laravel Blog
            </a>
            <nav class="flex items-center gap-4">
                <a href="{{ route('posts.index') }}" class="text-sm text-gray-600 hover:text-gray-900 transition">Blog</a>
                @auth
                    <a href="{{ route('dashboard') }}" class="text-sm text-gray-600 hover:text-gray-900 transition">Dashboard</a>
                    <a href="{{ route('posts.create') }}" class="text-sm bg-gray-800 text-white px-4 py-2 rounded-md hover:bg-gray-700 transition">Tulis Post</a>
                @else
                    <a href="{{ route('login') }}" class="text-sm text-gray-600 hover:text-gray-900 transition">Login</a>
                    <a href="{{ route('register') }}" class="text-sm bg-gray-800 text-white px-4 py-2 rounded-md hover:bg-gray-700 transition">Mulai Nulis</a>
                @endauth
            </nav>
        </div>
    </header>

    {{-- HERO --}}
    <section class="bg-white border-b border-gray-100">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-20 text-center">
            <span class="inline-block bg-indigo-50 text-indigo-700 text-xs font-semibold px-3 py-1 rounded-full mb-5 uppercase tracking-wider">
                Platform Blog
            </span>
            <h1 class="text-4xl sm:text-5xl font-bold text-gray-900 leading-tight mb-5">
                Tempat Berbagi <br class="hidden sm:block">
                <span class="text-indigo-600">Ide & Cerita</span>
            </h1>
            <p class="text-lg text-gray-500 max-w-xl mx-auto mb-8">
                Baca artikel menarik, bagikan pengalamanmu, dan terhubung dengan komunitas penulis.
            </p>
            <div class="flex justify-center gap-3 flex-wrap">
                <a href="{{ route('posts.index') }}"
                   class="bg-gray-800 text-white px-6 py-3 rounded-lg text-sm font-semibold hover:bg-gray-700 transition">
                    Baca Artikel
                </a>
                @guest
                    <a href="{{ route('register') }}"
                       class="bg-white text-gray-800 px-6 py-3 rounded-lg text-sm font-semibold border border-gray-200 hover:border-gray-400 transition">
                        Daftar Gratis →
                    </a>
                @endguest
            </div>
        </div>
    </section>

    {{-- FITUR --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <h2 class="text-center text-2xl font-bold text-gray-800 mb-10">Kenapa Laravel Blog?</h2>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
            <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6 text-center">
                <div class="text-4xl mb-3">✍️</div>
                <h3 class="font-semibold text-gray-800 mb-1">Mudah Menulis</h3>
                <p class="text-sm text-gray-500">Buat dan publikasikan artikel hanya dalam beberapa langkah mudah.</p>
            </div>
            <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6 text-center">
                <div class="text-4xl mb-3">🏷️</div>
                <h3 class="font-semibold text-gray-800 mb-1">Kategori Teratur</h3>
                <p class="text-sm text-gray-500">Setiap artikel dikelompokkan dalam kategori agar mudah ditemukan.</p>
            </div>
            <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6 text-center">
                <div class="text-4xl mb-3">💬</div>
                <h3 class="font-semibold text-gray-800 mb-1">Diskusi Aktif</h3>
                <p class="text-sm text-gray-500">Tinggalkan komentar dan berdiskusi dengan penulis lainnya.</p>
            </div>
        </div>
    </section>

    {{-- CTA --}}
    @guest
    <section class="bg-gray-800 text-white">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-14 text-center">
            <h2 class="text-2xl font-bold mb-3">Siap untuk mulai menulis?</h2>
            <p class="text-gray-300 text-sm mb-6">Bergabung sekarang dan bagikan ceritamu kepada dunia.</p>
            <a href="{{ route('register') }}"
               class="inline-block bg-white text-gray-800 font-semibold px-6 py-3 rounded-lg text-sm hover:bg-gray-100 transition">
                Daftar Sekarang — Gratis
            </a>
        </div>
    </section>
    @endguest

    {{-- FOOTER --}}
    <footer class="bg-white border-t border-gray-100 py-6 text-center text-sm text-gray-400">
        © {{ date('Y') }} Laravel Blog. Dibuat dengan ❤️ menggunakan Laravel.
    </footer>

</body>
</html>
