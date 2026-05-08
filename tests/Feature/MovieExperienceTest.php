<?php

namespace Tests\Feature;

use App\Models\Movie;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class MovieExperienceTest extends TestCase
{
    use RefreshDatabase;

    public function test_movies_can_be_filtered_by_genre(): void
    {
        Movie::create([
            'title' => 'Space Signal',
            'description' => 'A quiet science fiction story.',
            'genre' => 'Sci-Fi',
            'release_year' => 2024,
            'runtime' => 120,
            'director' => 'A Director',
            'cast' => 'A Cast',
            'rating' => 4.5,
        ]);

        Movie::create([
            'title' => 'Courtroom Echo',
            'description' => 'A tense drama.',
            'genre' => 'Drama',
            'release_year' => 2023,
            'runtime' => 110,
            'director' => 'B Director',
            'cast' => 'B Cast',
            'rating' => 4.2,
        ]);

        $response = $this->get('/?genre=Sci-Fi');

        $response->assertOk();
        $response->assertSee('Space Signal');
        $response->assertDontSee('Courtroom Echo');
    }

    public function test_authenticated_users_can_post_reviews(): void
    {
        $user = User::factory()->create();
        $movie = Movie::create([
            'title' => 'Reviewable Movie',
            'description' => 'A movie with something to say.',
            'genre' => 'Drama',
            'release_year' => 2024,
            'runtime' => 100,
            'director' => 'A Director',
            'cast' => 'A Cast',
            'rating' => 4.0,
        ]);

        $response = $this->actingAs($user)->post(route('movies.reviews.store', $movie), [
            'review' => 'This movie has a strong visual mood and a memorable final act.',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('reviews', [
            'user_id' => $user->id,
            'movie_id' => $movie->id,
            'review' => 'This movie has a strong visual mood and a memorable final act.',
        ]);
    }

    public function test_search_imports_movie_from_imdb_api_when_no_local_match_exists(): void
    {
        Http::fake([
            'api.imdbapi.dev/search/titles*' => Http::response([
                'titles' => [
                    ['id' => 'tt9999999', 'type' => 'movie', 'primaryTitle' => 'Remote Signal'],
                ],
            ]),
            'api.imdbapi.dev/titles/tt9999999' => Http::response([
                'id' => 'tt9999999',
                'primaryTitle' => 'Remote Signal',
                'plot' => 'A missing transmission points a crew toward a hidden moon.',
                'primaryImage' => ['url' => 'https://images.example.test/remote-signal.jpg'],
                'genres' => ['Mystery'],
                'startYear' => 2025,
                'runtimeMinutes' => 104,
                'rating' => ['aggregateRating' => 8.4],
            ]),
        ]);

        $response = $this->get('/?search=Remote+Signal');

        $response->assertOk();
        $response->assertSee('Remote Signal');
        $response->assertSee('Imported "Remote Signal"', false);
        $this->assertDatabaseHas('movies', [
            'imdb_id' => 'tt9999999',
            'title' => 'Remote Signal',
            'description' => 'A missing transmission points a crew toward a hidden moon.',
            'poster' => 'https://images.example.test/remote-signal.jpg',
            'genre' => 'Mystery',
            'release_year' => 2025,
            'runtime' => 104,
            'rating' => 4.2,
        ]);
    }

    public function test_search_uses_database_before_calling_imdb_api(): void
    {
        Http::fake();

        Movie::create([
            'title' => 'Local Signal',
            'description' => 'Already stored locally.',
            'genre' => 'Sci-Fi',
            'release_year' => 2024,
            'runtime' => 90,
            'director' => 'A Director',
            'cast' => 'A Cast',
            'rating' => 4.3,
        ]);

        $response = $this->get('/?search=Local+Signal');

        $response->assertOk();
        $response->assertSee('Local Signal');
        Http::assertNothingSent();
    }
}
