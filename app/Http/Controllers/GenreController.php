<?php

namespace App\Http\Controllers;

use App\Models\Genre;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class GenreController extends Controller
{
    public function index()
    {
        $genres = Genre::all();
        return response()->json([
            "success" => true,
            "message" => "Get all genres",
            "data" => $genres
        ], 200);
    }

    public function store(Request $request)
    {
        // 1. Validasi input (Menambahkan aturan untuk description)
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:50',
            'description' => 'required|string' 
        ]);

        if ($validator->fails()) {
            return response()->json([
                "success" => false,
                "message" => "Validation error",
                "data" => $validator->errors()
            ], 422);
        }

        // 2. Simpan data ke database (Menambahkan kolom description)
        $genre = Genre::create([
            'name' => $request->name,
            'description' => $request->description
        ]);

        // 3. Respon sukses
        return response()->json([
            "success" => true,
            "message" => "Genre added successfully",
            "data" => $genre
        ], 201);
    }
}