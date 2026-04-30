<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    private $books = [
        [
            'title' => 'pulang', 
            'description' => 'petualangan seorang pemuda yang kembali ke desa kelahiranya.',
            'price' => 40000,
            'stock' => 15,
            'cover_photo' => 'pulang.jpg',
            'genre_id' => 1,
            'author_id'=> 1,
        ],
        [
            'title' => 'Sebuah seni untuk bersikap bodo amat', 
            'description' => 'Buku yang membahas tentang tentang kehidupan dan filosofi seseorang.',
            'price' => 25000,
            'stock' => 5,
            'cover_photo' => 'sebuah seni.jpg',
            'genre_id' => 2,
            'author_id'=> 2,
        ],
         [
            'title' => 'Naruto', 
            'description' => 'Buku yang menceritakan petualangan seorang ninja muda.',
            'price' => 30000,
            'stock' => 55,
            'cover_photo' => 'naruto.jpg',
            'genre_id' => 3,
            'author_id'=> 3,
        ],
         [
            'title' => 'Home Sweet Loan', 
            'description' => 'Buku yang membahas tentang perjuangan mencari tempat yang benar-benar bisa disebut "rumah" di tengah himpitan ekonomi dan ego keluarga..',
            'price' => 50000,
            'stock' => 45,
            'cover_photo' => 'home_sweet_loan.jpg',
            'genre_id' => 4,
            'author_id'=> 4,
        ],
         [
            'title' => 'Laut Bercerita', 
            'description' => 'Buku yang membahas tentang Sebuah pengingat tentang kekejaman masa lalu yang belum tuntas, dikemas dengan bahasa yang puitis namun menyayat hati.',
            'price' => 25000,
            'stock' => 5,
            'cover_photo' => 'laut_bercerita.jpg',
            'genre_id' => 5,
            'author_id'=> 5,
        ],
    ];

    public function getBooks() {
        return $this->books;
    }

    }

