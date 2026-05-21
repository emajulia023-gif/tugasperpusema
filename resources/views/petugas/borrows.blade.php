@extends('layouts.app')

@section('title', 'Peminjaman Petugas - Perpustakaan Online')

@section('content')
<div class="row" style="padding: 40px 0;">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 style="color: #333;"><i class="fas fa-clipboard-list"></i> Daftar Peminjaman</h2>
                <p style="color: #666;">Konfirmasi dan catat peminjaman serta pengembalian.</p>
            </div>
            <a href="{{ route('petugas.dashboard') }}" class="btn btn-secondary-custom btn-custom">Kembali</a>
        </div>

        <div class="card card-custom">
            <div class="card-body p-4">
                <div class="table-responsive">
                    <table class="table table-borderless align-middle">
                        <thead>
                            <tr>
                                <th>Pengguna</th>
                                <th>Buku</th>
                                <th>Status</th>
                                <th>Dipinjam</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($borrows as $borrow)
                                <tr>
                                    <td>{{ $borrow->user->name }}</td>
                                    <td>{{ $borrow->book->title }}</td>
                                    <td>{{ ucfirst($borrow->status) }}</td>
                                    <td>{{ $borrow->borrowed_at }}</td>
                                    <td>
                                        @if($borrow->status === 'dipinjam')
                                            <form action="{{ route('petugas.borrows.return', $borrow) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="btn btn-success btn-sm">Tandai Kembali</button>
                                            </form>
                                        @else
                                            <span class="badge bg-secondary">Selesai</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted">Tidak ada peminjaman.</td>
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
