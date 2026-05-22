<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Genre extends Model
{
    use HasFactory;

    // Tambahkan 'description' ke dalam array fillable
    protected $fillable = ['name', 'description']; 
}