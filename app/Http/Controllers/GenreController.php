<?php

namespace App\Http\Controllers;

use App\Models\Genre; 
use Illuminate\Http\Request;

class GenreController extends Controller
{
    public function index() {
        // Ini akan memanggil fungsi di Model tadi
        $genres = Genre::all(); 

        return view('genres', ['genres' => $genres]);
    }
}