{{-- resources/views/petugas/dashboard.blade.php --}}
@extends('layouts.app')

@section('title', 'Dashboard Petugas')

@section('styles')
{{-- Font & Icons --}}
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">

<style>
/* ================= RESET & BASE ================= */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    background: #ece4bd;
    font-family: 'DM Sans', 'Segoe UI', system-ui, -apple-system, 'Georgia', serif;
    line-height: 1.5;
}

/* ================= TOPBAR ================= */
.topbar {
    background: #0d3b75;
    height: 60px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 24px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

.top-left {
    display: flex;
    align-items: center;
    gap: 20px;
}

.menu-icon {
    color: white;
    font-size: 28px;
    cursor: pointer;
}

.logo {
    color: #f3d27c;
    font-size: 20px;
    font-weight: bold;
    display: flex;
    align-items: center;
    gap: 8px;
}

.top-right {
    display: flex;
    align-items: center;
    gap: 16px;
}

.profile-circle {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: #f3d27c;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
    color: #0d3b75;
}

.role-text {
    color: #f3d27c;
    font-size: 15px;
    font-weight: 600;
    text-transform: capitalize;
}

.logout-btn {
    background: rgba(255, 255, 255, 0.15);
    color: #f3d27c;
    border: none;
    padding: 6px 14px;
    border-radius: 30px;
    font-size: 13px;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.2s;
    text-decoration: none;
    display: flex;
    align-items: center;
    gap: 8px;
}

.logout-btn:hover {
    background: rgba(255, 255, 255, 0.3);
    color: white;
}

/* ================= MAIN CONTENT ================= */
.main-content {
    padding: 28px 32px;
    max-width: 1300px;
    margin: 0 auto;
}

/* Welcome Card */
.welcome-card {
    background: #0d3b75;
    border-radius: 20px;
    padding: 28px 32px;
    margin-bottom: 40px;
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
}

.welcome-card h2 {
    color: #f3d27c;
    font-size: 28px;
    font-weight: 700;
    margin-bottom: 8px;
    letter-spacing: -0.3px;
}

.welcome-card p {
    color: #cfdfed;
    font-size: 15px;
    line-height: 1.5;
    max-width: 80%;
}

/* Stats Grid */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 24px;
    margin-bottom: 48px;
}

.stat-card {
    background: #ffffff;
    border-radius: 20px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    overflow: hidden;
    transition: transform 0.2s, box-shadow 0.2s;
    text-align: center;
}

.stat-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 24px rgba(0, 0, 0, 0.1);
}

.stat-top {
    height: 8px;
    background: #0d3b75;
}

.stat-body {
    padding: 28px 16px 24px;
}

.stat-body i {
    font-size: 48px;
    color: #0d3b75;
    margin-bottom: 16px;
    display: inline-block;
}

.stat-number {
    font-size: 32px;
    font-weight: 700;
    color: #1a2c3e;
    line-height: 1.2;
    margin-bottom: 6px;
}

.stat-label {
    font-size: 14px;
    font-weight: 500;
    color: #5a6874;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

/* Chart Card */
.chart-card {
    background: #ffffff;
    border-radius: 24px;
    padding: 20px 28px 28px;
    margin-bottom: 48px;
    box-shadow: 0 4px 16px rgba(0, 0, 0, 0.05);
    position: relative;
}

.chart-top {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 8px;
    background: #0d3b75;
    border-radius: 24px 24px 0 0;
}

.chart-title {
    display: flex;
    align-items: center;
    gap: 12px;
    font-size: 22px;
    font-weight: 700;
    color: #0d3b75;
    margin: 20px 0 24px 0;
}

.chart-title i {
    font-size: 28px;
}

/* Bar rows */
.bar-row {
    display: flex;
    align-items: center;
    gap: 16px;
    margin-bottom: 18px;
    flex-wrap: wrap;
}

.bar-label {
    width: 130px;
    font-weight: 600;
    font-size: 15px;
    color: #1f3a4b;
}

.bar-track {
    flex: 1;
    background: #eef2f5;
    border-radius: 40px;
    height: 36px;
    overflow: hidden;
    box-shadow: inset 0 1px 2px rgba(0,0,0,0.05);
}

.bar-fill {
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: flex-end;
    padding-right: 14px;
    font-weight: 600;
    font-size: 14px;
    border-radius: 40px;
    transition: width 0.3s ease;
}

/* Warna batang */
.c1 { background: #0d3b75; color: white; }
.c2 { background: #b9ea9f; color: #1a2c3e; }
.c3 { background: #df9de7; color: #1a2c3e; }
.c4 { background: #f19c82; color: #1a2c3e; }
.c5 { background: #efe29c; color: #1a2c3e; }

/* Footer Card */
.footer-card {
    background: #0d3b75;
    border-radius: 20px;
    padding: 28px 32px;
    color: white;
    margin-top: 20px;
}

.footer-grid {
    display: grid;
    grid-template-columns: 1.2fr 1fr 1fr;
    gap: 24px;
}

.footer-brand {
    font-size: 18px;
    font-weight: bold;
    margin-bottom: 12px;
    color: #f3d27c;
}

.footer-desc {
    font-size: 14px;
    line-height: 1.5;
    opacity: 0.9;
}

.footer-title {
    font-size: 16px;
    font-weight: bold;
    margin-bottom: 12px;
    color: #f3d27c;
}

.footer-row {
    display: flex;
    align-items: flex-start;
    gap: 8px;
    margin-bottom: 8px;
    font-size: 13px;
    opacity: 0.9;
}

.footer-link {
    display: block;
    color: white;
    text-decoration: none;
    margin-bottom: 8px;
    font-size: 13px;
    opacity: 0.9;
    transition: opacity 0.2s;
}

.footer-link:hover {
    opacity: 1;
    color: #f3d27c;
}

/* Responsive */
@media (max-width: 1000px) {
    .main-content {
        padding: 20px;
    }
    .stats-grid {
        gap: 16px;
    }
    .stat-body {
        padding: 20px 12px;
    }
    .stat-number {
        font-size: 26px;
    }
    .bar-label {
        width: 110px;
        font-size: 14px;
    }
}

@media (max-width: 768px) {
    .stats-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 16px;
    }
    .welcome-card p {
        max-width: 100%;
    }
    .chart-title {
        font-size: 20px;
    }
    .bar-row {
        flex-direction: column;
        align-items: flex-start;
        gap: 6px;
    }
    .bar-label {
        width: auto;
    }
    .bar-track {
        width: 100%;
    }
    .footer-grid {
        grid-template-columns: 1fr;
        gap: 24px;
    }
}

@media (max-width: 480px) {
    .stats-grid {
        grid-template-columns: 1fr;
    }
    .main-content {
        padding: 16px;
    }
    .welcome-card {
        padding: 20px;
    }
    .welcome-card h2 {
        font-size: 24px;
    }
    .chart-card {
        padding: 16px;
    }
}
</style>
@endsection

@section('content')
<div class="topbar">
    <div class="top-left">
        <div class="menu-icon">☰</div>
        <div class="logo">
            <i class="ti ti-building-library"></i> literature
        </div>
    </div>
    <div class="top-right">
        <div class="profile-circle">
            <i class="ti ti-user"></i>
        </div>
        <div class="role-text">petugas</div>
        <a href="{{ route('logout') }}" class="logout-btn" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            <i class="ti ti-logout"></i> Keluar
        </a>
        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
            @csrf
        </form>
    </div>
</div>

<div class="main-content">
    {{-- WELCOME CARD --}}
    <div class="welcome-card">
        <h2>Selamat Datang, Petugas</h2>
        <p>Kelola seluruh sistem perpustakaan digital dengan mudah, cepat, dan profesional melalui dashboard petugas.</p>
    </div>

    {{-- STATS GRID --}}
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-top"></div>
            <div class="stat-body">
                <i class="ti ti-book"></i>
                <div class="stat-number">{{ $books ?? 0 }}</div>
                <div class="stat-label">Total Buku</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-top"></div>
            <div class="stat-body">
                <i class="ti ti-books"></i>
                <div class="stat-number">{{ $borrowed ?? 0 }}</div>
                <div class="stat-label">Dipinjam</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-top"></div>
            <div class="stat-body">
                <i class="ti ti-refresh"></i>
                <div class="stat-number">{{ $returned ?? 0 }}</div>
                <div class="stat-label">Terlambat</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-top"></div>
            <div class="stat-body">
                <i class="ti ti-users"></i>
                <div class="stat-number">{{ $users ?? 0 }}</div>
                <div class="stat-label">Total Pengguna</div>
            </div>
        </div>
    </div>

    {{-- CHART CARD --}}
    <div class="chart-card">
        <div class="chart-top"></div>
        <div class="chart-title">
            <i class="ti ti-chart-bar"></i> Buku Paling Diminati
        </div>
        @php
            $booksChart = [
                ['name' => 'Laut Bercerita', 'total' => 35, 'class' => 'c1'],
                ['name' => 'Bumi Manusia', 'total' => 25, 'class' => 'c2'],
                ['name' => 'Laskar Pelangi', 'total' => 20, 'class' => 'c3'],
                ['name' => 'Perahu Kertas', 'total' => 15, 'class' => 'c4'],
                ['name' => 'Pulang', 'total' => 5, 'class' => 'c5'],
            ];
            $max = collect($booksChart)->max('total');
        @endphp
        @foreach($booksChart as $book)
        <div class="bar-row">
            <div class="bar-label">{{ $book['name'] }}</div>
            <div class="bar-track">
                <div class="bar-fill {{ $book['class'] }}" style="width: {{ ($book['total'] / $max) * 100 }}%">
                    {{ $book['total'] }}
                </div>
            </div>
        </div>
        @endforeach
    </div>

    {{-- FOOTER CARD --}}
    <div class="footer-card">
        <div class="footer-grid">
            <div>
                <div class="footer-brand"><i class="ti ti-building-library"></i> literature</div>
                <div class="footer-desc">Platform perpustakaan digital untuk membaca dan belajar tanpa batas.</div>
            </div>
            <div>
                <div class="footer-title">Contact Us</div>
                <div class="footer-row"><i class="ti ti-map-pin"></i> Jl. Contoh No.123, Indonesia</div>
                <div class="footer-row"><i class="ti ti-phone"></i> +62 812 3456 7890 (WhatsApp)</div>
                <div class="footer-row"><i class="ti ti-mail"></i> email@perpus.com</div>
            </div>
            <div>
                <div class="footer-title">Menu</div>
                <a href="{{ route('petugas.book') }}" class="footer-link">Kelola Data Buku</a>
                <a href="{{ route('petugas.borrows') }}" class="footer-link">Kelola peminjaman & pengembalian</a>
                <a href="{{ route('petugas.reports.books') }}" class="footer-link">Cetak Data Buku</a>
                <a href="{{ route('petugas.reports.borrows') }}" class="footer-link">Cetak peminjaman & pengembalian</a>
            </div>
        </div>
    </div>
</div>
@endsection