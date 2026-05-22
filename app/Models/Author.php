<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

// WAJIB menggunakan 'extends Model' agar terhubung ke database MySQL
class Author extends Model
{
    use HasFactory;

    // Mengizinkan kolom name dan bio diisi dari Postman ke database
    protected $fillable = ['name', 'bio']; 
}