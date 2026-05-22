<?php

namespace App\Http\Controllers;

use App\Models\Author;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AuthorController extends Controller
{
    public function index()
    {
        $authors = Author::all();
        return response()->json([
            "success" => true,
            "message" => "Get all authors",
            "data" => $authors
        ], 200);
    }

    public function store(Request $request)
    {
        // 1. Validasi input dari Postman
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:100',
            'bio' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                "success" => false,
                "message" => "Validation error",
                "data" => $validator->errors()
            ], 422);
        }

        // 2. Simpan data ke database
        $author = Author::create([
            'name' => $request->name,
            'bio' => $request->bio
        ]);

        // 3. Respon sukses
        return response()->json([
            "success" => true,
            "message" => "Author added successfully",
            "data" => $author
        ], 201);
    }
}