<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    public function catalog(Request $request)
    {
        $query = Book::with('category')->where('status', 'available');

        if ($request->filled('search')) {
            $search = '%' . $request->search . '%';
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', $search)
                  ->orWhere('author', 'like', $search);
            });
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        $books = $query->latest()->paginate(12);
        $categories = Category::orderBy('name')->get();

        return view('books.catalog', compact('books', 'categories'));
    }

    public function index()
    {
        $books = Book::with('category')->latest()->get();
        $categories = Category::orderBy('name')->get();
        return view('admin.books', compact('books', 'categories'));
    }

    public function store(Request $request)
    {
        // 1. Validasi Input
        $validatedData = $request->validate([
            'category_id'    => 'required|exists:categories,id',
            'title'          => 'required|string|max:255',
            'author'         => 'required|string|max:255',
            'publisher'      => 'required|string|max:255',
            'published_year' => 'nullable|integer|min:1000|max:' . date('Y'),
            'stock'          => 'required|integer|min:0',
            'status'         => 'nullable|string|in:available,unavailable',
            'summary'        => 'nullable|string|max:600',
            'cover'          => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        // Default status jika tidak diisi
        if (empty($validatedData['status'])) {
            $validatedData['status'] = 'available';
        }

        // 2. Logika Upload Cover
        if ($request->hasFile('cover')) {
            // Menyimpan di storage/app/public/books
            $path = $request->file('cover')->store('books', 'public');
            $validatedData['cover'] = $path;
        }

        // 3. Simpan ke Database
        Book::create($validatedData);

        return redirect()->route('admin.books.index')
                         ->with('success', 'Buku berhasil ditambahkan ke koleksi!');
    }

    public function destroy(Book $book)
    {
        // Hapus file cover dari storage jika ada sebelum data dihapus
        if ($book->cover && Storage::disk('public')->exists($book->cover)) {
            Storage::disk('public')->delete($book->cover);
        }

        $book->delete();

        return redirect()->route('admin.books.index')
                         ->with('success', 'Buku berhasil dihapus!');
    }
}