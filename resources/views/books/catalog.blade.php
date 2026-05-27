@extends('layouts.app')

@section('title', 'Katalog Buku')
@section('hideNavbar')
@endsection

@section('content')
<style>
body {
    margin: 0;
    font-family: 'Segoe UI', sans-serif;
    background: #e9eff8;
}
.topbar {
    background: #0c3b6f;
    padding: 15px 25px;
    display: flex;
    align-items: center;
    border-bottom: 2px solid rgba(255,255,255,0.18);
}
.hamburger {
    font-size: 22px;
    color: #ffffff;
    cursor: pointer;
    margin-right: 15px;
}
.title {
    color: #ffffff;
    font-size: 22px;
    font-weight: bold;
}
.sidebar {
    position: fixed;
    top: 0;
    left: -260px;
    width: 260px;
    height: 100%;
    background: #0c3b6f;
    transition: 0.3s;
    padding-top: 60px;
    z-index: 1000;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}
.sidebar.open { left: 0; }
.menu a {
    display: block;
    padding: 12px 20px;
    color: #f4f7ff;
    text-decoration: none;
}
.menu a:hover { background: rgba(255,255,255,0.08); color: #ffffff; }
.logout {
    padding: 20px;
    border-top: 1px solid rgba(255,255,255,0.12);
}
.logout a { color: #e07070; text-decoration: none; }
.logout a:hover { color: red; }
.overlay {
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.5);
    display: none;
    z-index: 999;
}
.overlay.show { display: block; }
.main {
    padding: 30px;
    background: #e7ddb8;
    min-height: 100vh;
}
.catalog-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.catalog-title h2 {
    margin: 0;
    font-size: 22px;
    color: #000;
}
.catalog-title p {
    font-size: 12px;
    color: #333;
}
.btn-back {
    background: #1e4a7a;
    color: #fff;
    padding: 8px 18px;
    border-radius: 8px;
    text-decoration: none;
    font-size: 12px;
}
.banner {
    background: #1e4a7a;
    color: #fff;
    padding: 25px;
    border-radius: 10px;
    margin: 20px 0;
}
.grid {
    display: flex;
    gap: 20px;
    flex-wrap: wrap;
}
.card {
    width: 180px;
    background: #1e4a7a;
    border-radius: 8px;
    overflow: hidden;
    color: #fff;
    box-shadow: 0 4px 10px rgba(0,0,0,0.2);
    transition: 0.3s;
}
.card:hover { transform: translateY(-5px); }
.cover img {
    width: 100%;
    height: 180px;
    object-fit: cover;
}
.info { padding: 10px; }
.info h5 { font-size: 14px; margin: 0; }
.author { font-size: 12px; color: #ddd; }
.rating { font-size: 12px; margin: 5px 0; }
.btn-pinjam {
    background: #e7ddb8;
    color: #000;
    border: none;
    padding: 5px 10px;
    font-size: 12px;
    border-radius: 5px;
    cursor: pointer;
}
.btn-pinjam:hover { background: #d6cfa8; }
@media(max-width: 768px) { .grid { justify-content: center; } }
</style>

<div class="topbar">
    <div class="hamburger" onclick="openSidebar()">☰</div>
    <div class="title">Perpustakaan Online</div>
</div>

<div class="sidebar" id="sidebar">
    <div class="menu">
        <a href="/dashboard">🏠 Dashboard</a>
        <a href="{{ route('books.catalog') }}">📚 Katalog</a>
        <a href="{{ route('user.borrows') }}">📖 Riwayat</a>
        <a href="{{ route('reviews.index') }}">⭐ Ulasan</a>
    </div>
    <div class="logout">
        <a href="/logout">🚪 Logout</a>
    </div>
</div>

<div class="overlay" id="overlay" onclick="closeSidebar()"></div>

<div class="main">
    <div class="catalog-header">
        <div class="catalog-title">
            <h2>Katalog Buku</h2>
            <p>Temukan berbagai buku pilihan untuk menemani perjalanan belajar</p>
        </div>
        <a href="/dashboard" class="btn-back">Kembali</a>
    </div>

    <div class="banner">
        <h3>Buku Berkualitas,<br> Cerita yang Menginspirasi</h3>
        <p>Pilihan terbaik dari berbagai genre untuk setiap momen berharga Anda.</p>
    </div>

    <div class="grid">
        @forelse($books as $book)
        <div class="card">
            <div class="cover">
                <img src="{{ $book->cover ? (str_starts_with($book->cover, 'assets/') ? asset($book->cover) : asset('storage/' . $book->cover)) : asset('img/default-book.jpg') }}" alt="{{ $book->title }}">
            </div>
            <div class="info">
                <h5>{{ $book->title }}</h5>
                <div class="author">{{ $book->author }}</div>
                <div class="rating">⭐ 4.5</div>
                <form action="{{ route('books.borrow', $book->id) }}" method="GET">
                    @csrf
                    <button type="submit" class="btn-pinjam">Pinjam</button>
                </form>
            </div>
        </div>
        @empty
        <p style="color:#000;">Belum ada buku</p>
        @endforelse
    </div>
</div>

<script>
function openSidebar() {
    document.getElementById('sidebar').classList.add('open');
    document.getElementById('overlay').classList.add('show');
}
function closeSidebar() {
    document.getElementById('sidebar').classList.remove('open');
    document.getElementById('overlay').classList.remove('show');
}
</script>
@endsection