<x-app-layout>
    @php
        $featuredMovie = $movies->first();
        $groupedGenres = $movies->groupBy('genre');
        $hasFilters = request()->filled('search') || request()->filled('genre') || request()->filled('sort');
        $catalogCount = $movies->count();
        $averageRating = $movies->avg('rating');
        $totalRuntime = $movies->sum('runtime');
    @endphp

    @if($featuredMovie && !$hasFilters)
        <section class="relative isolate min-h-[620px] overflow-hidden">
            <img src="{{ $featuredMovie->poster }}" alt="{{ $featuredMovie->title }}" class="absolute inset-0 h-full w-full object-cover opacity-55">
            <div class="absolute inset-0 bg-gradient-to-r from-black via-black/75 to-black/20"></div>
            <div class="absolute inset-x-0 bottom-0 h-40 bg-gradient-to-t from-[#101114] to-transparent"></div>

            <div class="content-wrap relative grid min-h-[620px] items-end gap-8 pb-16 pt-24 lg:grid-cols-[1fr,360px]">
                <div class="max-w-2xl">
                    <div class="mb-4 flex flex-wrap items-center gap-3 text-sm font-semibold text-gray-200">
                        <span class="rounded bg-red-600 px-2 py-1 text-xs font-black uppercase tracking-normal text-white">Featured</span>
                        <span class="meta-pill">{{ $featuredMovie->genre }}</span>
                        <span class="meta-pill">{{ $featuredMovie->release_year }}</span>
                        <span class="meta-pill">{{ $featuredMovie->runtime }} min</span>
                        @if($featuredMovie->imdb_id)
                            <span class="source-pill">IMDb API</span>
                        @endif
                    </div>

                    <h1 class="max-w-xl text-4xl font-black leading-tight tracking-normal text-white sm:text-6xl">{{ $featuredMovie->title }}</h1>
                    <p class="mt-5 max-w-xl text-base leading-7 text-gray-200 sm:text-lg">{{ Str::limit($featuredMovie->description, 180) }}</p>

                    <div class="mt-8 flex flex-wrap gap-3">
                        <a href="{{ route('movies.show', $featuredMovie) }}" class="brand-button">
                            <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832l3-2a1 1 0 000-1.664l-3-2z" clip-rule="evenodd"></path>
                            </svg>
                            Watch Now
                        </a>
                        <a href="{{ route('movies.show', $featuredMovie) }}" class="quiet-button">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M12 3a9 9 0 110 18 9 9 0 010-18z"></path>
                            </svg>
                            Details
                        </a>
                    </div>
                </div>

                <aside class="glass-panel hidden rounded-lg p-5 lg:block">
                    <p class="text-xs font-black uppercase tracking-normal text-red-400">Tonight's pick</p>
                    <div class="mt-4 grid grid-cols-2 gap-3">
                        <div class="stat-tile">
                            <p class="text-xs font-bold uppercase text-gray-500">Rating</p>
                            <p class="mt-1 text-2xl font-black text-white">{{ number_format($featuredMovie->rating, 1) }}</p>
                        </div>
                        <div class="stat-tile">
                            <p class="text-xs font-bold uppercase text-gray-500">Views</p>
                            <p class="mt-1 text-2xl font-black text-white">{{ number_format($featuredMovie->views) }}</p>
                        </div>
                        <div class="stat-tile col-span-2">
                            <p class="text-xs font-bold uppercase text-gray-500">Director</p>
                            <p class="mt-1 truncate text-lg font-black text-white">{{ $featuredMovie->director }}</p>
                        </div>
                    </div>
                </aside>
            </div>
        </section>
    @endif

    <div class="content-wrap py-10 sm:py-12">
        @if(session('message'))
            <div class="mb-6 rounded-md border border-emerald-400/30 bg-emerald-500/10 px-4 py-3 text-sm font-semibold text-emerald-200">
                {{ session('message') }}
            </div>
        @endif

        @if(!$hasFilters && $catalogCount > 0)
            <section class="mb-10 grid gap-3 sm:grid-cols-3">
                <div class="stat-tile">
                    <p class="text-xs font-black uppercase text-gray-500">Catalog</p>
                    <p class="mt-1 text-3xl font-black text-white">{{ $catalogCount }}</p>
                    <p class="mt-1 text-xs text-gray-400">movies available</p>
                </div>
                <div class="stat-tile">
                    <p class="text-xs font-black uppercase text-gray-500">Average Rating</p>
                    <p class="mt-1 text-3xl font-black text-white">{{ number_format($averageRating, 1) }}</p>
                    <p class="mt-1 text-xs text-gray-400">across this view</p>
                </div>
                <div class="stat-tile">
                    <p class="text-xs font-black uppercase text-gray-500">Watch Time</p>
                    <p class="mt-1 text-3xl font-black text-white">{{ floor($totalRuntime / 60) }}h</p>
                    <p class="mt-1 text-xs text-gray-400">{{ $totalRuntime % 60 }}m total runtime</p>
                </div>
            </section>
        @endif

        <section class="glass-panel mb-10 rounded-lg p-4 sm:p-5">
            <form method="GET" action="{{ route('home') }}" class="grid gap-3 lg:grid-cols-[1fr,220px,180px,auto] lg:items-end">
                <label class="block">
                    <span class="mb-2 block text-xs font-bold uppercase tracking-normal text-gray-500">Search catalog</span>
                    <input type="search" name="search" value="{{ request('search') }}" placeholder="Movie title" class="w-full rounded-md border-white/10 bg-black/30 text-white placeholder:text-gray-500 focus:border-red-500 focus:ring-red-500">
                </label>

                <label class="block">
                    <span class="mb-2 block text-xs font-bold uppercase tracking-normal text-gray-500">Genre</span>
                    <select name="genre" class="w-full rounded-md border-white/10 bg-black/30 text-white focus:border-red-500 focus:ring-red-500">
                        <option value="">All genres</option>
                        @foreach($availableGenres as $genre)
                            <option value="{{ $genre }}" @selected(request('genre') === $genre)>{{ $genre }}</option>
                        @endforeach
                    </select>
                </label>

                <label class="block">
                    <span class="mb-2 block text-xs font-bold uppercase tracking-normal text-gray-500">Sort</span>
                    <select name="sort" class="w-full rounded-md border-white/10 bg-black/30 text-white focus:border-red-500 focus:ring-red-500">
                        <option value="">Top rated</option>
                        <option value="popular" @selected(request('sort') === 'popular')>Most viewed</option>
                        <option value="newest" @selected(request('sort') === 'newest')>Newest</option>
                        <option value="title" @selected(request('sort') === 'title')>Title A-Z</option>
                    </select>
                </label>

                <div class="flex gap-2">
                    <button type="submit" class="brand-button flex-1 py-2.5">Apply</button>
                    @if($hasFilters)
                        <a href="{{ route('home') }}" class="quiet-button px-4 py-2.5" aria-label="Clear filters">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </a>
                    @endif
                </div>
            </form>

            @if($availableGenres->count() > 0)
                <div class="mt-4 flex flex-wrap gap-2 border-t border-white/10 pt-4">
                    <a href="{{ route('home') }}" class="genre-chip {{ !request('genre') ? 'border-red-500/50 bg-red-500/10 text-white' : '' }}">All</a>
                    @foreach($availableGenres as $genre)
                        <a href="{{ route('home', array_filter(['genre' => $genre, 'sort' => request('sort')])) }}" class="genre-chip {{ request('genre') === $genre ? 'border-red-500/50 bg-red-500/10 text-white' : '' }}">{{ $genre }}</a>
                    @endforeach
                </div>
            @endif
        </section>

        @if(($importedMovie ?? null) && request('search'))
            <div class="mb-8 rounded-md border border-sky-400/30 bg-sky-500/10 px-4 py-3 text-sm font-semibold text-sky-100">
                Imported "{{ $importedMovie->title }}" from api.imdbapi.dev and saved it to your database.
            </div>
        @elseif(($importAttempted ?? false) && request('search') && $movies->count() === 0)
            <div class="mb-8 rounded-md border border-amber-400/30 bg-amber-500/10 px-4 py-3 text-sm font-semibold text-amber-100">
                No local match was found, and api.imdbapi.dev did not return a movie for "{{ request('search') }}".
            </div>
        @endif

        @auth
            @php
                $watchlistMovies = auth()->user()->watchlist()->with('movie')->latest()->get()->pluck('movie');
            @endphp

            @if($watchlistMovies->count() > 0 && !$hasFilters)
                <section class="mb-12">
                    <div class="mb-5 flex items-end justify-between gap-4">
                        <div>
                            <p class="text-sm font-bold uppercase tracking-normal text-red-400">Saved for later</p>
                            <h2 class="section-title mt-1">My Watchlist</h2>
                        </div>
                        <a href="{{ route('watchlist.index') }}" class="hidden text-sm font-bold text-gray-300 transition hover:text-white sm:inline">View all</a>
                    </div>

                    <div class="scrollbar-soft flex gap-4 overflow-x-auto pb-5">
                        @foreach($watchlistMovies->take(8) as $watchMovie)
                            <a href="{{ route('movies.show', $watchMovie) }}" class="movie-card group w-40 shrink-0 sm:w-48">
                                <div class="poster-frame">
                                    <img src="{{ $watchMovie->poster }}" alt="{{ $watchMovie->title }}" class="h-full w-full object-cover transition duration-300 group-hover:scale-105">
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent opacity-90"></div>
                                    <span class="absolute right-3 top-3 rounded-full bg-black/70 px-2 py-1 text-xs font-black text-white">{{ number_format($watchMovie->rating, 1) }}</span>
                                </div>
                                <div class="p-3">
                                    <h3 class="truncate text-sm font-bold text-white">{{ $watchMovie->title }}</h3>
                                    <p class="mt-1 text-xs text-gray-400">{{ $watchMovie->release_year }} | {{ number_format($watchMovie->rating, 1) }}/5</p>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </section>
            @endif
        @endauth

        @if($hasFilters)
            <section>
                <div class="mb-8 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <p class="text-sm font-bold uppercase tracking-normal text-red-400">Catalog</p>
                        <h1 class="section-title mt-1">
                            {{ request('search') ? 'Results for "' . request('search') . '"' : 'Filtered Results' }}
                        </h1>
                        @if(request('genre'))
                            <p class="mt-2 text-sm text-gray-400">Showing {{ request('genre') }} movies</p>
                        @endif
                    </div>
                    <a href="{{ route('home') }}" class="quiet-button self-start px-4 py-2">Clear filters</a>
                </div>

                @if($movies->count() > 0)
                    <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5">
                        @foreach($movies as $movie)
                            <a href="{{ route('movies.show', $movie) }}" class="movie-card group">
                                <div class="poster-frame">
                                    <img src="{{ $movie->poster }}" alt="{{ $movie->title }}" class="h-full w-full object-cover transition duration-300 group-hover:scale-105">
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/95 via-black/10 to-transparent"></div>
                                    <div class="absolute left-3 right-3 top-3 flex items-center justify-between gap-2">
                                        <span class="rounded-full bg-black/70 px-2 py-1 text-xs font-black text-white">{{ number_format($movie->rating, 1) }}</span>
                                        @if($movie->imdb_id)
                                            <span class="source-pill">IMDb</span>
                                        @endif
                                    </div>
                                    <div class="absolute inset-x-0 bottom-0 translate-y-3 p-4 opacity-0 transition duration-300 group-hover:translate-y-0 group-hover:opacity-100">
                                        <p class="line-clamp-3 text-xs leading-5 text-gray-200">{{ Str::limit($movie->description, 110) }}</p>
                                        <span class="mt-3 inline-flex rounded-md bg-white px-3 py-1.5 text-xs font-black text-black">View Details</span>
                                    </div>
                                </div>
                                <div class="p-4">
                                    <h2 class="truncate text-base font-bold text-white">{{ $movie->title }}</h2>
                                    <p class="mt-1 truncate text-sm text-gray-400">{{ $movie->genre }} | {{ $movie->release_year }} | {{ $movie->runtime ?? 'N/A' }} min</p>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @else
                    <div class="glass-panel rounded-lg p-10 text-center">
                        <h2 class="text-2xl font-black text-white">No movies found</h2>
                        <p class="mx-auto mt-3 max-w-md text-gray-400">Try a shorter title or browse the full catalog.</p>
                        <a href="{{ route('home') }}" class="brand-button mt-6">Browse Movies</a>
                    </div>
                @endif
            </section>
        @else
            <section class="space-y-12">
                @foreach($groupedGenres as $genre => $genreMovies)
                    <div>
                        <div class="mb-5 flex items-center justify-between">
                            <h2 class="section-title">{{ $genre }}</h2>
                            <span class="text-sm font-semibold text-gray-400">{{ $genreMovies->count() }} title{{ $genreMovies->count() !== 1 ? 's' : '' }}</span>
                        </div>

                        <div class="scrollbar-soft flex gap-4 overflow-x-auto pb-5">
                            @foreach($genreMovies as $movie)
                                <a href="{{ route('movies.show', $movie) }}" class="movie-card group w-40 shrink-0 sm:w-48">
                                    <div class="poster-frame">
                                        <img src="{{ $movie->poster }}" alt="{{ $movie->title }}" class="h-full w-full object-cover transition duration-300 group-hover:scale-105">
                                        <div class="absolute inset-0 bg-gradient-to-t from-black/95 via-black/10 to-transparent"></div>
                                        <div class="absolute left-3 right-3 top-3 flex items-center justify-between gap-2">
                                            <span class="rounded-full bg-black/70 px-2 py-1 text-xs font-black text-white">{{ number_format($movie->rating, 1) }}</span>
                                            @if($movie->imdb_id)
                                                <span class="source-pill">IMDb</span>
                                            @endif
                                        </div>
                                        <div class="absolute inset-x-0 bottom-0 translate-y-3 p-3 opacity-0 transition duration-300 group-hover:translate-y-0 group-hover:opacity-100">
                                            <p class="line-clamp-3 text-xs leading-5 text-gray-200">{{ Str::limit($movie->description, 95) }}</p>
                                        </div>
                                    </div>
                                    <div class="p-3">
                                        <h3 class="truncate text-sm font-bold text-white">{{ $movie->title }}</h3>
                                        <p class="mt-1 text-xs text-gray-400">{{ $movie->release_year }} | {{ $movie->runtime ?? 'N/A' }} min</p>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </section>
        @endif
    </div>
</x-app-layout>
