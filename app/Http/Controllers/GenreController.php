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

    public function show($id){
        $genre = Genre::find($id);

        if (!$genre) {
            return response()->json([
                "success" => false,
                "message" => "Resource not found"
            ], 404);
        }

        return response()->json([
            "success" => true,
            "message" => "Get Detail Resource ",
            "data" => $genre
        ], 200);
    }

    public function update(Request $request, string $id) {
        // 1. mencari data
        $genre = Genre::find($id);

        if (!$genre) {
            return response()->json([
                'success' => false,
                'message' => 'Resource not found'
            ], 404);
        }        

        // 2. validator
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:50',
            'description' => 'required|string'
        ]);

        if($validator->fails()){
            return response()->json([
                "success" => false,
                "message" => "Validation error",
                "data" => $validator->errors()
            ], 422);
        }           

        // 3. siapkan data yang ingin diupdate
        $data = [
            "name" => $request->name,
            "description" => $request->description
        ];
        
        // 4. update data baru ke database
        $genre->update($data);

        return response()->json([
            "success" => true,
            "message" => "resource updated successfully",
            "data" => $genre
        ], 200);
    }

    public function destroy($id){
        $genre = Genre::find($id);

        if (!$genre) {
            return response()->json([
                "success" => false,
                "message" => "Resource not found"
            ], 404);
        }

        $genre->delete();

        return response()->json([
            "success" => true,
            "message" => "Resource deleted successfully"
        ], 200);
    }
}