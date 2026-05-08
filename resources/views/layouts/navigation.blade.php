<nav x-data="{ open: false }" class="bg-[#EDE0C4] border-b border-[#D6C9A8]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                {{-- Logo --}}
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('posts.index') }}"
                       class="text-xl text-[#2C1810] tracking-wide"
                       style="font-family:'Playfair Display',serif; font-style:italic; text-decoration:none;">
                        Blogegong
                    </a>
                </div>

                {{-- Nav Links --}}
                <div class="hidden space-x-6 sm:-my-px sm:ms-10 sm:flex">
                    <a href="{{ route('posts.index') }}"
                       class="inline-flex items-center text-sm border-b-2 transition-colors duration-200 {{ request()->routeIs('posts.*') ? 'border-[#C8861A] text-[#2C1810]' : 'border-transparent text-[#5C3D2E] hover:text-[#2C1810] hover:border-[#D6C9A8]' }}"
                       style="font-family:'Lora',serif;">
                        Blog
                    </a>
                    @auth
                        <a href="{{ route('dashboard') }}"
                           class="inline-flex items-center text-sm border-b-2 transition-colors duration-200 {{ request()->routeIs('dashboard') ? 'border-[#C8861A] text-[#2C1810]' : 'border-transparent text-[#5C3D2E] hover:text-[#2C1810] hover:border-[#D6C9A8]' }}"
                           style="font-family:'Lora',serif;">
                            Dashboard
                        </a>
                        <a href="{{ route('posts.create') }}"
                           class="inline-flex items-center text-sm border-b-2 transition-colors duration-200 {{ request()->routeIs('posts.create') ? 'border-[#C8861A] text-[#2C1810]' : 'border-transparent text-[#5C3D2E] hover:text-[#2C1810] hover:border-[#D6C9A8]' }}"
                           style="font-family:'Lora',serif;">
                            ✏️ Tulis Post
                        </a>
                    @endauth
                </div>
            </div>

            {{-- Right side --}}
            @auth
                <div class="hidden sm:flex sm:items-center sm:ms-6">
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="inline-flex items-center gap-2 px-3 py-1.5 text-sm text-[#5C3D2E] bg-transparent border border-[#D6C9A8] rounded-sm hover:border-[#A0522D] transition-colors duration-200" style="font-family:'Lora',serif;">
                                {{ Auth::user()->name }}
                                <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/>
                                </svg>
                            </button>
                        </x-slot>
                        <x-slot name="content">
                            <x-dropdown-link :href="route('profile.edit')">Profile</x-dropdown-link>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                                    Log Out
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                </div>
            @else
                <div class="hidden sm:flex sm:items-center sm:ms-6 gap-3">
                    <a href="{{ route('login') }}" class="text-sm text-[#5C3D2E] hover:text-[#2C1810] transition-colors" style="font-family:'Lora',serif;">Masuk</a>
                    <a href="{{ route('register') }}"
                       class="text-xs uppercase tracking-widest px-4 py-2 bg-[#5C3D2E] text-[#F5ECD7] border-2 border-[#5C3D2E] rounded-sm hover:bg-transparent hover:text-[#5C3D2E] transition-all duration-200"
                       style="font-family:'Playfair Display',serif;">
                        Daftar
                    </a>
                </div>
            @endauth

            {{-- Hamburger --}}
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = !open" class="p-2 text-[#5C3D2E] hover:text-[#2C1810] hover:bg-[#D6C9A8] rounded-sm transition">
                    <svg class="h-5 w-5" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': !open}" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        <path :class="{'hidden': !open, 'inline-flex': open}" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    {{-- Mobile menu --}}
    <div :class="{'block': open, 'hidden': !open}" class="hidden sm:hidden border-t border-[#D6C9A8]">
        <div class="pt-2 pb-3 space-y-1 px-4">
            <a href="{{ route('posts.index') }}" class="block py-2 text-sm text-[#5C3D2E] hover:text-[#2C1810]" style="font-family:'Lora',serif;">Blog</a>
            @auth
                <a href="{{ route('dashboard') }}" class="block py-2 text-sm text-[#5C3D2E] hover:text-[#2C1810]" style="font-family:'Lora',serif;">Dashboard</a>
                <a href="{{ route('posts.create') }}" class="block py-2 text-sm text-[#5C3D2E] hover:text-[#2C1810]" style="font-family:'Lora',serif;">✏️ Tulis Post</a>
            @endauth
        </div>
        @auth
            <div class="pt-3 pb-3 border-t border-[#D6C9A8] px-4">
                <div class="text-sm font-semibold text-[#2C1810]">{{ Auth::user()->name }}</div>
                <div class="text-xs text-[#A0522D]">{{ Auth::user()->email }}</div>
                <div class="mt-3 space-y-1">
                    <a href="{{ route('profile.edit') }}" class="block py-2 text-sm text-[#5C3D2E]">Profile</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button onclick="event.preventDefault(); this.closest('form').submit();" class="block py-2 text-sm text-[#5C3D2E]">Log Out</button>
                    </form>
                </div>
            </div>
        @else
            <div class="pt-3 pb-3 border-t border-[#D6C9A8] px-4 flex gap-4">
                <a href="{{ route('login') }}" class="text-sm text-[#5C3D2E]">Masuk</a>
                <a href="{{ route('register') }}" class="text-sm text-[#5C3D2E]">Daftar</a>
            </div>
        @endauth
    </div>
</nav>
