<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrow;
use App\Models\Category;
use App\Models\Review;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\Controller;

class AdminController extends Controller
{
    protected function authorizeAdmin()
    {
        if (! Auth::check() || Auth::user()->role !== 'admin') {
            abort(403);
        }
    }

    public function dashboard()
    {
        $this->authorizeAdmin();

        $data = [
            'totalBooks'      => Book::count(),
            'totalUsers'      => User::where('role', 'user')->count(),
            'totalStaff'      => User::where('role', 'petugas')->count(),
            'totalBorrow'     => Borrow::count(),
            'pendingBorrows'  => Borrow::with(['user', 'book'])
                                    ->where('status', 'menunggu')
                                    ->orderByDesc('created_at')
                                    ->get(),
        ];

        return view('admin.dashboard', $data);
    }

    public function categories()
    {
        $this->authorizeAdmin();
        return view('admin.categories', [
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function storeCategory(Request $request)
    {
        $this->authorizeAdmin();
        $request->validate(['name' => 'required']);
        Category::create($request->only('name', 'description'));
        return back()->with('success', 'Kategori berhasil disimpan');
    }

    public function destroyCategory(Category $category)
    {
        $this->authorizeAdmin();
        $category->delete();
        return back()->with('success', 'Kategori berhasil dihapus');
    }

    public function books()
    {
        $this->authorizeAdmin();
        return view('admin.books', [
            'books'      => Book::with('category')->orderByDesc('created_at')->get(),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function storeBook(Request $request)
    {
        $this->authorizeAdmin();
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title'       => 'required',
            'author'      => 'required',
            'publisher'   => 'required',
            'stock'       => 'required|integer|min:0',
            'cover'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = $request->only([
            'category_id', 'title', 'author', 'publisher',
            'published_year', 'stock', 'summary', 'status',
        ]);

        if ($request->hasFile('cover')) {
            $data['cover'] = $request->file('cover')->store('covers', 'public');
        }

        Book::create($data);
        return back()->with('success', 'Data buku berhasil ditambahkan');
    }

    public function editBook(Book $book)
    {
        $this->authorizeAdmin();
        return view('admin.books-edit', [
            'book'       => $book,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function updateBook(Request $request, Book $book)
    {
        $this->authorizeAdmin();
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title'       => 'required',
            'author'      => 'required',
            'publisher'   => 'required',
            'stock'       => 'required|integer|min:0',
            'cover'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = $request->only([
            'category_id', 'title', 'author', 'publisher',
            'published_year', 'stock', 'summary', 'status',
        ]);

        if ($request->hasFile('cover')) {
            if ($book->cover) {
                Storage::disk('public')->delete($book->cover);
            }
            $data['cover'] = $request->file('cover')->store('covers', 'public');
        }

        $book->update($data);
        return redirect()->route('admin.books')->with('success', 'Buku berhasil diupdate');
    }

    public function destroyBook(Book $book)
    {
        $this->authorizeAdmin();
        if ($book->cover) {
            Storage::disk('public')->delete($book->cover);
        }
        $book->delete();
        return back()->with('success', 'Buku berhasil dihapus');
    }

    public function staff()
    {
        $this->authorizeAdmin();

        $staff = User::where('role', 'petugas')->get();

        // Today's transactions
        $today = now()->toDateString();
        $transactions = Borrow::with(['user', 'book'])
            ->whereDate('borrowed_at', $today)
            ->orderByDesc('borrowed_at')
            ->get();

        $totalTransaksi = $transactions->count();
        $totalDipinjam = Borrow::where('status', 'dipinjam')->count();
        $totalKembali = Borrow::whereDate('returned_at', $today)->count();
        $totalTerlambat = Borrow::where('status', 'terlambat')->count();

        return view('admin.staff', compact('staff', 'transactions', 'totalTransaksi', 'totalDipinjam', 'totalKembali', 'totalTerlambat'));
    }

    public function users()
    {
        $this->authorizeAdmin();
        return view('admin.users', [
            'users' => User::where('role', 'user')->get(),
        ]);
    }

    public function borrows()
    {
        $this->authorizeAdmin();
        return view('admin.borrows', [
            'borrows'        => Borrow::with(['user', 'book'])->orderByDesc('created_at')->get(),
            'pendingBorrows' => Borrow::with(['user', 'book'])->where('status', 'menunggu')->count(),
            'pendingReturns' => Borrow::with(['user', 'book'])->where('status', 'menunggu_kembali')->count(),
        ]);
    }

    public function approveBorrow(Borrow $borrow)
    {
        $this->authorizeAdmin();

        if ($borrow->status !== 'menunggu') {
            return back()->withErrors(['status' => 'Peminjaman ini sudah diproses.']);
        }

        if ($borrow->book->stock < 1) {
            return back()->withErrors(['stock' => 'Stok buku tidak mencukupi.']);
        }

        $borrow->update(['status' => 'dipinjam']);
        $borrow->book->decrement('stock');

        return back()->with('success', 'Peminjaman berhasil disetujui.');
    }

    public function rejectBorrow(Borrow $borrow)
    {
        $this->authorizeAdmin();

        if ($borrow->status !== 'menunggu') {
            return back()->withErrors(['status' => 'Peminjaman ini sudah diproses.']);
        }

        $borrow->update(['status' => 'ditolak']);

        return back()->with('success', 'Peminjaman berhasil ditolak.');
    }

    public function confirmReturn(Borrow $borrow)
    {
        $this->authorizeAdmin();

        if ($borrow->status !== 'menunggu_kembali') {
            return back()->withErrors(['status' => 'Pengembalian ini sudah diproses.']);
        }

        $borrow->update([
            'status'      => 'dikembalikan',
            'returned_at' => now()->toDateString(),
        ]);
        $borrow->book->increment('stock');

        return back()->with('success', 'Pengembalian buku berhasil dikonfirmasi.');
    }

    public function reviews()
    {
        $this->authorizeAdmin();
        return view('admin.reviews', [
            'reviews' => Review::with(['user', 'book'])->orderByDesc('created_at')->get(),
        ]);
    }

    public function reportBooks()
    {
        $this->authorizeAdmin();
        return view('admin.reports.books', ['books' => Book::with('category')->get()]);
    }

    public function reportUsers()
    {
        $this->authorizeAdmin();
        return view('admin.reports.users', ['users' => User::where('role', 'user')->get()]);
    }

    public function reportBorrows(\Illuminate\Http\Request $request)
    {
        $this->authorizeAdmin();

        $borrows = Borrow::with(['user', 'book'])->orderByDesc('borrowed_at')->get();

        $totalBorrows = Borrow::count();
        $totalActive = Borrow::whereNull('returned_at')->orWhere('status', 'dipinjam')->count();
        $totalReturned = Borrow::whereNotNull('returned_at')->count();
        $totalLate = Borrow::whereNotNull('returned_at')
            ->whereColumn('returned_at', '>', 'return_date')
            ->count();

        // Sum fine if column exists
        $totalFine = 0;
        try {
            $totalFine = (int) Borrow::sum('fine');
        } catch (\Exception $e) {
            $totalFine = 0;
        }

        // Pick borrow to show in nota: from query param `borrow_id` or first one
        $noteBorrow = null;
        if ($request->query('borrow_id')) {
            $noteBorrow = Borrow::with(['user', 'book'])->find($request->query('borrow_id'));
        }
        if (! $noteBorrow) {
            $noteBorrow = $borrows->first();
        }

        return view('admin.reports.borrows', compact(
            'borrows', 'totalBorrows', 'totalActive', 'totalReturned', 'totalLate', 'totalFine', 'noteBorrow'
        ));
    }

    public function reportStaff()
    {
        $this->authorizeAdmin();

        $staff = User::where('role', 'petugas')->get();
        $totalStaff = $staff->count();

        return view('admin.reports.staff', compact('staff', 'totalStaff'));
    }
}