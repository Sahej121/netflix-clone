<nav x-data="{ open: false }" class="sticky top-0 z-50 border-b border-white/10 bg-black/80 backdrop-blur-xl">
    <div class="content-wrap">
        <div class="flex h-16 items-center justify-between gap-4">
            <div class="flex items-center gap-8">
                <a href="{{ route('home') }}" class="shrink-0" aria-label="Go to home">
                    <x-application-logo />
                </a>

                <div class="hidden items-center gap-1 md:flex">
                    <a href="{{ route('home') }}" class="rounded-md px-3 py-2 text-sm font-semibold transition {{ request()->routeIs('home') ? 'bg-white/10 text-white' : 'text-gray-300 hover:bg-white/10 hover:text-white' }}">
                        Browse
                    </a>
                    @auth
                        <a href="{{ route('watchlist.index') }}" class="rounded-md px-3 py-2 text-sm font-semibold transition {{ request()->routeIs('watchlist.index') ? 'bg-white/10 text-white' : 'text-gray-300 hover:bg-white/10 hover:text-white' }}">
                            Watchlist
                        </a>
                    @endauth
                    @auth
                        <a href="{{ route('dashboard') }}" class="rounded-md px-3 py-2 text-sm font-semibold transition {{ request()->routeIs('dashboard') ? 'bg-white/10 text-white' : 'text-gray-300 hover:bg-white/10 hover:text-white' }}">
                            Dashboard
                        </a>
                    @endauth
                </div>
            </div>

            <div class="hidden flex-1 items-center justify-end gap-4 md:flex">
                <form method="GET" action="{{ route('home') }}" class="relative w-full max-w-sm">
                    <input type="search" name="search" placeholder="Search movies" class="w-full rounded-md border border-white/10 bg-white/10 py-2 pl-10 pr-3 text-sm text-white placeholder:text-gray-400 focus:border-red-500 focus:ring-red-500" value="{{ request('search') }}">
                    <svg class="pointer-events-none absolute left-3 top-2.5 h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </form>

                @auth
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="inline-flex items-center gap-2 rounded-md border border-white/10 bg-white/10 px-3 py-2 text-sm font-semibold text-gray-200 transition hover:bg-white/15 hover:text-white focus:outline-none focus:ring-2 focus:ring-red-500">
                                <span class="flex h-7 w-7 items-center justify-center rounded-full bg-red-600 text-xs font-black uppercase text-white">
                                    {{ Str::substr(Auth::user()->name, 0, 1) }}
                                </span>
                                <span class="max-w-28 truncate">{{ Auth::user()->name }}</span>
                                <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <x-dropdown-link :href="route('profile.edit')">
                                {{ __('Profile') }}
                            </x-dropdown-link>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                                    {{ __('Log Out') }}
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                @endauth

                @guest
                    <div class="flex items-center gap-2">
                        <a href="{{ route('login') }}" class="quiet-button px-4 py-2">Log in</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="brand-button px-4 py-2">Register</a>
                        @endif
                    </div>
                @endguest
            </div>

            <button @click="open = ! open" class="inline-flex items-center justify-center rounded-md p-2 text-gray-300 transition hover:bg-white/10 hover:text-white focus:outline-none focus:ring-2 focus:ring-red-500 md:hidden" aria-label="Toggle navigation">
                <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                    <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    </div>

    <div :class="{'block': open, 'hidden': ! open}" class="hidden border-t border-white/10 bg-black/95 md:hidden">
        <div class="content-wrap space-y-4 py-4">
            <form method="GET" action="{{ route('home') }}" class="relative">
                <input type="search" name="search" placeholder="Search movies" class="w-full rounded-md border border-white/10 bg-white/10 py-2 pl-10 pr-3 text-sm text-white placeholder:text-gray-400 focus:border-red-500 focus:ring-red-500" value="{{ request('search') }}">
                <svg class="pointer-events-none absolute left-3 top-2.5 h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
            </form>

            <div class="grid gap-2">
                <a href="{{ route('home') }}" class="rounded-md px-3 py-2 text-sm font-semibold {{ request()->routeIs('home') ? 'bg-white/10 text-white' : 'text-gray-300' }}">Browse</a>
                @auth
                    <a href="{{ route('watchlist.index') }}" class="rounded-md px-3 py-2 text-sm font-semibold {{ request()->routeIs('watchlist.index') ? 'bg-white/10 text-white' : 'text-gray-300' }}">Watchlist</a>
                @endauth
                @auth
                    <a href="{{ route('dashboard') }}" class="rounded-md px-3 py-2 text-sm font-semibold {{ request()->routeIs('dashboard') ? 'bg-white/10 text-white' : 'text-gray-300' }}">Dashboard</a>
                @endauth
            </div>

            @auth
                <div class="border-t border-white/10 pt-4">
                    <div class="px-3">
                        <div class="font-semibold text-white">{{ Auth::user()->name }}</div>
                        <div class="text-sm text-gray-400">{{ Auth::user()->email }}</div>
                    </div>
                    <div class="mt-3 grid gap-2">
                        <a href="{{ route('profile.edit') }}" class="rounded-md px-3 py-2 text-sm font-semibold text-gray-300">Profile</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full rounded-md px-3 py-2 text-left text-sm font-semibold text-gray-300">Log Out</button>
                        </form>
                    </div>
                </div>
            @endauth

            @guest
                <div class="grid grid-cols-2 gap-3 border-t border-white/10 pt-4">
                    <a href="{{ route('login') }}" class="quiet-button py-2">Log in</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="brand-button py-2">Register</a>
                    @endif
                </div>
            @endguest
        </div>
    </div>
</nav>
