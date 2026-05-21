@extends('layouts.app')

@section('title', 'Laporan Buku Petugas - Perpustakaan Online')

@section('content')
<div class="row" style="padding: 40px 0;">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 style="color: #333;"><i class="fas fa-book"></i> Laporan Buku</h2>
                <p style="color: #666;">Pantau koleksi buku dari sisi petugas.</p>
            </div>
            <a href="{{ route('petugas.dashboard') }}" class="btn btn-secondary-custom btn-custom">Kembali</a>
        </div>

        <div class="card card-custom">
            <div class="card-body p-4">
                <div class="table-responsive">
                    <table class="table table-borderless align-middle">
                        <thead>
                            <tr>
                                <th>Judul</th>
                                <th>Kategori</th>
                                <th>Stok</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($books as $book)
                                <tr>
                                    <td>{{ $book->title }}</td>
                                    <td>{{ $book->category->name ?? '-' }}</td>
                                    <td>{{ $book->stock }}</td>
                                    <td>{{ ucfirst($book->status) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted">Tidak ada data buku.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
