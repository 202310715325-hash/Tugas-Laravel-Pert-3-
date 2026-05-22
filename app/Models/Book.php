<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $table = 'books';
    protected $fillable = [
        'title', 'description', 'price', 'cover_photo', 'genre_id', 'author_id'
        ];

    public function getBooks()
    {
        return self::all();
    }
}
    