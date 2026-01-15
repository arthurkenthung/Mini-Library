<nav x-data="{ open: false }"
     class="bg-slate-900 border-b border-purple-700/30 sticky top-0 z-50">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-14 items-center">

            <!-- LEFT -->
            <div class="flex items-center gap-8">

                <!-- Logo -->
                <a href="{{ route('dashboard') }}"
                   class="flex items-center gap-2 text-purple-300 font-semibold text-sm tracking-wide">
                    <x-application-logo
                        class="h-8 w-auto fill-current text-purple-300" />
                    <span>Library Mini</span>
                </a>

                <!-- Desktop Menu -->
                <div class="hidden sm:flex items-center gap-6 text-sm">

                    <x-nav-link
                        :href="route('dashboard')"
                        :active="request()->routeIs('dashboard')"
                        class="text-gray-400 hover:text-purple-300 transition">
                        Dashboard
                    </x-nav-link>

                    {{-- Daftar Buku --}}
                    @if(auth()->user()->role === 'admin')
                        <x-nav-link
                            :href="route('admin.books.index')"
                            :active="request()->routeIs('admin.books.*')"
                            class="text-gray-400 hover:text-purple-300 transition">
                            Daftar Buku
                        </x-nav-link>
                    @else
                        <x-nav-link
                            :href="route('books.index')"
                            :active="request()->routeIs('books.*')"
                            class="text-gray-400 hover:text-purple-300 transition">
                            Daftar Buku
                        </x-nav-link>
                    @endif

                    {{-- User --}}
                    @if(auth()->user()->role === 'user')
                        <x-nav-link
                            :href="route('borrowings.index')"
                            :active="request()->routeIs('borrowings.*')"
                            class="text-gray-400 hover:text-purple-300 transition">
                            Peminjaman Saya
                        </x-nav-link>
                    @endif

                </div>
            </div>

            <!-- RIGHT -->
            <div class="hidden sm:flex items-center">

                <x-dropdown align="right" width="44">
                    <x-slot name="trigger">
                        <button
                            class="flex items-center gap-2 text-sm text-gray-400 hover:text-purple-300 transition">

                            <span class="truncate max-w-[120px]">
                                {{ Auth::user()->name }}
                            </span>

                            <svg class="h-4 w-4 fill-current"
                                 viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                      d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 01-1.414-1.414z"
                                      clip-rule="evenodd"/>
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">

                        @if(auth()->user()->role === 'user')
                            <x-dropdown-link :href="route('profile.edit')">
                                Profile
                            </x-dropdown-link>
                        @endif

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link
                                :href="route('logout')"
                                onclick="event.preventDefault(); this.closest('form').submit();">
                                Log Out
                            </x-dropdown-link>
                        </form>

                    </x-slot>
                </x-dropdown>

            </div>

            <!-- Mobile Button -->
            <div class="sm:hidden">
                <button @click="open = !open"
                        class="p-2 rounded text-gray-400 hover:text-purple-300 transition">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor"
                         viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              stroke-width="2"
                              d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>

        </div>
    </div>

    <!-- Mobile Menu -->
    <div x-show="open"
         class="sm:hidden bg-slate-900 border-t border-purple-700/30">

        <div class="px-4 py-3 space-y-2 text-sm text-gray-300">

            <x-responsive-nav-link :href="route('dashboard')">
                Dashboard
            </x-responsive-nav-link>

            @if(auth()->user()->role === 'admin')
                <x-responsive-nav-link :href="route('admin.books.index')">
                    Daftar Buku
                </x-responsive-nav-link>
            @else
                <x-responsive-nav-link :href="route('books.index')">
                    Daftar Buku
                </x-responsive-nav-link>
            @endif

            @if(auth()->user()->role === 'user')
                <x-responsive-nav-link :href="route('borrowings.index')">
                    Peminjaman Saya
                </x-responsive-nav-link>
            @endif

            <div class="border-t border-purple-700/30 pt-3 text-xs text-gray-500">
                {{ Auth::user()->email }}
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <x-responsive-nav-link
                    :href="route('logout')"
                    onclick="event.preventDefault(); this.closest('form').submit();">
                    Log Out
                </x-responsive-nav-link>
            </form>

        </div>
    </div>
</nav>
