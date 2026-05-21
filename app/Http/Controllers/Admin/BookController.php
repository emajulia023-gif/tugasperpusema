<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Category;
use App\Models\Borrow; // ditambahkan untuk cek peminjaman langsung jika relasi loans tidak ada
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class BookController extends Controller
{
    private function validationRules(bool $coverRequired = false): array
    {
        return [
            'category_id'    => 'required|exists:categories,id',
            'title'          => 'required|string|max:255',
            'author'         => 'required|string|max:255',
            'publisher'      => 'required|string|max:255',
            'published_year' => 'nullable|integer|min:1900|max:' . (date('Y') + 5),
            'stock'          => 'required|integer|min:0',
            'summary'        => 'nullable|string',
            'status'         => 'required|in:available,borrowed,damaged,missing',
            'cover'          => ($coverRequired ? 'required' : 'nullable')
                                . '|image|mimes:jpg,jpeg,png,webp|max:2048',
        ];
    }

    public function index(): View
    {
        return view('admin.books', [
            'books'      => Book::with('category')->latest()->paginate(20),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.books-create', [
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->validationRules(false)); // cover tidak wajib

        if ($request->hasFile('cover')) {
            $data['cover'] = $request->file('cover')->store('covers', 'public');
        }

        Book::create($data);

        return redirect()->route('admin.books')
            ->with('success', 'Buku berhasil ditambahkan.');
    }

    public function edit(Book $book): View
    {
        return view('admin.books-edit', [
            'book'       => $book,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Book $book): RedirectResponse
    {
        $data = $request->validate($this->validationRules(false));

        if ($request->hasFile('cover')) {
            $this->deleteCover($book);
            $data['cover'] = $request->file('cover')->store('covers', 'public');
        }

        if ($request->boolean('remove_cover') && $book->cover) {
            $this->deleteCover($book);
            $data['cover'] = null;
        }

        $book->update($data);

        return redirect()->route('admin.books')
            ->with('success', 'Buku berhasil diupdate.');
    }

    public function destroy(Book $book): RedirectResponse
    {
        // Cek apakah buku sedang dipinjam (status menunggu/dipinjam) menggunakan model Borrow
        $isBorrowed = Borrow::where('book_id', $book->id)
            ->whereIn('status', ['menunggu', 'dipinjam'])
            ->exists();

        if ($isBorrowed) {
            return redirect()->route('admin.books')
                ->with('error', 'Buku tidak bisa dihapus karena sedang dipinjam.');
        }

        $this->deleteCover($book);
        $book->delete();

        return redirect()->route('admin.books')
            ->with('success', 'Buku berhasil dihapus.');
    }

    private function deleteCover(Book $book): void
    {
        if ($book->cover && Storage::disk('public')->exists($book->cover)) {
            Storage::disk('public')->delete($book->cover);
        }
    }
}