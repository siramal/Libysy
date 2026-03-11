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
       // Schema::create untuk membuat tabel baru di database
    Schema::create('books', function (Blueprint $table) {

        // id() membuat primary key auto increment
        $table->id();

        // untuk menyimpan judul buku
        $table->string('title');

        // untuk menyimpan nama penulis buku
        $table->string('author');

        // untuk menyimpan tahun terbit buku
        // tipe integer karena harus berupa angka
        $table->integer('year');

        // untuk menyimpan nama penerbit
        $table->string('publisher');

        // kolom deskripsi buku
        // tipenya text karena bisa sangat panjang
        // nullable artinya boleh kosong
        $table->text('description')->nullable();

        // timestamps otomatis membuat
        // created_at dan updated_at
        $table->timestamps();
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
