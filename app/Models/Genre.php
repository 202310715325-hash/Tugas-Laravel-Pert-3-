<?php

namespace App\Models;

class Genre
{
    private  $genres = [
        [
            'id' => 1,
            'name' => 'Fiksi',
            'description' => 'Buku yang berisi cerita rekaan atau khayalan.'
        ],
        [
            'id' => 2,
            'name' => 'Self Improvement',
            'description' => 'Buku yang membantu pengembangan diri.'
        ],
        [
            'id' => 3,
            'name' => 'Manga',
            'description' => 'Komik yang berasal dari Jepang.'
        ],
        [
            'id' => 4,
            'name' => 'Horor',
            'description' => 'Cerita yang memicu rasa takut.'
        ],
        [
            'id' => 5,
            'name' => 'Sejarah',
            'description' => 'Buku yang membahas peristiwa masa lalu.'
        ]
    ];

    public function getGenres() {
        return $this->genres;
    }
}