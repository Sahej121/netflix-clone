<?php

namespace App\Services;

use App\Models\Movie;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Throwable;

class ImdbMovieImporter
{
    public function importByTitle(string $query): ?Movie
    {
        $query = trim($query);

        if ($query === '') {
            return null;
        }

        $searchResult = $this->request('search/titles', ['query' => $query]);
        $candidate = collect(data_get($searchResult, 'titles', []))
            ->first(fn (array $title) => $this->isMovieTitle($title));

        if (!$candidate) {
            return null;
        }

        $imdbId = data_get($candidate, 'id');

        if (!$imdbId) {
            return null;
        }

        $details = $this->request("titles/{$imdbId}") ?: $candidate;
        $payload = $this->moviePayload($imdbId, $details);

        if (!$payload['title']) {
            return null;
        }

        $existingMovie = Movie::query()
            ->when($imdbId, fn ($query) => $query->where('imdb_id', $imdbId))
            ->orWhere(function ($query) use ($payload) {
                $query->where('title', $payload['title'])
                    ->where('release_year', $payload['release_year']);
            })
            ->first();

        if ($existingMovie) {
            $existingMovie->fill(array_filter($payload, fn ($value) => $value !== null))->save();

            return $existingMovie;
        }

        return Movie::create($payload);
    }

    private function request(string $path, array $query = []): ?array
    {
        $baseUrl = rtrim((string) config('services.imdbapi.base_url'), '/');

        try {
            $response = Http::acceptJson()
                ->timeout(8)
                ->retry(1, 200)
                ->get("{$baseUrl}/" . ltrim($path, '/'), $query);
        } catch (Throwable) {
            return null;
        }

        if (!$response->successful()) {
            return null;
        }

        return $response->json();
    }

    private function isMovieTitle(array $title): bool
    {
        $type = Str::lower((string) (data_get($title, 'type') ?? data_get($title, 'titleType')));

        return $type === '' || in_array($type, ['movie', 'tvmovie'], true);
    }

    private function moviePayload(string $imdbId, array $details): array
    {
        $genres = data_get($details, 'genres', []);
        $runtimeMinutes = data_get($details, 'runtimeMinutes')
            ?? data_get($details, 'runtime_minutes')
            ?? (data_get($details, 'runtimeSeconds') ? (int) round(((int) data_get($details, 'runtimeSeconds')) / 60) : null);
        $rating = data_get($details, 'rating.aggregateRating')
            ?? data_get($details, 'rating.aggregate_rating')
            ?? data_get($details, 'aggregateRating');
        $directors = collect(data_get($details, 'directors', []))
            ->pluck('displayName')
            ->filter()
            ->implode(', ');
        $cast = collect(data_get($details, 'stars', []))
            ->pluck('displayName')
            ->filter()
            ->implode(', ');

        return [
            'imdb_id' => $imdbId,
            'title' => data_get($details, 'primaryTitle')
                ?? data_get($details, 'primary_title')
                ?? data_get($details, 'title')
                ?? data_get($details, 'originalTitle')
                ?? data_get($details, 'original_title'),
            'description' => data_get($details, 'plot')
                ?? data_get($details, 'plotSummary')
                ?? data_get($details, 'summary')
                ?? 'Summary unavailable.',
            'poster' => data_get($details, 'primaryImage.url')
                ?? data_get($details, 'primary_image.url')
                ?? data_get($details, 'posters.0.url'),
            'video_url' => null,
            'genre' => Arr::first(is_array($genres) ? $genres : []) ?? 'Imported',
            'release_year' => (int) (data_get($details, 'startYear')
                ?? data_get($details, 'start_year')
                ?? data_get($details, 'year')
                ?? now()->year),
            'runtime' => $runtimeMinutes,
            'director' => $directors ?: 'IMDb API',
            'cast' => $cast ?: 'Imported from api.imdbapi.dev',
            'rating' => $rating ? round(((float) $rating) / 2, 1) : 0,
            'views' => 0,
        ];
    }
}
