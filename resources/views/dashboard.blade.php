@extends('layouts.app')

@section('title', 'Dashboard - Perpustakaan Online')
@section('hideNavbar')
@endsection

@section('content')

<style>
    * { box-sizing: border-box; margin: 0; padding: 0; }

    body {
        background: #f4f1eb;
        font-family: 'Georgia', serif;
        color: #0c3b6f;
    }

    /* ── Top Bar ── */
    .topbar {
        position: sticky;
        top: 0;
        z-index: 100;
        background: #0c3b6f;
        height: 62px;
        display: flex;
        align-items: center;
        padding: 0 40px;
        gap: 18px;
        border-bottom: 2px solid #c9a84c;
    }

    .hamburger-btn {
        background: none;
        border: none;
        cursor: pointer;
        display: flex;
        flex-direction: column;
        gap: 5px;
        padding: 6px;
        border-radius: 6px;
        transition: background 0.2s;
    }
    .hamburger-btn:hover { background: rgba(201,168,76,0.15); }
    .hamburger-btn span {
        display: block;
        width: 22px;
        height: 2px;
        background: #c9a84c;
        border-radius: 2px;
        transition: transform 0.3s, opacity 0.3s;
    }
    .hamburger-btn.open span:nth-child(1) { transform: translateY(7px) rotate(45deg); }
    .hamburger-btn.open span:nth-child(2) { opacity: 0; }
    .hamburger-btn.open span:nth-child(3) { transform: translateY(-7px) rotate(-45deg); }

    .topbar-title {
        color: #c9a84c;
        font-size: 20px;
        font-weight: 700;
        letter-spacing: 0.05em;
        font-family: 'Georgia', serif;
    }

    .topbar-right {
        margin-left: auto;
        display: flex;
        align-items: center;
        gap: 20px;
    }

    .topbar-search {
        background: rgba(255,255,255,0.07);
        border: 1px solid rgba(201,168,76,0.3);
        border-radius: 6px;
        padding: 7px 14px;
        color: #c9a84c;
        font-size: 13px;
        font-family: 'Georgia', serif;
        width: 220px;
        outline: none;
        transition: border 0.2s;
    }
    .topbar-search::placeholder { color: #6a6055; }
    .topbar-search:focus { border-color: #c9a84c; }

    .topbar-user {
        color: #a89970;
        font-size: 13px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .topbar-user .user-dot {
        width: 32px; height: 32px;
        border-radius: 50%;
        background: rgba(201,168,76,0.15);
        border: 1.5px solid #c9a84c;
        display: flex; align-items: center; justify-content: center;
        color: #c9a84c;
        font-size: 14px;
    }

    /* ── Slide-out Sidebar ── */
    .sidebar-overlay {
        position: fixed;
        inset: 0;
        background: rgba(0,0,0,0.5);
        z-index: 200;
        opacity: 0;
        pointer-events: none;
        transition: opacity 0.3s;
    }
    .sidebar-overlay.visible {
        opacity: 1;
        pointer-events: all;
    }

    .sidebar-drawer {
        position: fixed;
        top: 0;
        left: 0;
        height: 100%;
        width: 300px;
        background: #0c3b6f;
        z-index: 300;
        transform: translateX(-100%);
        transition: transform 0.3s cubic-bezier(.4,0,.2,1);
        border-right: 2px solid #c9a84c;
        display: flex;
        flex-direction: column;
    }
    .sidebar-drawer.open { transform: translateX(0); }

    .sidebar-header {
        padding: 32px 28px 22px;
        border-bottom: 1px solid rgba(201,168,76,0.25);
    }
    .sidebar-header h4 {
        color: #c9a84c;
        font-size: 17px;
        letter-spacing: 0.07em;
        text-transform: uppercase;
        font-family: 'Georgia', serif;
    }
    .sidebar-header p { color: #a89970; font-size: 12px; margin-top: 5px; }

    .sidebar-section-label {
        padding: 18px 28px 6px;
        font-size: 10px;
        color: #5a5248;
        letter-spacing: 0.1em;
        text-transform: uppercase;
    }

    .sidebar-nav { padding: 8px 0; flex: 1; }

    .sidebar-link {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 13px 28px;
        color: #a89970;
        text-decoration: none;
        font-size: 14px;
        letter-spacing: 0.02em;
        border-left: 3px solid transparent;
        transition: all 0.2s;
    }
    .sidebar-link:hover, .sidebar-link.active {
        color: #c9a84c;
        background: rgba(201,168,76,0.08);
        border-left-color: #c9a84c;
        text-decoration: none;
    }
    .sidebar-link i { width: 18px; text-align: center; }

    .sidebar-footer {
        padding: 18px 28px;
        border-top: 1px solid rgba(201,168,76,0.15);
    }
    .sidebar-footer a {
        display: flex;
        align-items: center;
        gap: 12px;
        color: #a89970;
        text-decoration: none;
        font-size: 13px;
        transition: color 0.2s;
    }
    .sidebar-footer a:hover { color: #c9a84c; }

    /* ── Layout ── */
    .page-layout {
        display: block;
        min-height: calc(100vh - 62px);
    }

    /* ── Main Content ── */
    .main-content {
        width: 100%;
        padding: 44px 52px 0;
    }

    /* Welcome Card */
    .welcome-card {
        background: #0c3b6f;
        border: 1px solid rgba(201,168,76,0.35);
        border-radius: 14px;
        padding: 34px 40px;
        margin-bottom: 36px;
        display: flex;
        align-items: center;
        gap: 24px;
        position: relative;
        overflow: hidden;
    }
    .welcome-card::before {
        content: '';
        position: absolute;
        right: -60px; top: -60px;
        width: 200px; height: 200px;
        border-radius: 50%;
        border: 40px solid rgba(201,168,76,0.05);
    }
    .welcome-avatar {
        width: 62px; height: 62px;
        border-radius: 50%;
        background: rgba(201,168,76,0.12);
        border: 2px solid #c9a84c;
        display: flex; align-items: center; justify-content: center;
        color: #c9a84c; font-size: 24px; flex-shrink: 0;
    }
    .welcome-card h2 { color: #e8dfc8; font-size: 24px; font-weight: 700; margin-bottom: 5px; font-family: 'Georgia', serif; }
    .welcome-card p { color: #a89970; font-size: 13px; }
    .welcome-card strong { color: #a89970; }
    .welcome-date { margin-left: auto; text-align: right; color: #5a5248; font-size: 12px; line-height: 1.8; }
    .welcome-date span { display: block; color: #a89970; font-size: 14px; font-weight: 700; }

    /* Stat Grid */
    .stat-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
        margin-bottom: 48px;
    }

    .stat-card {
        background: #fff;
        border: 1px solid #e0d8c8;
        border-radius: 12px;
        padding: 28px 24px;
        text-align: center;
        transition: transform 0.2s, box-shadow 0.2s;
        position: relative;
        overflow: hidden;
    }
    .stat-card::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0;
        height: 3px;
        background: #0c3b6f;
    }
    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 28px rgba(0,0,0,0.09);
    }
    .stat-icon { font-size: 34px; margin-bottom: 12px; }
    .stat-card h4 { font-size: 32px; font-weight: 700; color: #0c3b6f; margin-bottom: 5px; font-family: 'Georgia', serif; }
    .stat-card p { font-size: 11px; color: #9a9080; letter-spacing: 0.05em; text-transform: uppercase; }

    /* Section Headings */
    .section-heading {
        font-size: 19px;
        font-weight: 700;
        color: #0c3b6f;
        margin-bottom: 24px;
        font-family: 'Georgia', serif;
        display: flex;
        align-items: center;
        gap: 10px;
        letter-spacing: 0.01em;
    }
    .section-heading::after {
        content: '';
        flex: 1;
        height: 1px;
        background: linear-gradient(to right, #c9a84c55, transparent);
        margin-left: 4px;
    }
    .section-heading a {
        font-size: 12px;
        font-weight: 400;
        color: #c9a84c;
        text-decoration: none;
        letter-spacing: 0.03em;
        margin-left: auto;
        margin-right: 0;
        padding: 4px 12px;
        border: 1px solid rgba(201,168,76,0.4);
        border-radius: 20px;
        transition: all 0.2s;
    }
    .section-heading a:hover { background: rgba(201,168,76,0.12); text-decoration: none; }

    /* Book Cards */
    .book-grid {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        gap: 22px;
        margin-bottom: 52px;
    }

    .book-card {
        background: #fff;
        border: 1px solid #0c3b6f;
        border-radius: 10px;
        overflow: hidden;
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .book-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 14px 32px rgba(12, 59, 111, 0.11);
    }

    /* ── UPDATED: Book Cover pakai gambar nyata ── */
    .book-cover {
        height: 200px;
        position: relative;
        overflow: hidden;
    }
    .book-cover img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        transition: transform 0.3s;
    }
    .book-card:hover .book-cover img {
        transform: scale(1.05);
    }
    .book-cover-fallback {
        width: 100%;
        height: 100%;
        background: #0c3b6f;
        display: flex; align-items: center; justify-content: center;
        color: #c9a84c; font-size: 52px;
        position: relative;
    }
    .book-cover-fallback::after {
        content: '';
        position: absolute;
        left: 0; top: 0; bottom: 0;
        width: 6px;
        background: #c9a84c;
        opacity: 0.5;
    }

    .book-info { padding: 14px; }
    .book-info h5 { font-size: 13px; font-weight: 700; color: #0c3b6f; margin-bottom: 3px; font-family: 'Georgia', serif;
        white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .book-info .author { font-size: 11px; color: #7a7060; margin-bottom: 10px;
        white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .book-meta { display: flex; justify-content: space-between; align-items: center; }
    .book-rating { font-size: 11px; color: #b8860b; display: flex; align-items: center; gap: 3px; }

    /* ── UPDATED: Tombol pinjam ── */
    .btn-baca {
        background: #1a1713; color: #c9a84c;
        border: none; padding: 5px 12px;
        border-radius: 5px; font-size: 11px; cursor: pointer;
        text-decoration: none; font-family: 'Georgia', serif;
        transition: background 0.2s; letter-spacing: 0.03em;
        display: inline-block;
    }
    .btn-baca:hover { background: #2e2a24; color: #c9a84c; text-decoration: none; }

    /* Rekomendasi */
    .rekomendasi-card {
        background: #fff;
        border: 1px solid #e0d8c8;
        border-radius: 14px;
        padding: 40px;
        margin-bottom: 52px;
    }

    .rekomendasi-cover {
        height: 300px;
        border-radius: 10px;
        overflow: hidden;
        position: relative;
    }
    .rekomendasi-cover img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }
    .rekomendasi-cover-fallback {
        width: 100%;
        height: 100%;
        background: #0c3b6f;
        display: flex; align-items: center; justify-content: center;
        color: #c9a84c; font-size: 76px;
    }
    .rekomendasi-cover-fallback::after {
        content: '';
        position: absolute;
        left: 0; top: 0; bottom: 0;
        width: 8px;
        background: #c9a84c; opacity: 0.5;
    }

    .rekomendasi-text h4 { font-size: 22px; font-weight: 700; color: #0c3b6f; margin-bottom: 14px; font-family: 'Georgia', serif; }
    .rekomendasi-text p { color: #5a5248; line-height: 1.8; font-size: 14px; margin-bottom: 26px; }
    .rekomendasi-badge {
        display: inline-flex; align-items: center; gap: 6px;
        background: rgba(201,168,76,0.12); color: #b8860b;
        border: 1px solid rgba(201,168,76,0.35);
        border-radius: 20px; padding: 4px 14px;
        font-size: 11px; letter-spacing: 0.04em;
        margin-bottom: 16px;
    }

    .btn-group-custom { display: flex; gap: 12px; flex-wrap: wrap; }

    .btn-primary-custom {
        background: #0c3b6f; color: #c9a84c;
        border: 2px solid #c9a84c;
        padding: 11px 24px; border-radius: 7px;
        font-size: 13px; text-decoration: none;
        font-family: 'Georgia', serif; letter-spacing: 0.03em;
        transition: all 0.2s;
        display: inline-flex; align-items: center; gap: 8px;
    }
    .btn-primary-custom:hover { background: #c9a84c; color: #0c3b6f; text-decoration: none; }

    .btn-secondary-custom {
        background: transparent; color: #0c3b6f;
        border: 1.5px solid #0c3b6f;
        padding: 11px 24px; border-radius: 7px;
        font-size: 13px; text-decoration: none;
        font-family: 'Georgia', serif; letter-spacing: 0.03em;
        transition: all 0.2s;
        display: inline-flex; align-items: center; gap: 8px;
    }
    .btn-secondary-custom:hover { border-color: #c9a84c; color: #c9a84c; text-decoration: none; }

    /* ── Review Section ── */
    .review-section { margin-bottom: 52px; }

    .review-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 22px;
    }

    .review-card {
        background: #fff;
        border: 1px solid #e0d8c8;
        border-radius: 12px;
        padding: 24px;
        transition: transform 0.2s, box-shadow 0.2s;
        position: relative;
        overflow: hidden;
    }
    .review-card::before {
        content: '"';
        position: absolute;
        top: -10px; right: 16px;
        font-size: 80px;
        color: rgba(201,168,76,0.1);
        font-family: 'Georgia', serif;
        line-height: 1;
    }
    .review-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 24px rgba(0,0,0,0.09);
    }

    .review-header {
        display: flex;
        align-items: center;
        gap: 14px;
        margin-bottom: 14px;
    }
    .review-avatar {
        width: 42px; height: 42px;
        border-radius: 50%;
        background: rgba(201,168,76,0.12);
        border: 2px solid #c9a84c;
        display: flex; align-items: center; justify-content: center;
        color: #c9a84c; font-size: 16px; flex-shrink: 0;
    }
    .review-meta .reviewer-name { font-size: 14px; font-weight: 700; color: #2c2a25; font-family: 'Georgia', serif; }
    .review-meta .review-book { font-size: 11px; color: #9a9080; margin-top: 2px; }
    .review-stars { margin-left: auto; color: #b8860b; font-size: 12px; letter-spacing: 1px; }

    .review-text {
        font-size: 13.5px;
        color: #5a5248;
        line-height: 1.75;
        margin-bottom: 16px;
    }

    .review-date { font-size: 11px; color: #b0a898; letter-spacing: 0.03em; }

    .review-cta {
        background: #0c3b6f;
        border: 1px solid rgba(201,168,76,0.35);
        border-radius: 12px;
        padding: 28px 32px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-top: 24px;
        gap: 20px;
    }
    .review-cta-text h5 { color: #e8dfc8; font-size: 16px; font-weight: 700; font-family: 'Georgia', serif; margin-bottom: 5px; }
    .review-cta-text p { color: #7a7060; font-size: 13px; }

    /* ── Footer ── */
    .site-footer {
        background: #0c3b6f;
        border-top: 2px solid rgba(201,168,76,0.3);
        margin-top: 12px;
        padding: 56px 52px 0;
        color: #a89970;
    }

    .footer-grid {
        display: grid;
        grid-template-columns: 2fr 1fr 1fr 1.5fr;
        gap: 40px;
        padding-bottom: 44px;
        border-bottom: 1px solid rgba(201,168,76,0.15);
    }

    .footer-brand h3 {
        color: #c9a84c;
        font-size: 18px;
        font-family: 'Georgia', serif;
        letter-spacing: 0.05em;
        margin-bottom: 12px;
    }
    .footer-brand p {
        color: #a89970;
        font-size: 13px;
        line-height: 1.75;
        margin-bottom: 20px;
        max-width: 280px;
    }
    .footer-socials { display: flex; gap: 12px; }
    .social-btn {
        width: 36px; height: 36px;
        border-radius: 50%;
        background: rgba(201,168,76,0.1);
        border: 1px solid rgba(201,168,76,0.3);
        display: flex; align-items: center; justify-content: center;
        color: #c9a84c; font-size: 14px; text-decoration: none;
        transition: all 0.2s;
    }
    .social-btn:hover { background: rgba(201,168,76,0.2); color: #c9a84c; text-decoration: none; }

    .footer-col h4 {
        color: #c9a84c;
        font-size: 13px;
        letter-spacing: 0.07em;
        text-transform: uppercase;
        margin-bottom: 18px;
        font-family: 'Georgia', serif;
    }
    .footer-col ul { list-style: none; }
    .footer-col ul li { margin-bottom: 10px; }
    .footer-col ul li a {
        color: #7a7060;
        text-decoration: none;
        font-size: 13px;
        transition: color 0.2s;
        display: flex; align-items: center; gap: 8px;
    }
    .footer-col ul li a:hover { color: #c9a84c; }
    .footer-col ul li a i { font-size: 10px; }

    .footer-contact-item {
        display: flex;
        align-items: flex-start;
        gap: 14px;
        margin-bottom: 18px;
    }
    .contact-icon {
        width: 36px; height: 36px; flex-shrink: 0;
        border-radius: 8px;
        background: rgba(201,168,76,0.1);
        border: 1px solid rgba(201,168,76,0.25);
        display: flex; align-items: center; justify-content: center;
        color: #c9a84c; font-size: 14px;
    }
    .contact-detail .label { font-size: 10px; color: #5a5248; letter-spacing: 0.07em; text-transform: uppercase; margin-bottom: 2px; }
    .contact-detail .value { font-size: 13px; color: #a89970; }
    .contact-detail a { color: #a89970; text-decoration: none; transition: color 0.2s; }
    .contact-detail a:hover { color: #c9a84c; }

    .footer-bottom {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 20px 0;
        font-size: 12px;
        color: #5a5248;
    }
    .footer-bottom a { color: #7a7060; text-decoration: none; }
    .footer-bottom a:hover { color: #c9a84c; }

    /* Responsive */
    @media (max-width: 1280px) {
        .book-grid { grid-template-columns: repeat(4, 1fr); }
        .footer-grid { grid-template-columns: 1.5fr 1fr 1fr; }
        .footer-grid .footer-contact-col { grid-column: 1 / -1; }
    }
    @media (max-width: 1024px) {
        .book-grid { grid-template-columns: repeat(3, 1fr); }
        .review-grid { grid-template-columns: repeat(2, 1fr); }
        .stat-grid { grid-template-columns: repeat(2, 1fr); }
    }
    @media (max-width: 768px) {
        .main-content { padding: 28px 20px 0; }
        .site-footer { padding: 40px 20px 0; }
        .footer-grid { grid-template-columns: 1fr; }
        .book-grid { grid-template-columns: repeat(2, 1fr); }
        .review-grid { grid-template-columns: 1fr; }
    }
</style>

<!-- Top Bar -->
<div class="topbar">
    <button class="hamburger-btn" id="hamburgerBtn" aria-label="Menu">
        <span></span><span></span><span></span>
    </button>
    <span class="topbar-title"><i class="fas fa-book-open" style="margin-right:8px;"></i>Perpustakaan Online</span>
    <div class="topbar-right">
        <input class="topbar-search" type="text" placeholder="&#xf002;  Cari buku...">
        <div class="topbar-user">
            <div class="user-dot"><i class="fas fa-user"></i></div>
            {{ Auth::user()->name }}
        </div>
    </div>
</div>

<!-- Sidebar Overlay -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<!-- Sidebar Drawer -->
<div class="sidebar-drawer" id="sidebarDrawer">
    <div class="sidebar-header">
        <h4><i class="fas fa-book-open" style="margin-right:8px;"></i>Navigasi</h4>
        <p>Perpustakaan Online</p>
    </div>
    <nav class="sidebar-nav">
        <div class="sidebar-section-label">Utama</div>
        <a href="{{ route('books.catalog') }}" class="sidebar-link active">
            <i class="fas fa-th-large"></i> Katalog Buku
        </a>
        <a href="{{ route('user.borrows') }}" class="sidebar-link">
            <i class="fas fa-history"></i> Riwayat Peminjaman
        </a>
        <div class="sidebar-section-label" style="margin-top:8px;">Komunitas</div>
        <a href="{{ route('reviews.index') }}" class="sidebar-link">
            <i class="fas fa-star"></i> Ulasan Buku
        </a>
    </nav>
    <div class="sidebar-footer">
        <a href="/logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>
</div>

<!-- Page Layout -->
<div class="page-layout">
    <div class="main-content">

        <!-- Welcome Card -->
        <div class="welcome-card">
            <div class="welcome-avatar">
                <i class="fas fa-user"></i>
            </div>
            <div>
                <h2>Selamat Datang, {{ Auth::user()->name }}!</h2>
                <p>Email: <strong>{{ Auth::user()->email }}</strong></p>
            </div>
            <div class="welcome-date">
                <span id="currentDate"></span>
                Hari ini
            </div>
        </div>

        <!-- Stats -->
        <div class="stat-grid">
            <div class="stat-card">
                <div class="stat-icon" style="color:#c9a84c;"><i class="fas fa-book"></i></div>
                <h4>{{ $totalBooks ?? '0' }}</h4>
                <p>Buku Tersedia</p>
            </div>
            <div class="stat-card">
                <div class="stat-icon" style="color:#764ba2;"><i class="fas fa-bookmark"></i></div>
                <h4>{{ $totalFavorites ?? '0' }}</h4>
                <p>Buku Favorit</p>
            </div>
            <div class="stat-card">
                <div class="stat-icon" style="color:#2a7a5e;"><i class="fas fa-book-reader"></i></div>
                <h4>{{ $activeBorrows ?? '0' }}</h4>
                <p>Sedang Dipinjam</p>
            </div>
            <div class="stat-card">
                <div class="stat-icon" style="color:#b8860b;"><i class="fas fa-star"></i></div>
                <h4>{{ number_format($avgRating ?? 0, 1) }}</h4>
                <p>Rating Rata-rata</p>
            </div>
        </div>

        <!-- Buku Terbaru -->
        <h3 class="section-heading">
            <i class="fas fa-history"></i> Buku-Buku Terbaru
            <a href="{{ route('books.catalog') }}">Lihat Semua &rarr;</a>
        </h3>

        <div class="book-grid">
            @forelse($latestBooks ?? [] as $book)
                <div class="book-card">
                    <div class="book-cover">
                       @if(!empty($book->cover))
    <img src="{{ str_starts_with($book->cover, 'assets/') ? asset($book->cover) : asset('storage/' . $book->cover) }}"
                                 alt="{{ $book->title }}"
                                 onerror="this.parentElement.innerHTML='<div class=\'book-cover-fallback\'><i class=\'fas fa-book\'></i></div>'">
                        @else
                            <div class="book-cover-fallback">
                                <i class="fas fa-book"></i>
                            </div>
                        @endif
                    </div>
                    <div class="book-info">
                        <h5 title="{{ $book->title }}">{{ $book->title }}</h5>
                        <p class="author">{{ $book->author }}</p>
                        <div class="book-meta">
                            <div class="book-rating">
                                <i class="fas fa-star"></i>
                                {{ number_format($book->average_rating ?? 4.5, 1) }}
                            </div>
                            <a href="{{ route('books.catalog') }}" class="btn-baca">pinjam</a>
                        </div>
                    </div>
                </div>
            @empty
                {{-- Fallback jika belum ada data buku --}}
                @for($i = 0; $i < 5; $i++)
                    <div class="book-card">
                        <div class="book-cover">
                            <div class="book-cover-fallback">
                                <i class="fas fa-book"></i>
                            </div>
                        </div>
                        <div class="book-info">
                            <h5>Judul Buku</h5>
                            <p class="author">Penulis Buku</p>
                            <div class="book-meta">
                                <div class="book-rating"><i class="fas fa-star"></i> 4.5</div>
                                <span class="btn-baca" style="opacity:0.4;cursor:default;">pinjam</span>
                            </div>
                        </div>
                    </div>
                @endfor
            @endforelse
        </div>

        <!-- Rekomendasi -->
        <h3 class="section-heading"><i class="fas fa-lightbulb"></i> Rekomendasi Untuk Anda</h3>
        <div class="rekomendasi-card">
            <div class="row">
                <div class="col-md-4 mb-4 mb-md-0">
                    <div class="rekomendasi-cover">
                        @if(!empty($recommendedBook) && !empty($recommendedBook->cover))
    <img src="{{ str_starts_with($recommendedBook->cover, 'assets/') ? asset($recommendedBook->cover) : asset('storage/' . $recommendedBook->cover) }}"
                                 alt="{{ $recommendedBook->title }}"
                                 onerror="this.parentElement.innerHTML='<div class=\'rekomendasi-cover-fallback\'><i class=\'fas fa-book\'></i></div>'">
                        @else
                            <div class="rekomendasi-cover-fallback">
                                <i class="fas fa-book"></i>
                            </div>
                        @endif
                    </div>
                </div>
                <div class="col-md-8 rekomendasi-text" style="display:flex;flex-direction:column;justify-content:center;padding-left:36px;">
                    <div class="rekomendasi-badge"><i class="fas fa-lightbulb"></i> Pilihan Editor</div>
                    <h4>{{ $recommendedBook->title ?? 'Rekomendasi Spesial' }}</h4>
                    <p>
                        {{ $recommendedBook->description ?? 'Berdasarkan riwayat membaca dan preferensi Anda, kami merekomendasikan buku ini sebagai pilihan terbaik minggu ini. Buku ini telah mendapat ribuan ulasan positif dari pembaca di seluruh Indonesia.' }}
                    </p>
                    <div class="btn-group-custom">
                        @if(!empty($recommendedBook))
                            <a href="{{ route('books.borrow', $recommendedBook->id) }}" class="btn-primary-custom">
                                    <i class="fas fa-book-open"></i> Pinjam Sekarang
                                </a>
                        @else
                            <a href="{{ route('books.catalog') }}" class="btn-primary-custom">
                                <i class="fas fa-book-open"></i> Lihat Katalog
                            </a>
                        @endif
                        <a href="{{ route('books.catalog') }}" class="btn-secondary-custom">
                            <i class="fas fa-bookmark"></i> Jelajahi
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Review Section -->
        <div class="review-section">
            <h3 class="section-heading">
                <i class="fas fa-star"></i> Ulasan Pembaca
                <a href="{{ route('reviews.index') }}">Semua Ulasan &rarr;</a>
            </h3>

            <div class="review-grid">
                @forelse($latestReviews ?? [] as $review)
                    <div class="review-card">
                        <div class="review-header">
                            <div class="review-avatar"><i class="fas fa-user"></i></div>
                            <div class="review-meta">
                                <div class="reviewer-name">{{ $review->user->name ?? 'Pengguna' }}</div>
                                <div class="review-book">{{ $review->book->title ?? '' }} — {{ $review->book->author ?? '' }}</div>
                            </div>
                            <div class="review-stars">
                                @for($s = 1; $s <= 5; $s++)
                                    {{ $s <= ($review->rating ?? 5) ? '★' : '☆' }}
                                @endfor
                            </div>
                        </div>
                        <p class="review-text">{{ $review->comment }}</p>
                        <div class="review-date">
                            <i class="fas fa-clock" style="margin-right:5px;"></i>
                            {{ \Carbon\Carbon::parse($review->created_at)->translatedFormat('d F Y') }}
                        </div>
                    </div>
                @empty
                    <!-- Fallback review statis jika belum ada data -->
                    <div class="review-card">
                        <div class="review-header">
                            <div class="review-avatar"><i class="fas fa-user"></i></div>
                            <div class="review-meta">
                                <div class="reviewer-name">Andi Pratama</div>
                                <div class="review-book">Bumi Manusia — Pramoedya</div>
                            </div>
                            <div class="review-stars">★★★★★</div>
                        </div>
                        <p class="review-text">Buku yang luar biasa. Pramoedya berhasil menggambarkan perjuangan dan keberanian dengan bahasa yang sangat indah. Wajib dibaca semua orang Indonesia.</p>
                        <div class="review-date"><i class="fas fa-clock" style="margin-right:5px;"></i>20 April 2025</div>
                    </div>

                    <div class="review-card">
                        <div class="review-header">
                            <div class="review-avatar"><i class="fas fa-user"></i></div>
                            <div class="review-meta">
                                <div class="reviewer-name">Sari Dewi</div>
                                <div class="review-book">Laskar Pelangi — Andrea Hirata</div>
                            </div>
                            <div class="review-stars">★★★★★</div>
                        </div>
                        <p class="review-text">Cerita yang sangat menginspirasi. Kisah tentang semangat dan mimpi anak-anak Belitung ini membuat saya menangis dan tersenyum di waktu yang bersamaan.</p>
                        <div class="review-date"><i class="fas fa-clock" style="margin-right:5px;"></i>18 April 2025</div>
                    </div>

                    <div class="review-card">
                        <div class="review-header">
                            <div class="review-avatar"><i class="fas fa-user"></i></div>
                            <div class="review-meta">
                                <div class="reviewer-name">Rizal Maulana</div>
                                <div class="review-book">Negeri 5 Menara — A. Fuadi</div>
                            </div>
                            <div class="review-stars">★★★★☆</div>
                        </div>
                        <p class="review-text">Motivasi dalam setiap halaman. Perjalanan spiritual dan akademis yang diceritakan dengan sangat menyentuh. Salah satu novel terbaik yang pernah saya baca.</p>
                        <div class="review-date"><i class="fas fa-clock" style="margin-right:5px;"></i>15 April 2025</div>
                    </div>
                @endforelse
            </div>

            <!-- CTA Tulis Ulasan -->
            <div class="review-cta">
                <div class="review-cta-text">
                    <h5><i class="fas fa-pen" style="margin-right:8px;color:#c9a84c;"></i>Bagikan Pendapat Anda</h5>
                    <p>Sudah selesai membaca buku? Tulis ulasan dan bantu pembaca lain menemukan buku terbaik mereka.</p>
                </div>
                <a href="{{ route('reviews.create') }}" class="btn-primary-custom">
                    <i class="fas fa-star"></i> Tulis Ulasan
                </a>
            </div>
        </div>

    </div><!-- /main-content -->
</div><!-- /page-layout -->

<!-- Footer -->
<footer class="site-footer">
    <div class="footer-grid">

        <!-- Brand -->
        <div class="footer-brand">
            <h3><i class="fas fa-book-open" style="margin-right:10px;"></i>Perpustakaan Online</h3>
            <p>Platform perpustakaan digital terpercaya. Temukan ribuan buku dari berbagai genre dan penulis terbaik Indonesia dan dunia.</p>
            <div class="footer-socials">
                <a href="#" class="social-btn"><i class="fab fa-facebook-f"></i></a>
                <a href="#" class="social-btn"><i class="fab fa-instagram"></i></a>
                <a href="#" class="social-btn"><i class="fab fa-twitter"></i></a>
                <a href="#" class="social-btn"><i class="fab fa-youtube"></i></a>
            </div>
        </div>

        <!-- Navigasi -->
        <div class="footer-col">
            <h4>Navigasi</h4>
            <ul>
                <li><a href="{{ route('books.catalog') }}"><i class="fas fa-chevron-right"></i> Katalog Buku</a></li>
                <li><a href="{{ route('user.borrows') }}"><i class="fas fa-chevron-right"></i> Riwayat Peminjaman</a></li>
                <li><a href="{{ route('reviews.index') }}"><i class="fas fa-chevron-right"></i> Ulasan Buku</a></li>
                <li><a href="#"><i class="fas fa-chevron-right"></i> Tentang Kami</a></li>
            </ul>
        </div>

        <!-- Bantuan -->
        <div class="footer-col">
            <h4>Bantuan</h4>
            <ul>
                <li><a href="#"><i class="fas fa-chevron-right"></i> FAQ</a></li>
                <li><a href="#"><i class="fas fa-chevron-right"></i> Cara Meminjam</a></li>
                <li><a href="#"><i class="fas fa-chevron-right"></i> Kebijakan Privasi</a></li>
                <li><a href="#"><i class="fas fa-chevron-right"></i> Syarat & Ketentuan</a></li>
            </ul>
        </div>

        <!-- Kontak -->
        <div class="footer-col footer-contact-col">
            <h4>Hubungi Kami</h4>

            <div class="footer-contact-item">
                <div class="contact-icon"><i class="fas fa-envelope"></i></div>
                <div class="contact-detail">
                    <div class="label">Email</div>
                    <div class="value"><a href="mailto:perpustakaan@email.com">perpustakaan@email.com</a></div>
                </div>
            </div>

            <div class="footer-contact-item">
                <div class="contact-icon"><i class="fas fa-phone-alt"></i></div>
                <div class="contact-detail">
                    <div class="label">Telepon</div>
                    <div class="value"><a href="tel:+6221123456">(021) 1234-5678</a></div>
                </div>
            </div>

            <div class="footer-contact-item">
                <div class="contact-icon"><i class="fas fa-map-marker-alt"></i></div>
                <div class="contact-detail">
                    <div class="label">Alamat</div>
                    <div class="value">Jl. Perpustakaan No. 1, Jakarta Pusat, 10110</div>
                </div>
            </div>

            <div class="footer-contact-item">
                <div class="contact-icon"><i class="fas fa-clock"></i></div>
                <div class="contact-detail">
                    <div class="label">Jam Operasional</div>
                    <div class="value">Senin – Jumat, 08.00 – 17.00 WIB</div>
                </div>
            </div>
        </div>

    </div>

    <div class="footer-bottom">
        <span>&copy; {{ date('Y') }} Perpustakaan Online. Semua hak dilindungi.</span>
        <span>Dibuat dengan <i class="fas fa-heart" style="color:#c9a84c;margin:0 3px;"></i> untuk para pembaca Indonesia</span>
    </div>
</footer>

<script>
    // Hamburger sidebar
    const btn = document.getElementById('hamburgerBtn');
    const drawer = document.getElementById('sidebarDrawer');
    const overlay = document.getElementById('sidebarOverlay');

    function openSidebar() { drawer.classList.add('open'); overlay.classList.add('visible'); btn.classList.add('open'); }
    function closeSidebar() { drawer.classList.remove('open'); overlay.classList.remove('visible'); btn.classList.remove('open'); }

    btn.addEventListener('click', () => { drawer.classList.contains('open') ? closeSidebar() : openSidebar(); });
    overlay.addEventListener('click', closeSidebar);

    // Current date
    const dateEl = document.getElementById('currentDate');
    if (dateEl) {
        const opts = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
        dateEl.textContent = new Date().toLocaleDateString('id-ID', opts);
    }
</script>

@endsection