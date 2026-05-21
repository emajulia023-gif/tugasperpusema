<?php

namespace App\Http\Controllers;

use App\Models\Borrow;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function notaPeminjaman()
    {
        $user = Auth::user();
        
        // Peminjaman aktif (belum dikembalikan)
        $activeBorrows = Borrow::with('book')
            ->where('user_id', $user->id)
            ->whereNull('returned_at')
            ->get();
        
        // Riwayat pengembalian
        $returnedBorrows = Borrow::with('book')
            ->where('user_id', $user->id)
            ->whereNotNull('returned_at')
            ->get();
        
        // Statistik
        $totalBorrows = Borrow::where('user_id', $user->id)->count();
        $totalActive = $activeBorrows->count();
        $totalReturned = $returnedBorrows->count();
        $totalLate = Borrow::where('user_id', $user->id)
            ->where('returned_at', '>', 'due_date')
            ->count();
        $totalFine = Borrow::where('user_id', $user->id)->sum('fine');
        
        return view('user.nota-peminjaman', compact(
            'user', 'activeBorrows', 'returnedBorrows',
            'totalBorrows', 'totalActive', 'totalReturned', 'totalLate', 'totalFine'
        ));
    }
}