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
        Genre::create([
            'name' => 'Action',
            'description' => 'Genre yang menekankan pada aksi, pertempuran dan kecepatan.'
        ]);

        Genre::create([
            'name' => 'Romance',
            'description' => 'Genre yang menekankan pada hubungan romantis dan cinta.'
        ]);

         Genre::create([
            'name' => 'Fantasy',
            'description' => 'Genre yang mengeksplorasi dunia imajinasi dan keajaiban.'
        ]);
         Genre::create([
            'name' => 'Manga',
            'description' => 'Komik yang berasal dari Jepang.'
        ]);
        Genre::create([
            'name' => 'Sejarah',
            'description' => 'Membahas peristiwa masa lalu.'
        ]);
    }

}
