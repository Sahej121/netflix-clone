<x-app-layout>
    @php
        $stars = round($movie->rating);
    @endphp

    <section class="relative isolate overflow-hidden">
        <img src="{{ $movie->poster }}" alt="{{ $movie->title }}" class="absolute inset-0 h-full w-full object-cover opacity-35 blur-sm scale-105">
        <div class="absolute inset-0 bg-gradient-to-r from-black via-black/85 to-black/30"></div>
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_75%_20%,rgba(229,9,20,0.2),transparent_32%)]"></div>
        <div class="absolute inset-x-0 bottom-0 h-32 bg-gradient-to-t from-[#101114] to-transparent"></div>

        <div class="content-wrap relative py-10 sm:py-16">
            @if(session('message'))
                <div class="mb-6 rounded-md border border-emerald-400/30 bg-emerald-500/10 px-4 py-3 text-sm font-semibold text-emerald-200">
                    {{ session('message') }}
                </div>
            @endif

            <a href="{{ route('home') }}" class="mb-6 inline-flex items-center gap-2 text-sm font-bold text-gray-300 transition hover:text-white">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
                Back to browse
            </a>

            <div class="grid gap-8 lg:grid-cols-[340px,1fr] lg:gap-12">
                <div class="max-w-xs lg:max-w-none">
                    <div class="relative overflow-hidden rounded-lg border border-white/10 shadow-2xl shadow-black/50">
                        <img src="{{ $movie->poster }}" alt="{{ $movie->title }}" class="aspect-[2/3] w-full object-cover">
                        <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/90 to-transparent p-4">
                            <div class="flex items-center justify-between gap-3">
                                <span class="meta-pill">{{ number_format($movie->rating, 1) }}/5</span>
                                @if($movie->imdb_id)
                                    <span class="source-pill">IMDb API</span>
                                @else
                                    <span class="meta-pill">Local</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flex max-w-3xl flex-col justify-center">
                    <div class="mb-4 flex flex-wrap items-center gap-3 text-sm font-semibold text-gray-200">
                        <span class="rounded bg-red-600 px-2 py-1 text-xs font-black uppercase tracking-normal text-white">{{ $movie->genre }}</span>
                        <span class="meta-pill">{{ $movie->release_year }}</span>
                        <span class="meta-pill">{{ $movie->runtime ?? 'N/A' }} min</span>
                        <span class="meta-pill">{{ number_format($movie->views) }} views</span>
                    </div>

                    <h1 class="text-4xl font-black leading-tight tracking-normal text-white sm:text-6xl">{{ $movie->title }}</h1>

                    <div class="mt-5 flex flex-wrap items-center gap-4">
                        <div class="flex items-center gap-2">
                            <div class="flex text-yellow-400">
                                @for($i = 0; $i < 5; $i++)
                                    <svg class="h-5 w-5 {{ $i < $stars ? 'fill-current' : 'text-gray-600' }}" viewBox="0 0 20 20">
                                        <path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"></path>
                                    </svg>
                                @endfor
                            </div>
                            <span class="font-bold text-white">{{ number_format($movie->rating, 1) }}/5</span>
                        </div>
                        <span class="text-sm text-gray-400">Directed by {{ $movie->director }}</span>
                    </div>

                    <p class="mt-6 max-w-2xl text-base leading-8 text-gray-200 sm:text-lg">{{ $movie->description }}</p>

                    <div class="mt-8 flex flex-wrap gap-3">
                        @if($movie->video_url)
                            <a href="{{ $movie->video_url }}" target="_blank" class="brand-button">
                                <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832l3-2a1 1 0 000-1.664l-3-2z" clip-rule="evenodd"></path>
                                </svg>
                                Watch Trailer
                            </a>
                        @endif

                        @auth
                            <form action="{{ route('movies.watchlist', $movie) }}" method="POST">
                                @csrf
                                <button type="submit" class="{{ $inWatchlist ? 'quiet-button border-red-500/50 bg-red-500/10' : 'quiet-button' }}">
                                    <svg class="h-5 w-5" fill="{{ $inWatchlist ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h6a2 2 0 012 2v12a2 2 0 01-2 2H7a2 2 0 01-2-2V5z"></path>
                                    </svg>
                                    {{ $inWatchlist ? 'In Watchlist' : 'Add to Watchlist' }}
                                </button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="quiet-button">Log in to save</a>
                        @endauth
                    </div>

                    <div class="mt-8 grid max-w-2xl gap-3 sm:grid-cols-3">
                        <div class="stat-tile">
                            <p class="text-xs font-black uppercase text-gray-500">Source</p>
                            <p class="mt-1 truncate text-sm font-bold text-white">{{ $movie->imdb_id ? 'api.imdbapi.dev' : 'Local database' }}</p>
                        </div>
                        <div class="stat-tile">
                            <p class="text-xs font-black uppercase text-gray-500">Runtime</p>
                            <p class="mt-1 text-sm font-bold text-white">{{ $movie->runtime ?? 'N/A' }} minutes</p>
                        </div>
                        <div class="stat-tile">
                            <p class="text-xs font-black uppercase text-gray-500">Community</p>
                            <p class="mt-1 text-sm font-bold text-white">{{ $reviews->count() }} review{{ $reviews->count() !== 1 ? 's' : '' }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="content-wrap grid gap-6 pb-12 lg:grid-cols-[1fr,360px]">
        <section class="glass-panel rounded-lg p-6 sm:p-8">
            <div class="flex items-center justify-between gap-4">
                <div>
                    <p class="text-sm font-bold uppercase tracking-normal text-red-400">Production</p>
                    <h2 class="section-title mt-1">Details</h2>
                </div>
                @if($movie->imdb_id)
                    <span class="source-pill">{{ $movie->imdb_id }}</span>
                @endif
            </div>

            <div class="mt-6 grid gap-4 sm:grid-cols-2">
                <div class="rounded-lg border border-white/10 bg-black/20 p-4 transition hover:border-white/20 hover:bg-black/30">
                    <p class="text-xs font-bold uppercase tracking-normal text-gray-500">Cast</p>
                    <p class="mt-2 leading-7 text-gray-200">{{ $movie->cast }}</p>
                </div>
                <div class="rounded-lg border border-white/10 bg-black/20 p-4 transition hover:border-white/20 hover:bg-black/30">
                    <p class="text-xs font-bold uppercase tracking-normal text-gray-500">Director</p>
                    <p class="mt-2 text-gray-200">{{ $movie->director }}</p>
                </div>
                <div class="rounded-lg border border-white/10 bg-black/20 p-4 transition hover:border-white/20 hover:bg-black/30">
                    <p class="text-xs font-bold uppercase tracking-normal text-gray-500">Runtime</p>
                    <p class="mt-2 text-gray-200">{{ $movie->runtime ?? 'N/A' }} minutes</p>
                </div>
                <div class="rounded-lg border border-white/10 bg-black/20 p-4 transition hover:border-white/20 hover:bg-black/30">
                    <p class="text-xs font-bold uppercase tracking-normal text-gray-500">Audience</p>
                    <p class="mt-2 text-gray-200">{{ number_format($movie->views) }} views</p>
                </div>
            </div>
        </section>

        @auth
            <aside class="glass-panel rounded-lg p-6 sm:p-8">
                <h2 class="text-2xl font-black text-white">Rate This Movie</h2>
                <p class="mt-2 text-sm text-gray-400">Tap a star to update your rating.</p>

                <form action="{{ route('movies.rate', $movie) }}" method="POST" class="mt-6">
                    @csrf
                    <div class="flex gap-2">
                        @for($i = 1; $i <= 5; $i++)
                            <button type="submit" name="rating" value="{{ $i }}" class="rounded-md p-1 transition hover:scale-110 focus:outline-none focus:ring-2 focus:ring-yellow-400" aria-label="Rate {{ $i }} out of 5">
                                <svg class="h-9 w-9 {{ ($userRating?->rating ?? 0) >= $i ? 'text-yellow-400 fill-current' : 'text-gray-500' }}" viewBox="0 0 20 20">
                                    <path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"></path>
                                </svg>
                            </button>
                        @endfor
                    </div>

                    @if($userRating)
                        <p class="mt-4 text-sm font-semibold text-gray-300">Your rating: {{ $userRating->rating }}/5</p>
                    @else
                        <p class="mt-4 text-sm text-gray-500">Your rating helps tune the catalog.</p>
                    @endif
                </form>
            </aside>
        @else
            <aside class="glass-panel rounded-lg p-6 sm:p-8">
                <h2 class="text-2xl font-black text-white">Save Your Take</h2>
                <p class="mt-2 text-sm leading-6 text-gray-400">Log in to rate this movie, add it to your watchlist, and leave a review.</p>
                <a href="{{ route('login') }}" class="brand-button mt-6">Log in</a>
            </aside>
        @endauth

        <section class="glass-panel rounded-lg p-6 sm:p-8 lg:col-span-2">
            <div class="mb-6 flex items-center justify-between gap-4">
                <div>
                    <p class="text-sm font-bold uppercase tracking-normal text-red-400">Community</p>
                    <h2 class="section-title mt-1">Reviews</h2>
                </div>
                <span class="rounded bg-white/10 px-3 py-1 text-sm font-bold text-gray-300">{{ $reviews->count() }}</span>
            </div>

            @auth
                <form action="{{ route('movies.reviews.store', $movie) }}" method="POST" class="mb-6 rounded-lg border border-white/10 bg-black/25 p-4 shadow-inner shadow-black/20">
                    @csrf
                    <label for="review" class="mb-2 block text-sm font-bold text-white">Write a review</label>
                    <textarea id="review" name="review" rows="4" maxlength="1000" required placeholder="What stood out to you?" class="w-full rounded-md border-white/10 bg-black/40 text-white placeholder:text-gray-500 focus:border-red-500 focus:ring-red-500">{{ old('review') }}</textarea>
                    @error('review')
                        <p class="mt-2 text-sm font-semibold text-red-300">{{ $message }}</p>
                    @enderror
                    <div class="mt-3 flex justify-end">
                        <button type="submit" class="brand-button py-2.5">Post Review</button>
                    </div>
                </form>
            @endauth

            @if($reviews->count() > 0)
                <div class="grid gap-4 md:grid-cols-2">
                    @foreach($reviews as $review)
                        <article class="rounded-lg border border-white/10 bg-black/25 p-5 transition hover:border-white/20 hover:bg-black/35">
                            <div class="mb-3 flex items-center justify-between gap-3">
                                <div class="flex items-center gap-3">
                                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-red-600 text-sm font-black uppercase text-white">
                                        {{ Str::substr($review->user->name, 0, 1) }}
                                    </span>
                                    <h3 class="font-bold text-white">{{ $review->user->name }}</h3>
                                </div>
                                <span class="shrink-0 text-xs text-gray-500">{{ $review->created_at->diffForHumans() }}</span>
                            </div>
                            <p class="leading-7 text-gray-300">{{ $review->review }}</p>
                        </article>
                    @endforeach
                </div>
            @else
                <div class="rounded-lg border border-dashed border-white/15 bg-black/20 p-8 text-center">
                    <h3 class="text-xl font-black text-white">No reviews yet</h3>
                    <p class="mt-2 text-gray-400">Ratings are open, and reviews will appear here as viewers share their thoughts.</p>
                </div>
            @endif
        </section>
    </div>
</x-app-layout>
