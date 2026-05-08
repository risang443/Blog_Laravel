<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('posts.index') }}" class="text-sm text-gray-500 hover:text-gray-700 transition">
                ← Kembali ke Blog
            </a>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            {{-- Alert --}}
            <x-alert />

            {{-- DETAIL POST --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6 border border-gray-100">
                <div class="p-6 sm:p-8">

                    {{-- Kategori & Judul --}}
                    <span class="inline-block text-xs bg-indigo-50 text-indigo-700 font-medium px-2 py-0.5 rounded-full mb-3">
                        {{ $post->category->name }}
                    </span>
                    <h1 class="text-3xl font-bold text-gray-900 leading-tight mb-3">
                        {{ $post->title }}
                    </h1>

                    {{-- Meta --}}
                    <div class="flex flex-wrap items-center gap-4 text-sm text-gray-400 mb-5 pb-5 border-b border-gray-100">
                        <span class="flex items-center gap-1">
                            👤 <span class="text-gray-600 font-medium">{{ $post->user->name }}</span>
                        </span>
                        <span>🕒 {{ $post->created_at->format('d M Y') }}</span>
                        <span>💬 {{ $post->comments->count() }} komentar</span>
                    </div>

                    {{-- Gambar --}}
                    @if ($post->image)
                        <img src="{{ asset('storage/' . $post->image) }}"
                             alt="{{ $post->title }}"
                             class="w-full max-h-96 object-cover rounded-xl mb-6">
                    @endif

                    {{-- Isi Artikel --}}
                    <div class="prose prose-gray max-w-none text-gray-700 leading-relaxed whitespace-pre-line">
                        {{ $post->body }}
                    </div>

                    {{-- Tombol Edit & Hapus --}}
                    @auth
                        @if (auth()->id() === $post->user_id)
                            <div class="flex gap-3 mt-8 pt-6 border-t border-gray-100">
                                <a href="{{ route('posts.edit', $post) }}"
                                   class="inline-flex items-center px-4 py-2 bg-yellow-400 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-yellow-500 transition">
                                    ✏️ Edit Post
                                </a>
                                <form action="{{ route('posts.destroy', $post) }}" method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus artikel ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="inline-flex items-center px-4 py-2 bg-red-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-600 transition">
                                        🗑️ Hapus
                                    </button>
                                </form>
                            </div>
                        @endif
                    @endauth
                </div>
            </div>

            {{-- KOMENTAR --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-100">
                <div class="p-6 sm:p-8">
                    <h2 class="text-lg font-semibold text-gray-800 mb-6">
                        💬 Komentar ({{ $post->comments->count() }})
                    </h2>

                    {{-- Form Tambah Komentar --}}
                    @auth
                        <form action="{{ route('comments.store', $post) }}" method="POST" class="mb-8">
                            @csrf
                            <div class="mb-3">
                                <x-input-label for="body" :value="__('Tulis Komentar')" />
                                <textarea
                                    id="body"
                                    name="body"
                                    rows="3"
                                    placeholder="Tulis komentar kamu..."
                                    class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm resize-none">{{ old('body') }}</textarea>
                                <x-input-error :messages="$errors->get('body')" class="mt-2" />
                            </div>
                            <x-primary-button>Kirim Komentar</x-primary-button>
                        </form>
                    @else
                        <div class="mb-6 p-4 bg-gray-50 rounded-lg text-sm text-gray-500 border border-gray-100">
                            <a href="{{ route('login') }}" class="text-indigo-600 font-medium hover:underline">Login</a>
                            untuk menambahkan komentar.
                        </div>
                    @endauth

                    {{-- Daftar Komentar --}}
                    <div class="space-y-5">
                        @forelse ($post->comments as $comment)
                            <div class="flex gap-3 pb-5 border-b border-gray-100 last:border-0 last:pb-0">
                                {{-- Avatar --}}
                                <div class="w-9 h-9 rounded-full bg-indigo-100 text-indigo-700 font-bold text-sm flex items-center justify-center flex-shrink-0">
                                    {{ strtoupper(substr($comment->user->name, 0, 1)) }}
                                </div>

                                {{-- Isi Komentar --}}
                                <div class="flex-1">
                                    <div class="flex justify-between items-start">
                                        <div>
                                            <span class="font-semibold text-sm text-gray-800">{{ $comment->user->name }}</span>
                                            <span class="text-xs text-gray-400 ml-2">{{ $comment->created_at->diffForHumans() }}</span>
                                        </div>
                                        @auth
                                            @if (auth()->id() === $comment->user_id)
                                                <form action="{{ route('comments.destroy', $comment) }}" method="POST"
                                                      onsubmit="return confirm('Hapus komentar ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="text-xs text-red-400 hover:text-red-600 transition">Hapus</button>
                                                </form>
                                            @endif
                                        @endauth
                                    </div>
                                    <p class="text-sm text-gray-600 mt-1 leading-relaxed">{{ $comment->body }}</p>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-8 text-gray-400">
                                <p class="text-3xl mb-2">💬</p>
                                <p class="text-sm">Belum ada komentar. Jadilah yang pertama!</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
