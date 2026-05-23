<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrow;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Routing\Controller;

class BorrowController extends Controller
{
    public function history()
    {
        $borrows = Borrow::with('book')
            ->where('user_id', Auth::id())
            ->orderByDesc('borrowed_at')
            ->get();

        return view('user.borrows', compact('borrows'));
    }

    // app/Http/Controllers/BorrowController.php

public function create($bookId)
{
    $book = Book::findOrFail($bookId); // ambil data buku berdasarkan ID
    return view('user.borrow-create', compact('book'));
}

    public function store(Request $request, Book $book)
    {
        $request->validate([
            'return_date' => 'required|date|after:today',
        ]);

        if ($book->stock < 1) {
            return back()->withErrors(['stock' => 'Stok buku tidak mencukupi']);
        }

        $existing = Borrow::where('user_id', Auth::id())
                          ->where('book_id', $book->id)
                          ->whereIn('status', ['menunggu', 'dipinjam', 'menunggu_kembali'])
                          ->first();

        if ($existing) {
            return back()->withErrors(['borrow' => 'Kamu sudah meminjam atau mengajukan buku ini.']);
        }

        Borrow::create([
            'user_id'     => Auth::id(),
            'book_id'     => $book->id,
            'borrowed_at' => now()->toDateString(),
            'return_date' => $request->return_date,
            'status'      => 'menunggu',
        ]);

        return redirect()->route('user.borrows')
            ->with('success', 'Permintaan peminjaman berhasil diajukan, menunggu verifikasi admin.');
    }

    public function return(Borrow $borrow)
    {
        if ($borrow->user_id !== Auth::id()) {
            abort(403);
        }

        $borrow->update([
            'status'      => 'menunggu_kembali',
            'returned_at' => now()->toDateString(),
        ]);

        return back()->with('success', 'Pengajuan pengembalian berhasil! Menunggu konfirmasi admin.');
    }

    public function print(Borrow $borrow)
    {
        if ($borrow->user_id !== Auth::id()) {
            abort(403);
        }

        return view('user.borrow-print', compact('borrow'));
    }

    public function printReturn(Borrow $borrow)
    {
        if ($borrow->user_id !== Auth::id()) {
            abort(403);
        }

        return view('user.borrow-print', compact('borrow'));
    }
}