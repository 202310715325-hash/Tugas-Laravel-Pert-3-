<?php

namespace App\Models;

class Author
{
    private  $authors = [
        [
            'id' => 1,
            'name' => 'Tere Liye',
            'bio' => 'Penulis novel terkenal dari Indonesia.'
        ],
        [
            'id' => 2,
            'name' => 'Mark Manson',
            'bio' => 'Penulis buku pengembangan diri asal Amerika.'
        ],
        [
            'id' => 3,
            'name' => 'Masashi Kishimoto',
            'bio' => 'Kreator manga Naruto.'
        ],
        [
            'id' => 4,
            'name' => 'Dee Lestari',
            'bio' => 'Penulis seri Supernova.'
        ],
        [
            'id' => 5,
            'name' => 'Agatha Christie',
            'bio' => 'Ratu cerita detektif dunia.'
        ]
    ];
         public function getAuthors() {
        return $this->authors;
    }
}