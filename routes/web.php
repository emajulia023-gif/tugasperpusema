<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\BorrowController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PetugasController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\Admin\BookController as AdminBookController;

/*
|--------------------------------------------------------------------------
| LANDING PAGE
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('user.landingpage');
});

/*
|--------------------------------------------------------------------------
| AUTH ROUTES
|--------------------------------------------------------------------------
*/

Route::get('/login', [AuthController::class, 'login'])
    ->name('login');

Route::post('/login', [AuthController::class, 'loginPost'])->name('login.post');

Route::get('/register', [AuthController::class, 'register'])
    ->name('register');

Route::post('/register', [AuthController::class, 'registerPost'])->name('register.post');

Route::get('/logout', [AuthController::class, 'logout'])
    ->name('logout');

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout.post');

// Dev login routes (only available in local environment)
Route::get('/dev-login-admin', function () {
    if (! app()->environment('local')) {
        abort(403);
    }
    $user = \App\Models\User::where('role', 'admin')->first();
    if (! $user) {
        abort(404, 'Admin user not found');
    }
    auth()->loginUsingId($user->id);
    return redirect()->route('admin.dashboard');
});

Route::get('/dev-login-petugas', function () {
    if (! app()->environment('local')) {
        abort(403);
    }
    $user = \App\Models\User::where('role', 'petugas')->first();
    if (! $user) {
        abort(404, 'Petugas user not found');
    }
    auth()->loginUsingId($user->id);
    return redirect()->route('petugas.dashboard');
});

/*
|--------------------------------------------------------------------------
| PROTECTED ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | USER DASHBOARD
    |--------------------------------------------------------------------------
    */

    Route::get('/dashboard', [DashboardController::class, 'show'])
        ->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | KATALOG BUKU
    |--------------------------------------------------------------------------
    */

    Route::get('/catalog', [BookController::class, 'catalog'])
        ->name('books.catalog');

    /*
    |--------------------------------------------------------------------------
    | PEMINJAMAN BUKU
    |--------------------------------------------------------------------------
    */

    Route::get('/borrow/{book}', [BorrowController::class, 'create'])
        ->name('books.borrow');

    Route::post('/borrow/{book}', [BorrowController::class, 'store'])
        ->name('books.borrow.store');

    /*
    |--------------------------------------------------------------------------
    | RIWAYAT PEMINJAMAN
    |--------------------------------------------------------------------------
    */

    Route::get('/borrows', [BorrowController::class, 'history'])
        ->name('user.borrows');

    Route::post('/borrows/{borrow}/return', [BorrowController::class, 'return'])
        ->name('borrows.return');

    Route::get('/borrows/{borrow}/print', [BorrowController::class, 'print'])
        ->name('borrows.print');

    Route::get('/borrows/{borrow}/print-return', [BorrowController::class, 'printReturn'])
        ->name('borrows.printReturn');

    /*
    |--------------------------------------------------------------------------
    | ULASAN
    |--------------------------------------------------------------------------
    */

    Route::resource('reviews', ReviewController::class);

    Route::get('/reviews/{review}/flag', [ReviewController::class, 'flagForm'])
        ->name('reviews.flag.form');

    Route::post('/reviews/{review}/flag', [ReviewController::class, 'flagSubmit'])
        ->name('reviews.flag.submit');

    /*
    |--------------------------------------------------------------------------
    | ADMIN ROUTES
    |--------------------------------------------------------------------------
    */

    Route::prefix('admin')->group(function () {
        // Admin dashboard
        Route::get('/dashboard', [AdminController::class, 'dashboard'])
            ->name('admin.dashboard');

        // Kategori
        Route::get('/categories', [AdminController::class, 'categories'])
            ->name('admin.categories');

        Route::post('/categories', [AdminController::class, 'storeCategory'])
            ->name('admin.categories.store');

        Route::delete('/categories/{category}', [AdminController::class, 'destroyCategory'])
            ->name('admin.categories.destroy');

        // Buku
        Route::get('/books', [AdminBookController::class, 'index'])
            ->name('admin.books');

        Route::get('/books/create', [AdminBookController::class, 'create'])
            ->name('admin.books.create');

        Route::post('/books', [AdminBookController::class, 'store'])
            ->name('admin.books.store');

        Route::get('/books/{book}/edit', [AdminBookController::class, 'edit'])
            ->name('admin.books.edit');

        Route::put('/books/{book}', [AdminBookController::class, 'update'])
            ->name('admin.books.update');

        Route::delete('/books/{book}', [AdminBookController::class, 'destroy'])
            ->name('admin.books.destroy');

        // Petugas
        Route::get('/staff', [AdminController::class, 'staff'])
            ->name('admin.staff');

        // User
        Route::get('/users', [AdminController::class, 'users'])
            ->name('admin.users');

        // Peminjaman
        Route::get('/borrows', [AdminController::class, 'borrows'])
            ->name('admin.borrows');

        Route::post('/borrows/{borrow}/approve', [AdminController::class, 'approveBorrow'])
            ->name('admin.borrows.approve');

        Route::post('/borrows/{borrow}/reject', [AdminController::class, 'rejectBorrow'])
            ->name('admin.borrows.reject');

        Route::post('/borrows/{borrow}/confirm-return', [AdminController::class, 'confirmReturn'])
            ->name('admin.borrows.confirmReturn');

        // Ulasan
        Route::get('/reviews', [AdminController::class, 'reviews'])
            ->name('admin.reviews');

        // Laporan
        Route::get('/reports/books', [AdminController::class, 'reportBooks'])
            ->name('admin.reports.books');

        Route::get('/reports/users', [AdminController::class, 'reportUsers'])
            ->name('admin.reports.users');

        Route::get('/reports/borrows', [AdminController::class, 'reportBorrows'])
            ->name('admin.reports.borrows');

        Route::get('/reports/staff', [AdminController::class, 'reportStaff'])
            ->name('admin.reports.staff');
    });

    /*
    |--------------------------------------------------------------------------
    | PETUGAS ROUTES
    |--------------------------------------------------------------------------
    */

    Route::prefix('petugas')->group(function () {

        Route::get('/dashboard', [PetugasController::class, 'dashboard'])
            ->name('petugas.dashboard');

        Route::get('/book', [PetugasController::class, 'book'])
            ->name('petugas.book');

        Route::get('/borrows', [PetugasController::class, 'borrows'])
            ->name('petugas.borrows');

        Route::post('/borrows/{borrow}/return', [PetugasController::class, 'returnBook'])
            ->name('petugas.borrows.return');

        Route::post('/borrows/{borrow}/confirm-return', [PetugasController::class, 'confirmReturn'])
            ->name('petugas.borrows.confirmReturn');

        Route::get('/reports/books', [PetugasController::class, 'reportBooks'])
            ->name('petugas.reports.books');

        Route::get('/reports/borrows', [PetugasController::class, 'reportBorrows'])
            ->name('petugas.reports.borrows');
    });
});
