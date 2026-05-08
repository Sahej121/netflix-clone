<x-app-layout>
    <div class="content-wrap py-10 sm:py-12">
        @if(session('message'))
            <div class="mb-6 rounded-md border border-emerald-400/30 bg-emerald-500/10 px-4 py-3 text-sm font-semibold text-emerald-200">
                {{ session('message') }}
            </div>
        @endif

        <header class="glass-panel mb-8 rounded-lg p-6 sm:p-8">
            <div class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-sm font-bold uppercase tracking-normal text-red-400">Saved titles</p>
                <h1 class="mt-1 text-4xl font-black tracking-normal text-white sm:text-5xl">My Watchlist</h1>
                <p class="mt-3 text-gray-400">{{ $watchlistItems->total() }} movie{{ $watchlistItems->total() !== 1 ? 's' : '' }} ready when you are.</p>
            </div>
            <a href="{{ route('home') }}" class="quiet-button self-start px-4 py-2">Browse more</a>
            </div>
            @if($watchlistItems->count() > 0)
                <div class="mt-6 grid gap-3 border-t border-white/10 pt-6 sm:grid-cols-3">
                    <div class="stat-tile">
                        <p class="text-xs font-black uppercase text-gray-500">Saved</p>
                        <p class="mt-1 text-2xl font-black text-white">{{ $watchlistItems->total() }}</p>
                    </div>
                    <div class="stat-tile">
                        <p class="text-xs font-black uppercase text-gray-500">Average Rating</p>
                        <p class="mt-1 text-2xl font-black text-white">{{ number_format($watchlistItems->getCollection()->avg(fn ($item) => $item->movie->rating), 1) }}</p>
                    </div>
                    <div class="stat-tile">
                        <p class="text-xs font-black uppercase text-gray-500">Latest Save</p>
                        <p class="mt-1 text-sm font-bold text-white">{{ $watchlistItems->first()->created_at->diffForHumans() }}</p>
                    </div>
                </div>
            @endif
        </header>

        @if($watchlistItems->count() > 0)
            <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5">
                @foreach($watchlistItems as $item)
                    <article class="movie-card group">
                        <a href="{{ route('movies.show', $item->movie) }}" class="block">
                            <div class="poster-frame">
                                <img src="{{ $item->movie->poster }}" alt="{{ $item->movie->title }}" class="h-full w-full object-cover transition duration-300 group-hover:scale-105">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/95 via-black/10 to-transparent"></div>
                                <div class="absolute left-3 right-3 top-3 flex items-center justify-between gap-2">
                                    <span class="rounded-full bg-black/75 px-2 py-1 text-xs font-black text-white">{{ number_format($item->movie->rating, 1) }}</span>
                                    @if($item->movie->imdb_id)
                                        <span class="source-pill">IMDb</span>
                                    @endif
                                </div>
                                <div class="absolute inset-x-0 bottom-0 p-3">
                                    <span class="rounded bg-red-600 px-2 py-1 text-xs font-black uppercase text-white">Saved</span>
                                    <p class="mt-3 line-clamp-3 translate-y-3 text-xs leading-5 text-gray-200 opacity-0 transition duration-300 group-hover:translate-y-0 group-hover:opacity-100">{{ Str::limit($item->movie->description, 95) }}</p>
                                </div>
                            </div>
                        </a>

                        <div class="p-4">
                            <a href="{{ route('movies.show', $item->movie) }}">
                                <h2 class="truncate text-base font-bold text-white transition hover:text-red-400">{{ $item->movie->title }}</h2>
                            </a>
                            <p class="mt-1 truncate text-sm text-gray-400">{{ $item->movie->genre }} | {{ $item->movie->release_year }} | {{ $item->movie->runtime ?? 'N/A' }} min</p>
                            <p class="mt-1 text-xs text-gray-500">Added {{ $item->created_at->diffForHumans() }}</p>

                            <div class="mt-4 grid grid-cols-2 gap-2">
                                <a href="{{ route('movies.show', $item->movie) }}" class="brand-button px-3 py-2 text-xs">
                                    Watch
                                </a>
                                <form action="{{ route('watchlist.destroy', $item->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="quiet-button w-full px-3 py-2 text-xs">
                                        Remove
                                    </button>
                                </form>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="mt-8 flex justify-center">
                {{ $watchlistItems->links() }}
            </div>
        @else
            <div class="glass-panel rounded-lg px-6 py-16 text-center">
                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-red-600/15 text-red-400">
                    <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h6a2 2 0 012 2v12a2 2 0 01-2 2H7a2 2 0 01-2-2V5z"></path>
                    </svg>
                </div>
                <h2 class="mt-5 text-2xl font-black text-white">Your watchlist is empty</h2>
                <p class="mx-auto mt-3 max-w-md text-gray-400">Save movies from the browse page and they will collect here for quick access.</p>
                <a href="{{ route('home') }}" class="brand-button mt-6">Browse Movies</a>
            </div>
        @endif
    </div>
</x-app-layout>
