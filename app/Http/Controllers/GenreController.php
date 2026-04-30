<?php

namespace App\Http\Controllers;

use App\Models\Genre; // Jangan lupa import Model Genre
use Illuminate\Http\Request;

class genreController extends Controller
{
    public function index() {
        $dataGenre = new Genre();
        $genres = $dataGenre->getGenres();
        return view('genres', ['genres' => $genres]);
    }
}

 