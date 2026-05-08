<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="text-xl text-[#2C1810]" style="font-family:'Playfair Display',serif; font-style:italic;">
                Semua Artikel
            </h2>
            @auth
                <a href="{{ route('posts.create') }}"
                   class="text-xs uppercase tracking-widest px-5 py-2 bg-[#5C3D2E] text-[#F5ECD7] border-2 border-[#5C3D2E] rounded-sm hover:bg-transparent hover:text-[#5C3D2E] transition-all duration-200"
                   style="font-family:'Playfair Display',serif;">
                    + Tulis Post
                </a>
            @endauth
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">

            <x-alert />

            @forelse ($posts as $post)
                <div class="bg-[#EDE0C4] border border-[#D6C9A8] rounded-sm shadow-[3px_3px_0_#D6C9A8] hover:-translate-x-0.5 hover:-translate-y-0.5 hover:shadow-[5px_5px_0_#D6C9A8] transition-all duration-200 mb-5 flex gap-5 p-5">

                    {{-- Gambar --}}
                    @if ($post->image)
                        <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}"
                             class="w-36 h-24 object-cover rounded-sm flex-shrink-0 border border-[#D6C9A8]">
                    @else
                        <div class="w-36 h-24 bg-[#F5ECD7] border border-[#D6C9A8] rounded-sm flex items-center justify-center flex-shrink-0 text-3xl text-[#D6C9A8]">
                            📄
                        </div>
                    @endif

                    {{-- Konten --}}
                    <div class="flex flex-col justify-between flex-1 min-w-0">
                        <div>
                            <span class="inline-block bg-[#4A5240] text-[#F5ECD7] text-xs uppercase tracking-[0.15em] px-2 py-0.5 rounded-sm mb-1">
                                {{ $post->category->name }}
                            </span>
                            <h2 class="text-lg text-[#2C1810] truncate" style="font-family:'Playfair Display',serif;">
                                <a href="{{ route('posts.show', $post) }}" class="hover:text-[#A0522D] transition-colors">
                                    {{ $post->title }}
                                </a>
                            </h2>
                            <p class="text-sm text-[#5C3D2E] mt-1 line-clamp-2 leading-relaxed" style="font-style:italic;">
                                {{ Str::limit(strip_tags($post->body), 130) }}
                            </p>
                        </div>
                        <div class="flex items-center gap-4 mt-2 text-xs text-[#A0522D]" style="font-family:'Lora',serif;">
                            <span>✦ {{ $post->user->name }}</span>
                            <span>{{ $post->created_at->diffForHumans() }}</span>
                            <span>💬 {{ $post->comments->count() }}</span>
                        </div>
                    </div>
                </div>
            @empty
                <div class="bg-[#EDE0C4] border border-[#D6C9A8] rounded-sm p-16 text-center">
                    <p class="text-5xl mb-3">📭</p>
                    <p class="text-[#5C3D2E] mb-4" style="font-style:italic;">Belum ada artikel. Jadilah yang pertama!</p>
                    @auth
                        <a href="{{ route('posts.create') }}"
                           class="inline-block text-xs uppercase tracking-widest px-5 py-2 bg-[#5C3D2E] text-[#F5ECD7] border-2 border-[#5C3D2E] rounded-sm hover:bg-transparent hover:text-[#5C3D2E] transition-all duration-200"
                           style="font-family:'Playfair Display',serif;">
                            Tulis Sekarang
                        </a>
                    @endauth
                </div>
            @endforelse

            <div class="mt-6">{{ $posts->links() }}</div>
        </div>
    </div>
</x-app-layout>
