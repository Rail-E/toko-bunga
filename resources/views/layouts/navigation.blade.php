<nav x-data="{ open: false }" class="sticky top-0 z-40 bg-gradient-to-r from-sky-500 via-sky-600 to-blue-600 border-b border-sky-700 shadow-md">
    <div class="w-full px-4 sm:px-8 lg:px-10">
        <div class="flex justify-between h-20">
            <div class="flex items-center">
                <!-- Logo & Brand -->
                <div class="shrink-0 flex items-center gap-3.5">
                    <a href="{{ Auth::check() && Auth::user()->role === 'admin' ? route('dashboard') : '#beranda' }}" class="flex items-center gap-3 group">
                        <div class="w-12 h-12 bg-white/20 backdrop-blur-sm rounded-2xl flex items-center justify-center border border-white/40 shadow-sm group-hover:scale-105 transition">
                            <svg class="w-7 h-7" viewBox="0 0 100 100" fill="none">
                                <circle cx="50" cy="24" r="18" fill="#E0F2FE"/>
                                <circle cx="75" cy="42" r="18" fill="#E0F2FE"/>
                                <circle cx="65" cy="71" r="18" fill="#E0F2FE"/>
                                <circle cx="35" cy="71" r="18" fill="#E0F2FE"/>
                                <circle cx="25" cy="42" r="18" fill="#E0F2FE"/>
                                <circle cx="50" cy="50" r="12" fill="#FACC15" stroke="#FEF08A" stroke-width="3"/>
                            </svg>
                        </div>
                        <span class="text-white font-extrabold text-2xl tracking-tight">Forget-Me-Not</span>
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-3 sm:-my-px sm:ms-12 sm:flex">
                    @if(Auth::check() && Auth::user()->role === 'admin')
                        <a href="{{ route('dashboard') }}"
                           class="inline-flex items-center px-4 py-2 rounded-xl text-base font-bold {{ request()->routeIs('*.dashboard') ? 'bg-white text-sky-700 shadow-sm' : 'text-sky-100 hover:text-white hover:bg-white/15' }} transition">
                            Dashboard
                        </a>
                    @else
                        <a href="#beranda" class="inline-flex items-center px-4 py-2 rounded-xl text-base font-bold text-white hover:bg-white/15 transition">Beranda</a>
                        <a href="#katalog" class="inline-flex items-center px-4 py-2 rounded-xl text-base font-bold text-white hover:bg-white/15 transition">Katalog</a>
                        @auth
                            <a href="#riwayat-pesanan" class="inline-flex items-center px-4 py-2 rounded-xl text-base font-bold text-white hover:bg-white/15 transition">Riwayat</a>
                        @endauth
                    @endif
                </div>
            </div>

            <!-- Kanan Navbar: Profil User (Jika Login) atau Tombol Login & Register (Jika Tamu) -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                @auth
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="inline-flex items-center gap-2.5 px-4 py-2.5 border border-white/30 text-sm leading-4 font-semibold rounded-xl text-white bg-white/15 hover:bg-white/25 focus:outline-none transition">
                                <span class="w-2.5 h-2.5 rounded-full {{ Auth::user()->status_akun === 'diterima' ? 'bg-emerald-300' : 'bg-gray-300' }}"></span>
                                <div class="text-base" title="{{ Auth::user()->name }}">
                                    {{ \Illuminate\Support\Str::limit(Auth::user()->name, 12, '...') }}
                                </div>
                                <svg class="fill-current h-4 w-4 text-sky-100" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <x-dropdown-link :href="route('profile.edit')">Profil Akun</x-dropdown-link>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();" class="text-red-600 font-semibold">
                                    Log Out
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                @else
                    <div class="flex items-center gap-2.5">
                        <a href="{{ route('login') }}" class="px-5 py-2.5 rounded-xl text-sm font-bold text-white hover:bg-white/15 transition">
                            Login
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="px-5 py-2.5 rounded-xl text-sm font-extrabold bg-white text-sky-700 hover:bg-sky-50 shadow-sm transition">
                                Daftar
                            </a>
                        @endif
                    </div>
                @endauth
            </div>

            <!-- Hamburger Mobile -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-white hover:bg-white/15 focus:outline-none transition">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Menu (Mobile) -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-sky-700 px-4 pt-2 pb-4 space-y-2">
        @if(Auth::check() && Auth::user()->role === 'admin')
            <a href="{{ route('dashboard') }}" class="block px-3 py-2 rounded-lg text-base font-bold bg-white text-sky-700">Dashboard</a>
        @else
            <a href="#beranda" @click="open = false" class="block px-3 py-2 rounded-lg text-base font-bold text-white hover:bg-white/15">Beranda</a>
            <a href="#katalog" @click="open = false" class="block px-3 py-2 rounded-lg text-base font-bold text-white hover:bg-white/15">Katalog</a>
            @auth
                <a href="#riwayat-pesanan" @click="open = false" class="block px-3 py-2 rounded-lg text-base font-bold text-white hover:bg-white/15">Riwayat</a>
            @endauth
        @endif

        @auth
            <div class="border-t border-sky-500 pt-2">
                <div class="px-3 text-sm font-semibold text-white">{{ \Illuminate\Support\Str::limit(Auth::user()->name, 12, '...') }}</div>
                <div class="px-3 text-xs text-sky-200 mb-2">{{ Auth::user()->email }}</div>
                <x-responsive-nav-link :href="route('profile.edit')" class="text-white">Profil Akun</x-responsive-nav-link>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();" class="text-red-200 font-bold">Log Out</x-responsive-nav-link>
                </form>
            </div>
        @else
            <div class="border-t border-sky-500 pt-2 flex flex-col gap-2">
                <a href="{{ route('login') }}" class="block px-3 py-2 rounded-lg text-base font-bold text-white hover:bg-white/15">Login</a>
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="block px-3 py-2 rounded-lg text-base font-bold bg-white text-sky-700 text-center">Daftar</a>
                @endif
            </div>
        @endauth
    </div>
</nav>