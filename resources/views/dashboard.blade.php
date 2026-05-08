<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Alert --}}
            <x-alert />

            {{-- Sambutan --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-100 mb-6">
                <div class="p-6 flex items-center gap-4">
                    <div class="w-14 h-14 rounded-full bg-indigo-100 text-indigo-700 font-bold text-xl flex items-center justify-center flex-shrink-0">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800">
                            Halo, {{ auth()->user()->name }}! 👋
                        </h3>
                        <p class="text-sm text-gray-500">Selamat datang kembali di Laravel Blog.</p>
                    </div>
                </div>
            </div>

            {{-- Statistik --}}
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 mb-6">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-100 p-6">
                    <p class="text-sm text-gray-500 mb-1">Total Artikel Saya</p>
                    <p class="text-3xl font-bold text-gray-800">
                        {{ auth()->user()->posts()->count() }}
                    </p>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-100 p-6">
                    <p class="text-sm text-gray-500 mb-1">Total Komentar Saya</p>
                    <p class="text-3xl font-bold text-gray-800">
                        {{ auth()->user()->comments()->count() }}
                    </p>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-100 p-6">
                    <p class="text-sm text-gray-500 mb-1">Bergabung Sejak</p>
                    <p class="text-lg font-bold text-gray-800">
                        {{ auth()->user()->created_at->format('d M Y') }}
                    </p>
                </div>
            </div>

            {{-- Artikel Terbaru Saya --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-100">
                <div class="p-6 border-b border-gray-100 flex justify-between items-center">
                    <h3 class="font-semibold text-gray-800">📝 Artikel Terbaru Saya</h3>
                    <a href="{{ route('posts.create') }}"
                       class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 transition">
                        + Tulis Post
                    </a>
                </div>

                @php
                    $myPosts = auth()->user()->posts()->with('category')->latest()->take(5)->get();
                @endphp

                @forelse ($myPosts as $post)
                    <div class="flex items-center justify-between px-6 py-4 border-b border-gray-50 last:border-0 hover:bg-gray-50 transition">
                        <div class="flex items-center gap-3 min-w-0">
                            <span class="text-xs bg-indigo-50 text-indigo-700 font-medium px-2 py-0.5 rounded-full flex-shrink-0">
                                {{ $post->category->name }}
                            </span>
                            <a href="{{ route('posts.show', $post) }}"
                               class="text-sm font-medium text-gray-800 hover:text-indigo-600 truncate transition">
                                {{ $post->title }}
                            </a>
                        </div>
                        <div class="flex items-center gap-3 flex-shrink-0 ml-4">
                            <span class="text-xs text-gray-400">{{ $post->created_at->diffForHumans() }}</span>
                            <a href="{{ route('posts.edit', $post) }}"
                               class="text-xs text-yellow-600 hover:text-yellow-700 font-medium transition">Edit</a>
                            <form action="{{ route('posts.destroy', $post) }}" method="POST"
                                  onsubmit="return confirm('Hapus artikel ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="text-xs text-red-500 hover:text-red-700 font-medium transition">Hapus</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="p-10 text-center text-gray-400">
                        <p class="text-3xl mb-2">📭</p>
                        <p class="text-sm">Kamu belum punya artikel. Yuk mulai nulis!</p>
                    </div>
                @endforelse
            </div>

        </div>
    </div>
</x-app-layout>
