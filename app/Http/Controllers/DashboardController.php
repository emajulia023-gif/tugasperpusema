<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrow;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Routing\Controller;

class DashboardController extends Controller
{
    public function show(Request $request)
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        if ($user->role === 'petugas') {
            return redirect()->route('petugas.dashboard');
        }

        $latestBooks     = Book::latest()->take(5)->get();
        $recommendedBook = Book::inRandomOrder()->first();
        $latestReviews   = Review::with(['user', 'book'])->latest()->take(3)->get();
        $totalBooks      = Book::count();
        $totalFavorites  = 0;
        $activeBorrows   = Borrow::where('user_id', Auth::id())->where('status', 'dipinjam')->count();
        $avgRating       = Review::avg('rating') ?? 0;

        return view('dashboard', compact(
            'latestBooks',
            'recommendedBook',
            'latestReviews',
            'totalBooks',
            'totalFavorites',
            'activeBorrows',
            'avgRating'
        ));
    }
}