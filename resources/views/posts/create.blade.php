<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('posts.index') }}" class="text-sm text-gray-500 hover:text-gray-700 transition">
                ← Kembali
            </a>
            <span class="text-gray-300">/</span>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                ✏️ Tulis Artikel Baru
            </h2>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-100">
                <div class="p-6 sm:p-8">

                    <form action="{{ route('posts.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        {{-- Judul --}}
                        <div class="mb-5">
                            <x-input-label for="title" :value="__('Judul Artikel')" />
                            <x-text-input
                                id="title"
                                name="title"
                                type="text"
                                class="mt-1 block w-full"
                                placeholder="Tulis judul artikel yang menarik..."
                                :value="old('title')"
                                autofocus
                            />
                            <x-input-error :messages="$errors->get('title')" class="mt-2" />
                        </div>

                        {{-- Kategori --}}
                        <div class="mb-5">
                            <x-input-label for="category_id" :value="__('Kategori')" />
                            <select
                                id="category_id"
                                name="category_id"
                                class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm">
                                <option value="">-- Pilih Kategori --</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('category_id')" class="mt-2" />
                        </div>

                        {{-- Upload Gambar --}}
                        <div class="mb-5">
                            <x-input-label for="image" :value="__('Gambar Cover (opsional)')" />
                            <div class="mt-1">
                                <input
                                    id="image"
                                    name="image"
                                    type="file"
                                    accept="image/*"
                                    class="block w-full text-sm text-gray-500
                                           file:mr-4 file:py-2 file:px-4
                                           file:rounded-md file:border-0
                                           file:text-xs file:font-semibold
                                           file:bg-gray-800 file:text-white
                                           hover:file:bg-gray-700 file:cursor-pointer
                                           file:uppercase file:tracking-widest">
                            </div>
                            <x-input-error :messages="$errors->get('image')" class="mt-2" />
                        </div>

                        {{-- Isi Artikel --}}
                        <div class="mb-6">
                            <x-input-label for="body" :value="__('Isi Artikel')" />
                            <textarea
                                id="body"
                                name="body"
                                rows="12"
                                placeholder="Tulis isi artikel di sini..."
                                class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm resize-y">{{ old('body') }}</textarea>
                            <x-input-error :messages="$errors->get('body')" class="mt-2" />
                        </div>

                        {{-- Tombol --}}
                        <div class="flex items-center gap-3 pt-4 border-t border-gray-100">
                            <x-primary-button>
                                🚀 Publish Artikel
                            </x-primary-button>
                            <a href="{{ route('posts.index') }}"
                               class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 transition">
                                Batal
                            </a>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
