<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Music;

class MusicSeeder extends Seeder
{
    public function run(): void
    {
        $songs = [
            [
                'title' => 'Lofi Study Beat 1',
                'artist' => 'Lofi Chill',
                'url_audio' => 'https://example.com/music/lofi1.mp3',
                'duration' => 180,
            ],
            [
                'title' => 'Morning Focus',
                'artist' => 'Chill Vibes',
                'url_audio' => 'https://example.com/music/morning1.mp3',
                'duration' => 240,
            ],
            [
                'title' => 'Deep Work Music',
                'artist' => 'Study Beats',
                'url_audio' => 'https://example.com/music/deep1.mp3',
                'duration' => 300,
            ],
            [
                'title' => 'Relaxing Piano',
                'artist' => 'Piano Chill',
                'url_audio' => 'https://example.com/music/piano1.mp3',
                'duration' => 210,
            ],
            [
                'title' => 'Night Study',
                'artist' => 'Lofi Chill',
                'url_audio' => 'https://example.com/music/night1.mp3',
                'duration' => 270,
            ],
        ];

        foreach ($songs as $song) {
            Music::create($song);
        }
    }
}