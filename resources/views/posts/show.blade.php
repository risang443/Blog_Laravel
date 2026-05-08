<x-app-layout>
    <x-slot name="header">
        <a href="{{ route('posts.index') }}" class="text-sm text-[#A0522D] hover:text-[#5C3D2E] transition-colors" style="font-family:'Lora',serif;">
            ← Kembali ke Blog
        </a>
    </x-slot>

    <div class="py-10">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            <x-alert />

            {{-- DETAIL POST --}}
            <div class="bg-[#EDE0C4] border border-[#D6C9A8] rounded-sm shadow-[3px_3px_0_#D6C9A8] mb-6 p-6 sm:p-8">

                <span class="inline-block bg-[#4A5240] text-[#F5ECD7] text-xs uppercase tracking-[0.15em] px-2 py-0.5 rounded-sm mb-3">
                    {{ $post->category->name }}
                </span>

                <h1 class="text-3xl text-[#2C1810] leading-tight mb-3" style="font-family:'Playfair Display',serif; font-style:italic;">
                    {{ $post->title }}
                </h1>

                <div class="flex flex-wrap items-center gap-4 text-xs text-[#A0522D] mb-5 pb-5 border-b border-[#D6C9A8]" style="font-family:'Lora',serif;">
                    <span>✦ {{ $post->user->name }}</span>
                    <span>{{ $post->created_at->format('d M Y') }}</span>
                    <span>💬 {{ $post->comments->count() }} komentar</span>
                </div>

                @if ($post->image)
                    <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}"
                         class="w-full max-h-96 object-cover rounded-sm border border-[#D6C9A8] mb-6">
                @endif

                <div class="text-[#2C1810] leading-relaxed whitespace-pre-line" style="font-family:'Lora',Georgia,serif; line-height:1.9;">
                    {{ $post->body }}
                </div>

                @auth
                    @if (auth()->id() === $post->user_id)
                        <div class="flex gap-3 mt-8 pt-6 border-t border-[#D6C9A8]">
                            <a href="{{ route('posts.edit', $post) }}"
                               class="text-xs uppercase tracking-widest px-5 py-2 bg-[#C8861A] text-[#F5ECD7] border-2 border-[#C8861A] rounded-sm hover:bg-transparent hover:text-[#C8861A] transition-all duration-200"
                               style="font-family:'Playfair Display',serif;">
                                ✏️ Edit
                            </a>
                            <form action="{{ route('posts.destroy', $post) }}" method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus artikel ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="text-xs uppercase tracking-widest px-5 py-2 bg-transparent text-[#8B1A1A] border-2 border-[#8B1A1A] rounded-sm hover:bg-[#8B1A1A] hover:text-[#F5ECD7] transition-all duration-200"
                                        style="font-family:'Playfair Display',serif;">
                                    🗑️ Hapus
                                </button>
                            </form>
                        </div>
                    @endif
                @endauth
            </div>

            {{-- KOMENTAR --}}
            <div class="bg-[#EDE0C4] border border-[#D6C9A8] rounded-sm shadow-[3px_3px_0_#D6C9A8] p-6 sm:p-8">
                <h2 class="text-xl text-[#2C1810] mb-2" style="font-family:'Playfair Display',serif; font-style:italic;">
                    Komentar
                </h2>
                <div class="flex items-center gap-3 text-[#C8861A] text-xs tracking-[0.3em] mb-6">
                    <div class="h-px flex-1 bg-gradient-to-r from-[#C8861A] to-transparent"></div>
                    ✦ {{ $post->comments->count() }} komentar
                    <div class="h-px flex-1 bg-gradient-to-l from-[#C8861A] to-transparent"></div>
                </div>

                @auth
                    <form action="{{ route('comments.store', $post) }}" method="POST" class="mb-8">
                        @csrf
                        <x-input-label for="body" :value="__('Tulis Komentar')" />
                        <textarea id="body" name="body" rows="3"
                                  placeholder="Bagikan pendapatmu..."
                                  class="mt-1 block w-full bg-[#F5ECD7] border border-[#D6C9A8] text-[#2C1810] rounded-sm shadow-sm text-sm px-3 py-2 focus:border-[#A0522D] focus:ring-1 focus:ring-[#A0522D] focus:outline-none transition-colors resize-none"
                                  style="font-family:'Lora',serif;">{{ old('body') }}</textarea>
                        <x-input-error :messages="$errors->get('body')" class="mt-2" />
                        <div class="mt-3">
                            <x-primary-button>Kirim Komentar</x-primary-button>
                        </div>
                    </form>
                @else
                    <div class="mb-6 px-4 py-3 bg-[#F5ECD7] border border-[#D6C9A8] rounded-sm text-sm text-[#5C3D2E]" style="font-family:'Lora',serif;">
                        <a href="{{ route('login') }}" class="text-[#A0522D] hover:underline">Masuk</a> untuk menambahkan komentar.
                    </div>
                @endauth

                <div class="space-y-5">
                    @forelse ($post->comments as $comment)
                        <div class="flex gap-3 pb-5 border-b border-[#D6C9A8] last:border-0 last:pb-0">
                            <div class="w-9 h-9 rounded-full border-2 border-[#A0522D] bg-[#F5ECD7] text-[#A0522D] font-bold text-sm flex items-center justify-center flex-shrink-0">
                                {{ strtoupper(substr($comment->user->name, 0, 1)) }}
                            </div>
                            <div class="flex-1">
                                <div class="flex justify-between items-start">
                                    <div>
                                        <span class="text-sm font-semibold text-[#2C1810]" style="font-family:'Playfair Display',serif;">{{ $comment->user->name }}</span>
                                        <span class="text-xs text-[#A0522D] ml-2" style="font-family:'Lora',serif;">{{ $comment->created_at->diffForHumans() }}</span>
                                    </div>
                                    @auth
                                        @if (auth()->id() === $comment->user_id)
                                            <form action="{{ route('comments.destroy', $comment) }}" method="POST"
                                                  onsubmit="return confirm('Hapus komentar ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="text-xs text-[#8B1A1A] hover:underline transition" style="font-family:'Lora',serif;">Hapus</button>
                                            </form>
                                        @endif
                                    @endauth
                                </div>
                                <p class="text-sm text-[#5C3D2E] mt-1 leading-relaxed" style="font-family:'Lora',serif;">{{ $comment->body }}</p>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-8 text-[#A0522D]">
                            <p class="text-3xl mb-2">💬</p>
                            <p class="text-sm" style="font-style:italic;">Belum ada komentar. Jadilah yang pertama!</p>
                        </div>
                    @endforelse
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
