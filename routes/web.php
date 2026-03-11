<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;

// Route::resource otomatis membuat
// semua route CRUD untuk buku
// GET	/books	index
// GET	/books/create	create
// POST	/books	store
// GET	/books/{id}	show
// GET	/books/{id}/edit	edit
// PUT	/books/{id}	update
// DELETE	/books/{id}	destroy
Route::resource('books', BookController::class);
// halaman home
Route::get('/', function () {
    return view('home');
});
