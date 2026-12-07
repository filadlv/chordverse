<?php

namespace Database\Seeders;

use App\Models\Genre;
use App\Models\Song;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $genres = [
            ['name' => 'Pop', 'is_featured' => true],
            ['name' => 'Rock', 'is_featured' => true],
            ['name' => 'K-Pop', 'is_featured' => true],
            ['name' => 'Indie', 'is_featured' => true],
            ['name' => 'Jazz', 'is_featured' => false],
            ['name' => 'R&B', 'is_featured' => false],
            ['name' => 'Dangdut', 'is_featured' => false],
            ['name' => 'Reggae', 'is_featured' => false],
        ];

        foreach ($genres as $item) {
            Genre::updateOrCreate(
                ['slug' => Str::slug($item['name'])],
                ['name' => $item['name'], 'is_featured' => $item['is_featured']]
            );
        }

        User::updateOrCreate(
            ['email' => 'admin@chordverse.test'],
            [
                'name' => 'Admin ChordVerse',
                'username' => 'admin',
                'password' => Hash::make('Admin12345!'),
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'user@chordverse.test'],
            [
                'name' => 'Demo User',
                'username' => 'demouser',
                'password' => Hash::make('User12345!'),
                'role' => 'user',
            ]
        );

        // Hapus lagu contoh dari seeder versi sebelumnya agar tidak tampil ganda.
        Song::whereIn('title', [
            'Contoh Lagu Pop',
            'Contoh Lagu Rock',
            'Contoh Lagu K-Pop',
            'Rasa Sayange',
            'Down by the Riverside',
            'Arirang',
            'Apuse',
            'Swing Low, Sweet Chariot',
            "Nobody Knows the Trouble I've Seen",
            'Jali-Jali',
            'Sloop John B',
        ])->delete();

        $this->call(SongSeeder::class);
    }
}
