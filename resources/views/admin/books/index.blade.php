@extends('layouts.app')
@section('title', 'Kelola Buku')
@section('hideNavbar')
@endsection

@section('content')
<style>
@import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Lato:wght@300;400;700&display=swap');
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
body { font-family: 'Lato', sans-serif; background: #cfc4a0; min-height: 100vh; }

.topbar {
    background: #1a1713; padding: 14px 24px;
    display: flex; align-items: center;
    border-bottom: 2px solid #c9a84c;
    position: fixed; top: 0; left: 0; right: 0; z-index: 900; height: 56px;
}
.topbar-title { color: #c9a84c; font-family: 'Playfair Display', serif; font-size: 20px; }

.main { margin-top: 56px; padding: 28px 32px; }

.page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 22px; }
.page-header h2 { font-family: 'Playfair Display', serif; font-size: 22px; color: #1a1713; }

.btn-add { background: #1e4a7a; color: #fff; padding: 9px 22px; border-radius: 8px;
    text-decoration: none; font-size: 13px; font-weight: 700; transition: background .2s; }
.btn-add:hover { background: #163a62; }

.alert-success { background: #d4edda; color: #155724; padding: 10px 16px;
    border-radius: 8px; margin-bottom: 18px; font-size: 13px; }

.table-wrap { background: #1e3a6e; border-radius: 12px; overflow: hidden; box-shadow: 0 6px 20px rgba(0,0,0,.2); }
table { width: 100%; border-collapse: collapse; }
thead { background: #163260; }
thead th { color: #c9a84c; font-size: 12px; font-weight: 700; letter-spacing: 1px;
    text-transform: uppercase; padding: 14px 16px; text-align: left; }
tbody tr { border-bottom: 1px solid rgba(255,255,255,.08); transition: background .2s; }
tbody tr:hover { background: rgba(255,255,255,.05); }
tbody td { padding: 12px 16px; color: #fff; font-size: 13.5px; vertical-align: middle; }

.cover-thumb { width: 42px; height: 52px; object-fit: cover; border-radius: 4px; }
.no-cover { width: 42px; height: 52px; background: rgba(255,255,255,.1);
    border-radius: 4px; display: flex; align-items: center; justify-content: center;
    font-size: 18px; }

.badge { padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 700; }
.badge-available { background: rgba(93,214,122,.15); color: #5dd67a; }
.badge-unavailable { background: rgba(240,100,100,.15); color: #f06464; }

.btn-edit { background: #c9a84c; color: #1a1713; border: none; padding: 5px 14px;
    border-radius: 6px; font-size: 12px; font-weight: 700; cursor: pointer;
    text-decoration: none; transition: background .2s; }
.btn-edit:hover { background: #b8932e; }

.btn-del { background: rgba(240,100,100,.15); color: #f06464; border: 1px solid rgba(240,100,100,.3);
    padding: 5px 14px; border-radius: 6px; font-size: 12px; font-weight: 700;
    cursor: pointer; font-family: 'Lato', sans-serif; transition: background .2s; }
.btn-del:hover { background: rgba(240,100,100,.3); }

.actions { display: flex; gap: 8px; }
</style>

<div class="topbar">
    <div class="topbar-title">📚 Admin — Kelola Buku</div>
</div>

<div class="main">
    <div class="page-header">
        <h2>Daftar Buku</h2>
        <a href="{{ route('admin.books.create') }}" class="btn-add">+ Tambah Buku</a>
    </div>

    @if(session('success'))
        <div class="alert-success">✅ {{ session('success') }}</div>
    @endif

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Cover</th>
                    <th>Judul</th>
                    <th>Penulis</th>
                    <th>Penerbit</th>
                    <th>Stok</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($books as $book)
                <tr>
                    <td>
                        @if($book->cover)
                            <img src="{{ str_starts_with($book->cover, 'assets/') ? asset($book->cover) : asset('storage/' . $book->cover) }}" class="cover-thumb" alt="cover">
                        @else
                            <div class="no-cover">📖</div>
                        @endif
                    </td>
                    <td>{{ $book->title }}</td>
                    <td>{{ $book->author }}</td>
                    <td>{{ $book->publisher ?? '-' }}</td>
                    <td>{{ $book->stock }}</td>
                    <td>
                        <span class="badge {{ $book->status === 'available' ? 'badge-available' : 'badge-unavailable' }}">
                            {{ $book->status === 'available' ? 'Tersedia' : 'Tidak Tersedia' }}
                        </span>
                    </td>
                    <td>
                        <div class="actions">
                            <a href="{{ route('admin.books.edit', $book) }}" class="btn-edit">Edit</a>
                            <form action="{{ route('admin.books.destroy', $book) }}" method="POST"
                                onsubmit="return confirm('Hapus buku ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-del">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" style="text-align:center; color:rgba(255,255,255,.5); padding:30px;">Belum ada buku.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="margin-top:16px;">{{ $books->links() }}</div>
</div>
@endsection