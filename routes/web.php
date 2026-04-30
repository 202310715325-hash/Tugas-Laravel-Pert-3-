<?php

use App\Http\Controllers\BookController;
use App\Http\Controllers\genreController;
use App\Http\Controllers\AuthorController;
use App\Models\Book;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/books', [BookController::class, 'index']);
Route::get('/genres',[genreController::class, 'index']);
Route::get('/authors', [AuthorController::class, 'index']);