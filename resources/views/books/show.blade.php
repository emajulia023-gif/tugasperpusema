@extends('layouts.app')

@section('title', 'Detail Buku - Perpustakaan Online')

@section('content')
<div class="row" style="padding: 40px 0;">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 style="color: #333;"><i class="fas fa-book-open"></i> {{ $book->title }}</h2>
                <p style="color: #666;">Detail lengkap buku dan informasi peminjaman.</p>
            </div>
            <div>
                <a href="{{ route('books.catalog') }}" class="btn btn-secondary-custom btn-custom">Katalog</a>
                <a href="{{ route('books.reviews.index', $book) }}" class="btn btn-secondary-custom btn-custom">Lihat Ulasan</a>
                <a href="{{ route('books.borrow', $book) }}" class="btn btn-primary-custom btn-custom">Pinjam</a>
            </div>
        </div>

        <div class="card card-custom">
            <div class="card-body p-4">
                <div class="row">
                    <div class="col-md-4">
                        <div class="border rounded p-4 text-center" style="background: #f7f8ff;">
                            <div style="font-size: 72px; color: #667eea;"><i class="fas fa-book"></i></div>
                            <p class="mt-3" style="color: #333; font-weight: 600;">Stok tersedia</p>
                            <h3>{{ $book->stock }}</h3>
                        </div>
                    </div>
                    <div class="col-md-8">
                        <h4 style="color: #333;">{{ $book->title }}</h4>
                        <p style="color: #777;">Penulis: {{ $book->author }}</p>
                        <p style="color: #777;">Penerbit: {{ $book->publisher }}</p>
                        <p style="color: #777;">Kategori: {{ $book->category->name ?? 'Umum' }}</p>
                        <p style="color: #777;">Tahun terbit: {{ $book->published_year ?? 'N/A' }}</p>
                        <p style="color: #999; margin-top: 20px;">{{ $book->summary ?? 'Deskripsi buku belum tersedia.' }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
