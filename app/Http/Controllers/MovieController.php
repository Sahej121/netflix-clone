<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Movie;
use App\Models\Watchlist;
use App\Models\Rating;
use App\Models\Review;
use App\Services\ImdbMovieImporter;
use Illuminate\Support\Str;

class MovieController extends Controller
{
    public function index(Request $request)
    {
        $query = Movie::query();
        $availableGenres = Movie::query()
            ->select('genre')
            ->distinct()
            ->orderBy('genre')
            ->pluck('genre');

        $searchTerm = trim((string) $request->input('search', ''));
        $importedMovie = null;
        $importAttempted = false;

        if ($searchTerm !== '') {
            $localMovieExists = Movie::query()
                ->where('title', 'like', '%' . $searchTerm . '%')
                ->exists();

            if (!$localMovieExists) {
                $importAttempted = true;
                $importedMovie = app(ImdbMovieImporter::class)->importByTitle($searchTerm);
            }

            $query->where(function ($query) use ($searchTerm, $importedMovie) {
                $query->where('title', 'like', '%' . $searchTerm . '%');

                if ($importedMovie && !Str::contains(Str::lower($importedMovie->title), Str::lower($searchTerm))) {
                    $query->orWhere('id', $importedMovie->id);
                }
            });
        }

        if ($request->filled('genre')) {
            $query->where('genre', $request->genre);
        }

        match ($request->input('sort')) {
            'newest' => $query->orderByDesc('release_year')->orderBy('title'),
            'popular' => $query->orderByDesc('views')->orderByDesc('rating'),
            'title' => $query->orderBy('title'),
            default => $query->orderByDesc('rating')->orderByDesc('release_year'),
        };

        $movies = $query->get();
        return view('movies.index', compact('movies', 'availableGenres', 'importedMovie', 'importAttempted'));
    }

    public function show(Movie $movie)
    {
        $movie->increment('views');
        $userRating = auth()->check() ? $movie->ratings()->where('user_id', auth()->id())->first() : null;
        $inWatchlist = auth()->check() ? $movie->watchlistItems()->where('user_id', auth()->id())->exists() : false;
        $reviews = $movie->reviews()->with('user')->latest()->get();

        return view('movies.show', compact('movie', 'userRating', 'inWatchlist', 'reviews'));
    }

    public function toggleWatchlist(Movie $movie)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $exists = Watchlist::where('user_id', auth()->id())
            ->where('movie_id', $movie->id)
            ->exists();

        if ($exists) {
            Watchlist::where('user_id', auth()->id())
                ->where('movie_id', $movie->id)
                ->delete();
            return back()->with('message', 'Removed from watchlist');
        } else {
            Watchlist::create([
                'user_id' => auth()->id(),
                'movie_id' => $movie->id,
            ]);
            return back()->with('message', 'Added to watchlist');
        }
    }

    public function rateMovie(Request $request, Movie $movie)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
        ]);

        Rating::updateOrCreate(
            ['user_id' => auth()->id(), 'movie_id' => $movie->id],
            ['rating' => $request->rating]
        );

        return back()->with('message', 'Rating saved successfully');
    }

    public function storeReview(Request $request, Movie $movie)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $validated = $request->validate([
            'review' => ['required', 'string', 'min:10', 'max:1000'],
        ]);

        Review::create([
            'user_id' => auth()->id(),
            'movie_id' => $movie->id,
            'review' => $validated['review'],
        ]);

        return back()->with('message', 'Review posted successfully');
    }
}
