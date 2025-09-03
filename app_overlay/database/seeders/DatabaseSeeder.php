<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Track;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Seed top 5 sample tracks (titles are placeholders)
        $tracks = [
            ['title' => 'Pagode em Brasília', 'youtube_url' => 'https://www.youtube.com/watch?v=dummy1', 'plays' => 1000],
            ['title' => 'Carreiro e Carreirinho', 'youtube_url' => 'https://www.youtube.com/watch?v=dummy2', 'plays' => 900],
            ['title' => 'Rio de Lágrimas', 'youtube_url' => 'https://www.youtube.com/watch?v=dummy3', 'plays' => 800],
            ['title' => 'Boiadeiro Errante', 'youtube_url' => 'https://www.youtube.com/watch?v=dummy4', 'plays' => 700],
            ['title' => 'Chico Mineiro', 'youtube_url' => 'https://www.youtube.com/watch?v=dummy5', 'plays' => 600],
        ];
        foreach ($tracks as $t) {
            Track::firstOrCreate(['title' => $t['title']], $t);
        }

        // Create admin user
        $this->call(AdminUserSeeder::class);
    }
}
