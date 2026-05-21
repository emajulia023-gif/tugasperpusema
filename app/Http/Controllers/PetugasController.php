<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrow;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Routing\Controller;

class PetugasController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | CEK AKSES PETUGAS
    |--------------------------------------------------------------------------
    */

    protected function authorizePetugas()
    {
        if (!Auth::check() || Auth::user()->role !== 'petugas') {

            abort(403, 'Akses ditolak');
        }
    }

    /*
    |--------------------------------------------------------------------------
    | DASHBOARD PETUGAS
    |--------------------------------------------------------------------------
    */

    public function dashboard()
    {
        $this->authorizePetugas();

        return view('petugas.dashboard', [

            // total buku
            'books' => Book::count(),

            // buku sedang dipinjam
            'borrowed' => Borrow::where('status', 'dipinjam')->count(),

            // buku sudah dikembalikan
            'returned' => Borrow::where('status', 'dikembalikan')->count(),

            // pending
            'pending' => Borrow::where('status', 'pending')->count(),

            // total user
            'users' => User::where('role', 'user')->count(),
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | DATA BUKU
    |--------------------------------------------------------------------------
    */

    public function book()
    {
        $this->authorizePetugas();

        $books = Book::with('category')
            ->latest()
            ->get();

        return view('petugas.book', compact('books'));
    }

    /*
    |--------------------------------------------------------------------------
    | DATA PEMINJAMAN
    |--------------------------------------------------------------------------
    */

    public function borrows()
    {
        $this->authorizePetugas();

        $borrows = Borrow::with(['user', 'book'])
            ->latest()
            ->get();

        return view('petugas.borrows', compact('borrows'));
    }

    /*
    |--------------------------------------------------------------------------
    | KEMBALIKAN BUKU
    |--------------------------------------------------------------------------
    */

    public function returnBook(Borrow $borrow)
    {
        $this->authorizePetugas();

        // cek apakah sudah dikembalikan
        if ($borrow->status == 'dikembalikan') {

            return back()->with(
                'error',
                'Buku sudah dikembalikan'
            );
        }

        // update status
        $borrow->update([

            'status' => 'dikembalikan',

            'returned_at' => now(),
        ]);

        // tambah stok buku
        if ($borrow->book) {

            $borrow->book->increment('stock');
        }

        return back()->with(
            'success',
            'Buku berhasil dikembalikan'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | LAPORAN DATA BUKU
    |--------------------------------------------------------------------------
    */

    public function reportBooks()
    {
        $this->authorizePetugas();

        $books = Book::with('category')
            ->orderBy('title')
            ->get();

        return view(
            'petugas.reports.books',
            compact('books')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | LAPORAN PEMINJAMAN
    |--------------------------------------------------------------------------
    */

    public function reportBorrows()
    {
        $this->authorizePetugas();

        $borrows = Borrow::with(['user', 'book'])
            ->latest()
            ->get();

        return view(
            'petugas.reports.borrows',
            compact('borrows')
        );
    }
}