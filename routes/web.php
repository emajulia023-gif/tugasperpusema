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

Route::post('/login', [AuthController::class, 'loginPost']);

Route::get('/register', [AuthController::class, 'register'])
    ->name('register');

Route::post('/register', [AuthController::class, 'registerPost']);

Route::get('/logout', [AuthController::class, 'logout'])
    ->name('logout');

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout.post');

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
      Route::get('/peminjaman/buat/{bookId}', [BorrowController::class, 'create'])
    ->name('user.borrow.create');

    /*
    |--------------------------------------------------------------------------
    | PEMINJAMAN BUKU
    |--------------------------------------------------------------------------
    */

    // halaman form peminjaman
    Route::get('/borrow/{book}', [BorrowController::class, 'create'])
        ->name('books.borrow');

    // simpan peminjaman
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

    /*
    |--------------------------------------------------------------------------
    | ULASAN
    |--------------------------------------------------------------------------
    */

    Route::resource('reviews', ReviewController::class);

    // laporan ulasan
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

        /*
        |--------------------------------------------------------------------------
        | DASHBOARD ADMIN
        |--------------------------------------------------------------------------
        */

        Route::get('/dashboard', [AdminController::class, 'dashboard'])
            ->name('admin.dashboard');

        /*
        |--------------------------------------------------------------------------
        | KELOLA KATEGORI
        |--------------------------------------------------------------------------
        */

        Route::get('/categories', [AdminController::class, 'categories'])
            ->name('admin.categories');

        Route::post('/categories', [AdminController::class, 'storeCategory'])
            ->name('admin.categories.store');

        Route::delete('/categories/{category}', [AdminController::class, 'destroyCategory'])
            ->name('admin.categories.destroy');

        /*
        |--------------------------------------------------------------------------
        | KELOLA DATA BUKU
        |--------------------------------------------------------------------------
        */
        // Yang ada sekarang — SALAH
Route::get('/books', [AdminBookController::class, 'index'])->name('admin.books'); // ← harusnya admin.books.index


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

            Route::prefix('admin')->middleware('auth')->group(function () {
    Route::resource('books', AdminBookController::class)->names([
        'index'   => 'admin.books.index',
        'store'   => 'admin.books.store',
        'destroy' => 'admin.books.destroy',
    ]);
});

        /*
        |--------------------------------------------------------------------------
        | KELOLA PETUGAS
        |--------------------------------------------------------------------------
        */

        Route::get('/staff', [AdminController::class, 'staff'])
            ->name('admin.staff');

        /*
        |--------------------------------------------------------------------------
        | KELOLA USER
        |--------------------------------------------------------------------------
        */

        Route::get('/users', [AdminController::class, 'users'])
            ->name('admin.users');

        /*
        |--------------------------------------------------------------------------
        | KELOLA PEMINJAMAN
        |--------------------------------------------------------------------------
        */

        Route::get('/borrows', [AdminController::class, 'borrows'])
            ->name('admin.borrows');

        Route::post('/borrows/{borrow}/approve', [AdminController::class, 'approveBorrow'])
            ->name('admin.borrows.approve');

        Route::post('/borrows/{borrow}/reject', [AdminController::class, 'rejectBorrow'])
            ->name('admin.borrows.reject');

            Route::post('/borrows/{borrow}/confirm-return', [AdminController::class, 'confirmReturn'])
    ->name('admin.borrows.confirmReturn');
        /*
        |--------------------------------------------------------------------------
        | KELOLA ULASAN
        |--------------------------------------------------------------------------
        */

        Route::get('/reviews', [AdminController::class, 'reviews'])
            ->name('admin.reviews');

        /*
        |--------------------------------------------------------------------------
        | LAPORAN
        |--------------------------------------------------------------------------
        */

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

        /*
        |--------------------------------------------------------------------------
        | DASHBOARD PETUGAS
        |--------------------------------------------------------------------------
        */

        Route::get('/dashboard', [PetugasController::class, 'dashboard'])
            ->name('petugas.dashboard');

        /*
        |--------------------------------------------------------------------------
        | DATA BUKU
        |--------------------------------------------------------------------------
        */

        Route::get('/book', [PetugasController::class, 'book'])
            ->name('petugas.book');

        /*
        |--------------------------------------------------------------------------
        | PEMINJAMAN & PENGEMBALIAN
        |--------------------------------------------------------------------------
        */

        Route::get('/borrows', [PetugasController::class, 'borrows'])
            ->name('petugas.borrows');

        Route::post('/borrows/{borrow}/return', [PetugasController::class, 'returnBook'])
            ->name('petugas.borrows.return');

            Route::post('/borrows/{borrow}/confirm-return', [PetugasController::class, 'confirmReturn'])
    ->name('petugas.borrows.confirmReturn');

        /*
        |--------------------------------------------------------------------------
        | LAPORAN PETUGAS
        |--------------------------------------------------------------------------
        */

        Route::get('/reports/books', [PetugasController::class, 'reportBooks'])
            ->name('petugas.reports.books');

        Route::get('/reports/borrows', [PetugasController::class, 'reportBorrows'])
            ->name('petugas.reports.borrows');
    });
});