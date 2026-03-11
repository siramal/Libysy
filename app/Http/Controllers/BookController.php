<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;

class BookController extends Controller
{

    /**
     * INDEX
     * Menampilkan semua data buku
     */
    public function index(Request $request)
    {
        // mengambil input dari form
        $search = $request->search;
        $year = $request->year;
        $sort = $request->sort;
        // query buku
        $books = Book::query();
        // fitur search
        if ($search) {
            $books->where(function ($q) use ($search) {
                $q->where('title', 'like', "%$search%")
                    ->orWhere('author', 'like', "%$search%")
                    ->orWhere('publisher', 'like', "%$search%");
            });
        }
        // filter tahun
        if ($year) {
            $books->where('year', $year);
        }
        // filter
        switch ($sort) {
            case 'title_asc':
                $books->orderBy('title', 'asc');
                break;
            case 'title_desc':
                $books->orderBy('title', 'desc');
                break;
            case 'year_desc':
                $books->orderBy('year', 'desc');
                break;
            default:
                $books->latest();
                break;
        }
        // pagination
        $books = $books->paginate(5)->withQueryString();
        // ambil daftar tahun unik
        $years = Book::select('year')
            ->distinct()
            ->orderBy('year', 'desc')
            ->pluck('year');
        return view('books.index', compact('books', 'years', 'search', 'year', 'sort'));
    }
    //   menyimpan data buku baru ke database
    public function store(Request $request)
    {
        // memastikan data yang diinput valid
        $request->validate([
            'title' => 'required',
            'author' => 'required',
            'year' => 'required|numeric',
            'publisher' => 'required'
        ], [

            // pesan error
            'title.required' => 'Judul buku wajib diisi',
            'author.required' => 'Penulis wajib diisi',
            'year.required' => 'Tahun wajib diisi',
            'year.numeric' => 'Tahun harus berupa angka',
            'publisher.required' => 'Publisher wajib diisi'
        ]);
        // menyimpan data buku ke database
        Book::create([
            'title' => $request->title,
            'author' => $request->author,
            'year' => $request->year,
            'publisher' => $request->publisher,
            'description' => $request->description
        ]);
        // kembali ke halaman sebelumnya
        // dengan flash message
        return redirect()->back()->with('success', 'Buku berhasil ditambahkan');
    }
    // menampilkan data buku berdasarkan id
    public function show($id)
    {
        // mencari buku berdasarkan id
        $book = Book::findOrFail($id);
        // mengirim data buku dalam bentuk JSON
        // agar bisa dibaca oleh Javascript modal
        return response()->json($book);
    }
    // mengupdate data buku berdasarkan id
    public function update(Request $request, $id)
    {
        // validasi input
        $request->validate([

            'title' => 'required',
            'author' => 'required',
            'year' => 'required|numeric',
            'publisher' => 'required'
        ]);
        // mencari buku berdasarkan id
        $book = Book::findOrFail($id);
        // update data buku
        $book->update([
            'title' => $request->title,
            'author' => $request->author,
            'year' => $request->year,
            'publisher' => $request->publisher,
            'description' => $request->description
        ]);
        // kembali dengan flash message
        return redirect()->back()->with('success', 'Buku berhasil diupdate');
    }
    // menghapus data buku berdasarkan id
    public function destroy($id)
    {
        // menghapus data buku
        Book::destroy($id);
        // kembali dengan pesan sukses
        return redirect()->back()->with('success', 'Buku berhasil dihapus');
    }
}