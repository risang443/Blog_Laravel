<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('posts.show', $post) }}" class="text-sm text-[#A0522D] hover:text-[#5C3D2E] transition-colors" style="font-family:'Lora',serif;">← Kembali</a>
            <span class="text-[#D6C9A8]">/</span>
            <h2 class="text-xl text-[#2C1810]" style="font-family:'Playfair Display',serif; font-style:italic;">Edit Artikel</h2>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-[#EDE0C4] border border-[#D6C9A8] rounded-sm shadow-[3px_3px_0_#D6C9A8] p-6 sm:p-8">

                <form action="{{ route('posts.update', $post) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-5">
                        <x-input-label for="title" :value="__('Judul Artikel')" />
                        <x-text-input id="title" name="title" type="text" class="mt-1 block w-full"
                            :value="old('title', $post->title)" autofocus />
                        <x-input-error :messages="$errors->get('title')" class="mt-2" />
                    </div>

                    <div class="mb-5">
                        <x-input-label for="category_id" :value="__('Kategori')" />
                        <select id="category_id" name="category_id"
                                class="mt-1 block w-full bg-[#F5ECD7] border border-[#D6C9A8] text-[#2C1810] rounded-sm shadow-sm text-sm px-3 py-2 focus:border-[#A0522D] focus:ring-1 focus:ring-[#A0522D] focus:outline-none transition-colors"
                                style="font-family:'Lora',serif;">
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id', $post->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('category_id')" class="mt-2" />
                    </div>

                    <div class="mb-5">
                        <x-input-label for="image" :value="__('Ganti Gambar (opsional)')" />
                        @if ($post->image)
                            <div class="mt-2 mb-2">
                                <p class="text-xs text-[#A0522D] mb-1" style="font-family:'Lora',serif;">Gambar saat ini:</p>
                                <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}"
                                     class="w-48 h-28 object-cover rounded-sm border border-[#D6C9A8]">
                            </div>
                        @endif
                        <input id="image" name="image" type="file" accept="image/*"
                               class="mt-1 block w-full text-sm text-[#5C3D2E] file:mr-4 file:py-2 file:px-4 file:rounded-sm file:border-0 file:text-xs file:font-semibold file:uppercase file:tracking-widest file:bg-[#5C3D2E] file:text-[#F5ECD7] hover:file:bg-[#2C1810] file:cursor-pointer"
                               style="font-family:'Lora',serif;">
                        <x-input-error :messages="$errors->get('image')" class="mt-2" />
                    </div>

                    <div class="mb-6">
                        <x-input-label for="body" :value="__('Isi Artikel')" />
                        <textarea id="body" name="body" rows="12"
                                  class="mt-1 block w-full bg-[#F5ECD7] border border-[#D6C9A8] text-[#2C1810] rounded-sm shadow-sm text-sm px-3 py-2 focus:border-[#A0522D] focus:ring-1 focus:ring-[#A0522D] focus:outline-none transition-colors resize-y"
                                  style="font-family:'Lora',serif; line-height:1.8;">{{ old('body', $post->body) }}</textarea>
                        <x-input-error :messages="$errors->get('body')" class="mt-2" />
                    </div>

                    <div class="flex items-center gap-3 pt-4 border-t border-[#D6C9A8]">
                        <x-primary-button>💾 Simpan Perubahan</x-primary-button>
                        <a href="{{ route('posts.show', $post) }}"
                           class="text-xs uppercase tracking-widest px-5 py-2 bg-transparent text-[#5C3D2E] border-2 border-[#D6C9A8] rounded-sm hover:border-[#5C3D2E] transition-all duration-200"
                           style="font-family:'Playfair Display',serif;">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
