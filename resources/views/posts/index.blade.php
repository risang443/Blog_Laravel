<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                📰 Semua Artikel
            </h2>
            @auth
                <a href="{{ route('posts.create') }}"
                   class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 transition">
                    + Tulis Post
                </a>
            @endauth
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">

            {{-- Alert --}}
            <x-alert />

            {{-- Daftar Post --}}
            @forelse ($posts as $post)
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-5 border border-gray-100 hover:shadow-md transition">
                    <div class="flex gap-5 p-5">

                        {{-- Gambar --}}
                        @if ($post->image)
                            <img src="{{ asset('storage/' . $post->image) }}"
                                 alt="{{ $post->title }}"
                                 class="w-36 h-24 object-cover rounded-lg flex-shrink-0">
                        @else
                            <div class="w-36 h-24 bg-gray-100 rounded-lg flex items-center justify-center flex-shrink-0 text-3xl text-gray-300">
                                📄
                            </div>
                        @endif

                        {{-- Konten --}}
                        <div class="flex flex-col justify-between flex-1 min-w-0">
                            <div>
                                <span class="inline-block text-xs bg-indigo-50 text-indigo-700 font-medium px-2 py-0.5 rounded-full mb-1">
                                    {{ $post->category->name }}
                                </span>
                                <h2 class="text-lg font-semibold text-gray-900 truncate">
                                    <a href="{{ route('posts.show', $post) }}" class="hover:text-indigo-600 transition">
                                        {{ $post->title }}
                                    </a>
                                </h2>
                                <p class="text-sm text-gray-500 mt-1 line-clamp-2">
                                    {{ Str::limit(strip_tags($post->body), 130) }}
                                </p>
                            </div>
                            <div class="flex items-center gap-4 mt-2 text-xs text-gray-400">
                                <span>👤 {{ $post->user->name }}</span>
                                <span>🕒 {{ $post->created_at->diffForHumans() }}</span>
                                <span>💬 {{ $post->comments->count() }} komentar</span>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-16 text-center">
                    <p class="text-5xl mb-3">📭</p>
                    <p class="text-gray-500 mb-4">Belum ada artikel. Jadilah yang pertama!</p>
                    @auth
                        <a href="{{ route('posts.create') }}"
                           class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 transition">
                            Tulis Sekarang
                        </a>
                    @endauth
                </div>
            @endforelse

            {{-- Pagination --}}
            <div class="mt-6">
                {{ $posts->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
