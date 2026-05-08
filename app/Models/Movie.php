<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Movie extends Model
{
    protected $fillable = [
        'imdb_id',
        'title',
        'description',
        'poster',
        'video_url',
        'genre',
        'release_year',
        'runtime',
        'director',
        'cast',
        'rating',
        'views',
    ];

    public function watchlistItems(): HasMany
    {
        return $this->hasMany(Watchlist::class);
    }

    public function ratings(): HasMany
    {
        return $this->hasMany(Rating::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function getPosterAttribute(?string $value): string
    {
        if (!$value || Str::startsWith($value, 'https://via.placeholder.com')) {
            return $this->generatedPoster();
        }

        return $value;
    }

    private function generatedPoster(): string
    {
        $palettes = [
            ['#E50914', '#111827', '#030712'],
            ['#F97316', '#1F2937', '#09090B'],
            ['#06B6D4', '#111827', '#020617'],
            ['#A855F7', '#18181B', '#09090B'],
            ['#22C55E', '#111827', '#052E16'],
            ['#F59E0B', '#1C1917', '#0C0A09'],
        ];

        $palette = $palettes[abs(crc32($this->title)) % count($palettes)];
        $title = e(Str::upper($this->title));
        $genre = e(Str::upper($this->genre));
        $year = e((string) $this->release_year);

        $svg = <<<SVG
<svg width="300" height="450" viewBox="0 0 300 450" fill="none" xmlns="http://www.w3.org/2000/svg">
  <defs>
    <linearGradient id="bg" x1="0" y1="0" x2="300" y2="450" gradientUnits="userSpaceOnUse">
      <stop stop-color="{$palette[1]}"/>
      <stop offset="1" stop-color="{$palette[2]}"/>
    </linearGradient>
    <radialGradient id="glow" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" gradientTransform="translate(70 70) rotate(55) scale(285 195)">
      <stop stop-color="{$palette[0]}" stop-opacity="0.82"/>
      <stop offset="0.55" stop-color="{$palette[0]}" stop-opacity="0.16"/>
      <stop offset="1" stop-color="{$palette[0]}" stop-opacity="0"/>
    </radialGradient>
  </defs>
  <rect width="300" height="450" rx="8" fill="url(#bg)"/>
  <rect width="300" height="450" rx="8" fill="url(#glow)"/>
  <path d="M42 62H92L143 270V62H187V388H138L87 181V388H42V62Z" fill="{$palette[0]}" fill-opacity="0.82"/>
  <path d="M199 62H252V388H207V185L162 62H199Z" fill="{$palette[0]}" fill-opacity="0.48"/>
  <path d="M42 62H92L187 388H138L42 62Z" fill="{$palette[0]}"/>
  <rect x="24" y="24" width="252" height="402" rx="6" stroke="white" stroke-opacity="0.14"/>
  <text x="150" y="304" text-anchor="middle" fill="#F8FAFC" font-family="Arial, Helvetica, sans-serif" font-size="24" font-weight="900">NETFLIX</text>
  <foreignObject x="35" y="324" width="230" height="64">
    <div xmlns="http://www.w3.org/1999/xhtml" style="height:64px;display:flex;align-items:center;justify-content:center;text-align:center;color:#fff;font-family:Arial,Helvetica,sans-serif;font-size:20px;font-weight:900;line-height:1.05;overflow:hidden;">{$title}</div>
  </foreignObject>
  <text x="150" y="410" text-anchor="middle" fill="#D4D4D8" font-family="Arial, Helvetica, sans-serif" font-size="12" font-weight="700">{$genre} | {$year}</text>
</svg>
SVG;

        return 'data:image/svg+xml;charset=UTF-8,' . rawurlencode($svg);
    }

    public function averageRating()
    {
        return $this->ratings()->avg('rating') ?? 0;
    }
}
