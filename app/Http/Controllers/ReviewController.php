<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Routing\Controller;

class ReviewController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $reviews = Review::with(['user', 'book'])->latest()->paginate(10);
        return view('reviews.daftar-ulasan', compact('reviews'));
    }

    public function create()
    {
        $user = Auth::user();

        // Ambil hanya buku yang pernah dipinjam user ini dan sudah dikembalikan
        $borrowedBookIds = \App\Models\Borrow::where('user_id', $user->id)
            ->where('status', 'dikembalikan')
            ->pluck('book_id')
            ->unique();

        $books = Book::whereIn('id', $borrowedBookIds)->orderBy('title')->get();

        // Buku yang sudah diulas user ini
        $reviewedBookIds = \App\Models\Review::where('user_id', $user->id)->pluck('book_id');

        // Hapus buku yang sudah diulas dari pilihan
        $books = $books->whereNotIn('id', $reviewedBookIds);

        $selectedBookId = request('book_id');

        return view('reviews.tambah-ulasan', compact('books', 'selectedBookId'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'book_id' => 'required|exists:books,id',
            'rating'  => 'required|integer|min:1|max:5',
            'comment' => 'required|string|min:5',
        ]);

        // Pastikan user pernah meminjam dan sudah mengembalikan buku ini
        $hasBorrowed = \App\Models\Borrow::where('user_id', $user->id)
            ->where('book_id', $request->book_id)
            ->where('status', 'dikembalikan')
            ->exists();

        if (!$hasBorrowed) {
            return back()->withErrors(['book_id' => 'Kamu hanya bisa mengulas buku yang sudah pernah kamu pinjam dan kembalikan.']);
        }

        // Cegah ulasan duplikat
        $alreadyReviewed = \App\Models\Review::where('user_id', $user->id)
            ->where('book_id', $request->book_id)
            ->exists();

        if ($alreadyReviewed) {
            return back()->withErrors(['book_id' => 'Kamu sudah pernah mengulas buku ini.']);
        }

        Review::create([
            'book_id' => $request->book_id,
            'user_id' => $user->id,
            'rating'  => $request->rating,
            'comment' => $request->comment,
        ]);

        return redirect()->route('reviews.index')->with('success', 'Ulasan berhasil ditambahkan.');
    }

    public function show(Review $review)
    {
        return view('reviews.detail-ulasan', compact('review'));
    }

    public function edit(Review $review)
    {
        $books = Book::orderBy('title')->get();
        return view('reviews.edit-ulasan', compact('review', 'books'));
    }

    public function update(Request $request, Review $review)
    {
        $request->validate([
            'book_id' => 'required|exists:books,id',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|min:5',
        ]);

        $review->update([
            'book_id' => $request->book_id,
            'rating' => $request->rating,
            'comment' => $request->comment,
        ]);

        return redirect()->route('reviews.index')->with('success', 'Ulasan berhasil diperbarui.');
    }

    public function destroy(Review $review)
    {
        $review->delete();
        return redirect()->route('reviews.index')->with('success', 'Ulasan berhasil dihapus.');
    }

    public function flagForm(Review $review)
    {
        return view('reviews.detail-ulasan', compact('review'));
    }

    public function flagSubmit(Request $request, Review $review)
    {
        // Flag functionality placeholder — redirect back with info
        return redirect()->route('reviews.index')->with('success', 'Ulasan berhasil dilaporkan.');
    }
}