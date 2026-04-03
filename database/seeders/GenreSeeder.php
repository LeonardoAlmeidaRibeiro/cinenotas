<?php

namespace Database\Seeders;

use App\Models\Genre;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class GenreSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Genre::create(['name' => 'Ação']);
        Genre::create(['name' => 'Comédia']);
        Genre::create(['name' => 'Drama']);
        Genre::create(['name' => 'Terror']);
        Genre::create(['name' => 'Romance']);
        Genre::create(['name' => 'Ficção ']);
    }
}
