<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class BookController extends Controller
{ 
    public function index() {
        $data = new Book();
        $books = $data->getBooks();
        
        return response()->json([
            "success" => true,
            "message" => "Get all resources", // Memperbaiki typo 'massages'
            "data" => $books
        ], 200);
    }

    public function store(Request $request) {
        // 1. validator 
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:100',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0', // Menambahkan validasi stock
            'cover_photo' => 'required|image|mimes:jpg,png,jpeg|max:2048',
            'genre_id' => 'required|exists:genres,id',
            'author_id' => 'required|exists:authors,id'
        ]);

        // 2. check validator error
        if ($validator->fails()){
            return response()->json([
                "success" => false,
                "message" => "Validation error",
                "data" => $validator->errors()
            ], 422);
        }

        // 3. upload image
        $image = $request->file('cover_photo');
        $image->store('books', 'public'); 

        // 4. insert data
        $Book = Book::create([
            "title" => $request->title,
            "description" => $request->description,
            "price" => $request->price,
            "stock" => $request->stock, // Menambahkan kolom stock agar tersimpan ke database
            "cover_photo" => $image->hashName(),
            "genre_id" => $request->genre_id,
            "author_id" => $request->author_id
        ]);

        // 5. response
        return response()->json([
            "success" => true,
            "message" => "resource added successfully",
            "data" => $Book
        ], 201);
    }
}