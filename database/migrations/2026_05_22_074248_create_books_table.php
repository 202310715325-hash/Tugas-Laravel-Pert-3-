<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable(); // nullable agar deskripsi buku boleh kosong
            $table->integer('price');
            $table->string('cover_photo')->nullable(); // Disesuaikan menjadi cover_photo sesuai Book.php
            
            // Kolom Foreign Key untuk relasi ke tabel genres dan authors
            $table->unsignedBigInteger('genre_id');
            $table->unsignedBigInteger('author_id');
            
            $table->timestamps();

            // Deklarasi Relasi Antar Tabel
            $table->foreign('genre_id')->references('id')->on('genres')->onDelete('cascade');
            $table->foreign('author_id')->references('id')->on('authors')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};