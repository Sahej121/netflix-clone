<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Movie;

class MovieSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Movie::create([
            'title' => 'Inception',
            'description' => 'A thief who steals corporate secrets through the use of dream-sharing technology.',
            'poster' => '/posters/movie-poster.svg',
            'video_url' => 'https://www.youtube.com/watch?v=YoHD9XEInc0',
            'genre' => 'Sci-Fi',
            'release_year' => 2010,
            'runtime' => 148,
            'director' => 'Christopher Nolan',
            'cast' => 'Leonardo DiCaprio, Marion Cotillard, Joseph Gordon-Levitt',
            'rating' => 4.8,
        ]);

        Movie::create([
            'title' => 'The Dark Knight',
            'description' => 'Batman faces the Joker in Gotham City.',
            'poster' => '/posters/movie-poster.svg',
            'video_url' => 'https://www.youtube.com/watch?v=EXeTwQWrcwY',
            'genre' => 'Action',
            'release_year' => 2008,
            'runtime' => 152,
            'director' => 'Christopher Nolan',
            'cast' => 'Christian Bale, Heath Ledger, Aaron Eckhart',
            'rating' => 4.9,
        ]);

        Movie::create([
            'title' => 'Pulp Fiction',
            'description' => 'The lives of two mob hitmen, a boxer, and others intertwine.',
            'poster' => '/posters/movie-poster.svg',
            'video_url' => 'https://www.youtube.com/watch?v=s7EdQ4FqbhY',
            'genre' => 'Crime',
            'release_year' => 1994,
            'runtime' => 154,
            'director' => 'Quentin Tarantino',
            'cast' => 'John Travolta, Samuel L. Jackson, Uma Thurman',
            'rating' => 4.7,
        ]);

        Movie::create([
            'title' => 'The Shawshank Redemption',
            'description' => 'Two imprisoned men bond over a number of years.',
            'poster' => '/posters/movie-poster.svg',
            'video_url' => 'https://www.youtube.com/watch?v=6hB3S9bIaco',
            'genre' => 'Drama',
            'release_year' => 1994,
            'runtime' => 142,
            'director' => 'Frank Darabont',
            'cast' => 'Tim Robbins, Morgan Freeman, Bob Gunton',
            'rating' => 4.9,
        ]);

        Movie::create([
            'title' => 'Forrest Gump',
            'description' => 'The story of a man with a low IQ but good intentions.',
            'poster' => '/posters/movie-poster.svg',
            'video_url' => 'https://www.youtube.com/watch?v=bLvqoHBptjg',
            'genre' => 'Drama',
            'release_year' => 1994,
            'runtime' => 142,
            'director' => 'Robert Zemeckis',
            'cast' => 'Tom Hanks, Sally Field, Gary Sinise',
            'rating' => 4.8,
        ]);

        Movie::create([
            'title' => 'The Matrix',
            'description' => 'A computer hacker learns about the true nature of reality.',
            'poster' => '/posters/movie-poster.svg',
            'video_url' => 'https://www.youtube.com/watch?v=vKQi3bBA1y8',
            'genre' => 'Sci-Fi',
            'release_year' => 1999,
            'runtime' => 136,
            'director' => 'Wachowskis',
            'cast' => 'Keanu Reeves, Laurence Fishburne, Carrie-Anne Moss',
            'rating' => 4.6,
        ]);

        Movie::create([
            'title' => 'Interstellar',
            'description' => 'A team of explorers travel through a wormhole in space.',
            'poster' => '/posters/movie-poster.svg',
            'video_url' => 'https://www.youtube.com/watch?v=zSWdZVtXT7E',
            'genre' => 'Sci-Fi',
            'release_year' => 2014,
            'runtime' => 169,
            'director' => 'Christopher Nolan',
            'cast' => 'Matthew McConaughey, Anne Hathaway, Jessica Chastain',
            'rating' => 4.7,
        ]);

        Movie::create([
            'title' => 'The Godfather',
            'description' => 'The aging patriarch of an organized crime dynasty transfers control.',
            'poster' => '/posters/movie-poster.svg',
            'video_url' => 'https://www.youtube.com/watch?v=sY1S34973zI',
            'genre' => 'Crime',
            'release_year' => 1972,
            'runtime' => 175,
            'director' => 'Francis Ford Coppola',
            'cast' => 'Marlon Brando, Al Pacino, James Caan',
            'rating' => 4.9,
        ]);

        Movie::create([
            'title' => 'Fight Club',
            'description' => 'An insomniac office worker forms an underground fight club.',
            'poster' => '/posters/movie-poster.svg',
            'video_url' => 'https://www.youtube.com/watch?v=BdJKm16Co6M',
            'genre' => 'Drama',
            'release_year' => 1999,
            'runtime' => 139,
            'director' => 'David Fincher',
            'cast' => 'Brad Pitt, Edward Norton, Helena Bonham Carter',
            'rating' => 4.8,
        ]);

        Movie::create([
            'title' => 'Avengers: Endgame',
            'description' => 'The Avengers assemble once more to reverse Thanos\' actions.',
            'poster' => '/posters/movie-poster.svg',
            'video_url' => 'https://www.youtube.com/watch?v=TcMBFSGVi1c',
            'genre' => 'Action',
            'release_year' => 2019,
            'runtime' => 181,
            'director' => 'Anthony and Joe Russo',
            'cast' => 'Robert Downey Jr., Chris Evans, Scarlett Johansson',
            'rating' => 4.6,
        ]);
    }
}
