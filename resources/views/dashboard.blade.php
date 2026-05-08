<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl text-[#2C1810]" style="font-family:'Playfair Display',serif; font-style:italic;">
            Dashboard
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <x-alert />

            {{-- Sambutan --}}
            <div class="bg-[#EDE0C4] border border-[#D6C9A8] rounded-sm shadow-[3px_3px_0_#D6C9A8] mb-6 p-6 flex items-center gap-4">
                <div class="w-14 h-14 rounded-full border-[3px] border-double border-[#A0522D] bg-[#F5ECD7] text-[#A0522D] font-bold text-xl flex items-center justify-center flex-shrink-0"
                     style="font-family:'Playfair Display',serif;">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div> 
                <div>
                    <h3 class="text-lg text-[#2C1810]" style="font-family:'Playfair Display',serif; font-style:italic;">
                        Halo, {{ auth()->user()->name }}! ✦
                    </h3>
                    <p class="text-sm text-[#5C3D2E]" style="font-family:'Lora',serif;">Selamat datang kembali di Blogegong.</p>
                </div>
            </div>

            {{-- Statistik --}}
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 mb-6">
                <div class="bg-[#EDE0C4] border border-[#D6C9A8] rounded-sm shadow-[3px_3px_0_#D6C9A8] p-6 text-center">
                    <p class="text-xs uppercase tracking-widest text-[#A0522D] mb-2" style="font-family:'Lora',serif;">Total Artikel</p>
                    <p class="text-4xl text-[#2C1810]" style="font-family:'Playfair Display',serif;">
                        {{ auth()->user()->posts()->count() }}
                    </p>
                </div>
                <div class="bg-[#EDE0C4] border border-[#D6C9A8] rounded-sm shadow-[3px_3px_0_#D6C9A8] p-6 text-center">
                    <p class="text-xs uppercase tracking-widest text-[#A0522D] mb-2" style="font-family:'Lora',serif;">Total Komentar</p>
                    <p class="text-4xl text-[#2C1810]" style="font-family:'Playfair Display',serif;">
                        {{ auth()->user()->comments()->count() }}
                    </p>
                </div>
                <div class="bg-[#EDE0C4] border border-[#D6C9A8] rounded-sm shadow-[3px_3px_0_#D6C9A8] p-6 text-center">
                    <p class="text-xs uppercase tracking-widest text-[#A0522D] mb-2" style="font-family:'Lora',serif;">Bergabung Sejak</p>
                    <p class="text-lg text-[#2C1810]" style="font-family:'Playfair Display',serif;">
                        {{ auth()->user()->created_at->format('d M Y') }}
                    </p>
                </div>
            </div>

            {{-- Artikel Terbaru --}}
            <div class="bg-[#EDE0C4] border border-[#D6C9A8] rounded-sm shadow-[3px_3px_0_#D6C9A8]">
                <div class="px-6 py-4 border-b border-[#D6C9A8] flex justify-between items-center">
                    <h3 class="text-lg text-[#2C1810]" style="font-family:'Playfair Display',serif; font-style:italic;">
                        Artikel Terbaru Saya
                    </h3>
                    <a href="{{ route('posts.create') }}"
                       class="text-xs uppercase tracking-widest px-4 py-2 bg-[#5C3D2E] text-[#F5ECD7] border-2 border-[#5C3D2E] rounded-sm hover:bg-transparent hover:text-[#5C3D2E] transition-all duration-200"
                       style="font-family:'Playfair Display',serif;">
                        + Tulis Post
                    </a>
                </div>

                @php $myPosts = auth()->user()->posts()->with('category')->latest()->take(5)->get(); @endphp

                @forelse ($myPosts as $post)
                    <div class="flex items-center justify-between px-6 py-4 border-b border-[#D6C9A8] last:border-0 hover:bg-[#F5ECD7] transition-colors">
                        <div class="flex items-center gap-3 min-w-0">
                            <span class="bg-[#4A5240] text-[#F5ECD7] text-xs uppercase tracking-[0.1em] px-2 py-0.5 rounded-sm flex-shrink-0">
                                {{ $post->category->name }}
                            </span>
                            <a href="{{ route('posts.show', $post) }}"
                               class="text-sm text-[#2C1810] hover:text-[#A0522D] truncate transition-colors"
                               style="font-family:'Lora',serif;">
                                {{ $post->title }}
                            </a>
                        </div>
                        <div class="flex items-center gap-3 flex-shrink-0 ml-4">
                            <span class="text-xs text-[#A0522D]" style="font-family:'Lora',serif;">{{ $post->created_at->diffForHumans() }}</span>
                            <a href="{{ route('posts.edit', $post) }}"
                               class="text-xs text-[#C8861A] hover:underline transition" style="font-family:'Lora',serif;">Edit</a>
                            <form action="{{ route('posts.destroy', $post) }}" method="POST"
                                  onsubmit="return confirm('Hapus artikel ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="text-xs text-[#8B1A1A] hover:underline transition" style="font-family:'Lora',serif;">Hapus</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="p-10 text-center text-[#A0522D]">
                        <p class="text-3xl mb-2">📭</p>
                        <p class="text-sm" style="font-style:italic;">Kamu belum punya artikel. Yuk mulai nulis!</p>
                    </div>
                @endforelse
            </div>

        </div>
    </div>
</x-app-layout>
