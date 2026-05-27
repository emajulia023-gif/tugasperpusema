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
            'books'    => \App\Models\Book::count(),
            'borrowed' => \App\Models\Borrow::where('status', 'dipinjam')->count(),
            'returned' => \App\Models\Borrow::where('status', 'dikembalikan')->count(),
            'users'    => \App\Models\User::where('role', 'user')->count(),
        ]);
    }

    public function book()
    {
        $this->authorizePetugas();

        $books = \App\Models\Book::with('category')->latest()->get();

        return view('petugas.books', compact('books'));
    }

    public function borrows()
    {
        $this->authorizePetugas();

        $borrows = \App\Models\Borrow::with(['user', 'book'])->latest()->get();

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

        $books = Book::with('category')->orderBy('title')->get();

        return view('petugas.reports.books', compact('books'));
    }

    public function confirmReturn(Borrow $borrow)
    {
        $this->authorizePetugas();

        if ($borrow->status !== 'menunggu_kembali') {
            return back()->with('error', 'Pengembalian ini sudah diproses.');
        }

        $borrow->update([
            'status'      => 'dikembalikan',
            'returned_at' => now()->toDateString(),
        ]);

        if ($borrow->book) {
            $borrow->book->increment('stock');
        }

        return back()->with('success', 'Pengembalian buku berhasil dikonfirmasi.');
    }

    public function reportBorrows(\Illuminate\Http\Request $request)
    {
        $this->authorizePetugas();

        $borrows = Borrow::with(['user', 'book'])->orderByDesc('borrowed_at')->get();

        $totalBorrows = Borrow::count();
        $totalActive = Borrow::whereNull('returned_at')->orWhere('status', 'dipinjam')->count();
        $totalReturned = Borrow::whereNotNull('returned_at')->count();
        $totalLate = Borrow::whereNotNull('returned_at')
            ->whereColumn('returned_at', '>', 'return_date')
            ->count();

        $totalFine = 0;
        try {
            $totalFine = (int) Borrow::sum('fine');
        } catch (\Exception $e) {
            $totalFine = 0;
        }

        // pick borrow to show in nota
        $noteBorrow = null;
        if ($request->query('borrow_id')) {
            $noteBorrow = Borrow::with(['user', 'book'])->find($request->query('borrow_id'));
        }
        if (! $noteBorrow) {
            $noteBorrow = $borrows->first();
        }

        return view('petugas.reports.borrows', compact(
            'borrows', 'totalBorrows', 'totalActive', 'totalReturned', 'totalLate', 'totalFine', 'noteBorrow'
        ));
    }
}