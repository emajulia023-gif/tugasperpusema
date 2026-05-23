@extends('layouts.app')

@section('title', 'Riwayat Peminjaman')
@section('hideNavbar')
@endsection

@section('content')

<style>
    * { box-sizing: border-box; margin: 0; padding: 0; }

    body {
        background: #f4f1eb;
        font-family: 'Georgia', serif;
        color: #0c3b6f;
        min-height: 100vh;
    }

    /* ── Topbar ── */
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
    }

    /* ── Sidebar (tidak berubah) ── */
    .sidebar-overlay {
        position: fixed;
        inset: 0;
        background: rgba(0,0,0,0.5);
        z-index: 200;
        opacity: 0;
        pointer-events: none;
        transition: opacity 0.3s;
    }
    .sidebar-overlay.visible { opacity: 1; pointer-events: all; }
    .sidebar-drawer {
        position: fixed;
        top: 0; left: 0;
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

    /* ── Main Content ── */
    .main-content {
        padding: 40px 52px;
        max-width: 1200px;
        margin: 0 auto;
    }

    /* Header */
    .page-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 28px;
    }
    .page-header h2 {
        font-size: 26px;
        font-weight: 700;
        color: #0c3b6f;
        font-family: 'Georgia', serif;
    }
    .btn-kembali {
        background: #0c3b6f;
        color: #fff;
        border: none;
        padding: 10px 24px;
        border-radius: 7px;
        font-size: 13px;
        font-family: 'Georgia', serif;
        cursor: pointer;
        text-decoration: none;
        transition: background 0.2s;
    }
    .btn-kembali:hover { background: #0a2f5a; color: #fff; text-decoration: none; }

    /* Stat Cards */
    .stat-row {
        background: #0c3b6f;
        border-radius: 12px;
        padding: 22px 32px;
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 0;
        margin-bottom: 28px;
    }
    .stat-item {
        display: flex;
        align-items: center;
        gap: 16px;
        padding: 0 20px;
        border-right: 1px solid rgba(201,168,76,0.2);
    }
    .stat-item:first-child { padding-left: 0; }
    .stat-item:last-child { border-right: none; }
    .stat-icon-wrap {
        width: 48px; height: 48px;
        border-radius: 50%;
        border: 2px solid #c9a84c;
        display: flex; align-items: center; justify-content: center;
        color: #c9a84c;
        font-size: 18px;
        flex-shrink: 0;
    }
    .stat-label { font-size: 11px; color: #7a7060; margin-bottom: 4px; letter-spacing: 0.03em; }
    .stat-value { font-size: 22px; font-weight: 700; color: #e8dfc8; font-family: 'Georgia', serif; line-height: 1; }
    .stat-unit { font-size: 12px; color: #a89970; margin-top: 2px; }

    /* Table Card */
    .table-card {
        background: #0c3b6f;
        border-radius: 14px;
        overflow-x: auto;
    }
    .borrow-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 680px;
    }
    .borrow-table thead tr {
        border-bottom: 1px solid rgba(201,168,76,0.3);
    }
    .borrow-table th {
        padding: 16px 18px;
        font-size: 13px;
        font-weight: 700;
        color: #c9a84c;
        text-align: left;
        letter-spacing: 0.04em;
        font-family: 'Georgia', serif;
    }
    .borrow-table td {
        padding: 14px 18px;
        font-size: 13px;
        color: #e8dfc8;
        border-bottom: 1px solid rgba(255,255,255,0.05);
        vertical-align: middle;
    }
    .borrow-table tbody tr:last-child td { border-bottom: none; }
    .borrow-table tbody tr:hover td { background: rgba(201,168,76,0.04); }

    /* Book cell */
    .book-cell {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .book-thumb {
        width: 44px;
        height: 58px;
        border-radius: 5px;
        overflow: hidden;
        flex-shrink: 0;
        background: rgba(201,168,76,0.1);
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .book-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .book-thumb i { color: #c9a84c; font-size: 18px; }
    .book-info {
        line-height: 1.4;
    }
    .book-title {
        font-size: 13px;
        font-weight: 700;
        color: #e8dfc8;
        font-family: 'Georgia', serif;
    }
    .book-author {
        font-size: 11px;
        color: #7a7060;
        margin-top: 2px;
    }

    /* Date styling */
    .date-main { font-size: 13px; color: #e8dfc8; line-height: 1.3; }
    .date-due-ok  { font-size: 11px; color: #6ee7b7; margin-top: 3px; }
    .date-due-warn { font-size: 11px; color: #fbbf24; margin-top: 3px; }
    .date-due-late { font-size: 11px; color: #f87171; margin-top: 3px; }

    /* Buttons proof */
    .proof-group {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        align-items: center;
    }
    .btn-proof {
        background: rgba(201,168,76,0.1);
        border: 1px solid rgba(201,168,76,0.4);
        color: #c9a84c;
        padding: 5px 10px;
        border-radius: 6px;
        font-size: 11px;
        text-decoration: none;
        font-family: 'Georgia', serif;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        transition: all 0.2s;
        white-space: nowrap;
    }
    .btn-proof:hover { background: rgba(201,168,76,0.2); color: #c9a84c; text-decoration: none; }
    .btn-return-proof {
        border-color: rgba(42,122,94,0.4);
        color: #6ee7b7;
    }
    .btn-return-proof:hover { background: rgba(42,122,94,0.2); }

    /* Action button */
    .btn-kembalikan {
        background: rgba(42,122,94,0.2);
        border: 1px solid rgba(42,122,94,0.4);
        color: #6ee7b7;
        padding: 6px 14px;
        border-radius: 6px;
        font-size: 11px;
        cursor: pointer;
        font-family: 'Georgia', serif;
        transition: all 0.2s;
    }
    .btn-kembalikan:hover { background: rgba(42,122,94,0.35); }

    .text-selesai { color: #5a5248; font-size: 12px; }
    .text-ditolak  { color: #f87171; font-size: 12px; }

    .empty-row td {
        text-align: center;
        color: #5a5248;
        padding: 40px;
        font-size: 14px;
    }

    .alert-success {
        background: rgba(42,122,94,0.15);
        border: 1px solid rgba(42,122,94,0.3);
        border-radius: 8px;
        padding: 12px 18px;
        color: #6ee7b7;
        font-size: 13px;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    @media (max-width: 768px) {
        .main-content { padding: 24px 16px; }
        .stat-row { grid-template-columns: repeat(2, 1fr); gap: 16px; }
        .stat-item { border-right: none; padding: 0; }
    }
</style>

<!-- Topbar & Sidebar (sama seperti sebelumnya) -->
<div class="topbar">
    <button class="hamburger-btn" id="hamburgerBtn">
        <span></span><span></span><span></span>
    </button>
    <span class="topbar-title"><i class="fas fa-book-open" style="margin-right:8px;"></i>Perpustakaan Online</span>
</div>

<div class="sidebar-overlay" id="sidebarOverlay"></div>
<div class="sidebar-drawer" id="sidebarDrawer">
    <div class="sidebar-header">
        <h4><i class="fas fa-book-open" style="margin-right:8px;"></i>Navigasi</h4>
        <p>Perpustakaan Online</p>
    </div>
    <nav class="sidebar-nav">
        <div class="sidebar-section-label">Utama</div>
        <a href="{{ route('dashboard') }}" class="sidebar-link">
            <i class="fas fa-home"></i> Dashboard
        </a>
        <a href="{{ route('books.catalog') }}" class="sidebar-link">
            <i class="fas fa-th-large"></i> Katalog Buku
        </a>
        <a href="{{ route('user.borrows') }}" class="sidebar-link active">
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

<!-- Main Content -->
<div class="main-content">

    <div class="page-header">
        <h2><i class="fas fa-history" style="margin-right:10px;"></i>Riwayat Peminjaman</h2>
        <a href="{{ route('dashboard') }}" class="btn-kembali">Kembali</a>
    </div>

    @if(session('success'))
        <div class="alert-success">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
        </div>
    @endif

    @php
        // Tampilkan SEMUA status, termasuk menunggu
        $filteredBorrows = $borrows;

        $total      = $borrows->count();
        $dipinjam   = $borrows->where('status', 'dipinjam')->count();
        $selesai    = $borrows->where('status', 'dikembalikan')->count();
        $terlambat  = $borrows->where('status', 'dipinjam')
                              ->filter(fn($b) => $b->return_date && \Carbon\Carbon::parse($b->return_date)->isPast())
                              ->count();
    @endphp

    <div class="stat-row">
        <div class="stat-item">
            <div class="stat-icon-wrap"><i class="fas fa-book"></i></div>
            <div>
                <div class="stat-label">Total peminjaman</div>
                <div class="stat-value">{{ $total }}</div>
                <div class="stat-unit">Buku</div>
            </div>
        </div>
        <div class="stat-item">
            <div class="stat-icon-wrap"><i class="fas fa-hourglass-half"></i></div>
            <div>
                <div class="stat-label">Sedang Dipinjam</div>
                <div class="stat-value">{{ $dipinjam }}</div>
                <div class="stat-unit">Buku</div>
            </div>
        </div>
        <div class="stat-item">
            <div class="stat-icon-wrap"><i class="fas fa-check-circle"></i></div>
            <div>
                <div class="stat-label">Selesai</div>
                <div class="stat-value">{{ $selesai }}</div>
                <div class="stat-unit">Buku</div>
            </div>
        </div>
        <div class="stat-item">
            <div class="stat-icon-wrap"><i class="fas fa-calendar-times"></i></div>
            <div>
                <div class="stat-label">Terlambat</div>
                <div class="stat-value">{{ $terlambat }}</div>
                <div class="stat-unit">Buku</div>
            </div>
        </div>
    </div>

    <div class="table-card">
        <table class="borrow-table">
            <thead>
                <tr>
                    <th>Buku</th>
                    <th>Dipinjam</th>
                    <th>Jatuh Tempo</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($filteredBorrows as $borrow)
                @php
                    $returnDate = $borrow->return_date ? \Carbon\Carbon::parse($borrow->return_date) : null;
                    $daysLeft   = $returnDate ? now()->diffInDays($returnDate, false) : null;

                    // Cek apakah user sudah pernah ulas buku ini
                    $sudahUlas = \App\Models\Review::where('user_id', Auth::id())
                                    ->where('book_id', $borrow->book_id)
                                    ->exists();
                @endphp
                <tr>
                    <td>
                        <div class="book-cell">
                            <div class="book-thumb">
                                @if(!empty($borrow->book->cover))
                                    <img src="{{ str_starts_with($borrow->book->cover, 'assets/') ? asset($borrow->book->cover) : asset('storage/' . $borrow->book->cover) }}"
                                         alt="{{ $borrow->book->title }}">
                                @else
                                    <i class="fas fa-book"></i>
                                @endif
                            </div>
                            <div class="book-info">
                                <div class="book-title">{{ $borrow->book->title }}</div>
                                <div class="book-author">{{ $borrow->book->author }}</div>
                            </div>
                        </div>
                    </td>

                    <td>
                        <div class="date-main">
                            {{ $borrow->borrowed_at ? \Carbon\Carbon::parse($borrow->borrowed_at)->format('d M Y') : '-' }}
                        </div>
                    </td>

                    <td>
                        @if($returnDate)
                            <div class="date-main">{{ $returnDate->format('d M Y') }}</div>
                            @if($borrow->status === 'dipinjam')
                                @if($daysLeft > 3)
                                    <div class="date-due-ok">{{ $daysLeft }} hari lagi</div>
                                @elseif($daysLeft >= 0)
                                    <div class="date-due-warn">{{ $daysLeft }} hari lagi</div>
                                @else
                                    <div class="date-due-late">Terlambat {{ abs($daysLeft) }} hari</div>
                                @endif
                            @endif
                        @else
                            <span style="color:#5a5248;">-</span>
                        @endif
                    </td>

                    {{-- Kolom Status --}}
                    <td>
                        @if($borrow->status === 'menunggu')
                            <span style="background:rgba(251,191,36,0.15);color:#fbbf24;padding:4px 10px;border-radius:20px;font-size:11px;font-weight:600;">
                                <i class="fas fa-clock"></i> Menunggu
                            </span>
                        @elseif($borrow->status === 'dipinjam')
                            <span style="background:rgba(96,165,250,0.15);color:#60a5fa;padding:4px 10px;border-radius:20px;font-size:11px;font-weight:600;">
                                <i class="fas fa-book-reader"></i> Dipinjam
                            </span>
                        @elseif($borrow->status === 'menunggu_kembali')
                            <span style="background:rgba(167,139,250,0.15);color:#a78bfa;padding:4px 10px;border-radius:20px;font-size:11px;font-weight:600;">
                                <i class="fas fa-hourglass-half"></i> Menunggu Konfirmasi
                            </span>
                        @elseif($borrow->status === 'dikembalikan')
                            <span style="background:rgba(110,231,183,0.15);color:#6ee7b7;padding:4px 10px;border-radius:20px;font-size:11px;font-weight:600;">
                                <i class="fas fa-check-circle"></i> Selesai
                            </span>
                        @elseif($borrow->status === 'ditolak')
                            <span style="background:rgba(248,113,113,0.15);color:#f87171;padding:4px 10px;border-radius:20px;font-size:11px;font-weight:600;">
                                <i class="fas fa-times-circle"></i> Ditolak
                            </span>
                        @endif
                    </td>

                    {{-- Kolom Aksi --}}
                    <td>
                        <div style="display:flex;flex-direction:column;gap:6px;">
                            @if($borrow->status === 'dipinjam')
                                <form action="{{ route('borrows.return', $borrow) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn-kembalikan">
                                        <i class="fas fa-undo-alt"></i> Kembalikan
                                    </button>
                                </form>

                            @elseif($borrow->status === 'dikembalikan')
                                {{-- Tombol cetak bukti --}}
                                <a href="{{ route('borrows.print', $borrow) }}" class="btn-proof">
                                    <i class="fas fa-receipt"></i> Bukti
                                </a>
                                {{-- Tombol ulas — hanya jika belum pernah ulas buku ini --}}
                                @if(!$sudahUlas)
                                    <a href="{{ route('reviews.create') }}?book_id={{ $borrow->book_id }}" class="btn-proof" style="border-color:rgba(251,191,36,0.4);color:#fbbf24;">
                                        <i class="fas fa-star"></i> Ulas
                                    </a>
                                @else
                                    <span style="font-size:11px;color:#5a5248;"><i class="fas fa-check"></i> Sudah diulas</span>
                                @endif

                            @elseif($borrow->status === 'menunggu')
                                <span style="color:#7a7060;font-size:11px;">Menunggu verifikasi admin</span>

                            @elseif($borrow->status === 'menunggu_kembali')
                                <span style="color:#a78bfa;font-size:11px;"><i class="fas fa-hourglass-half"></i> Menunggu konfirmasi</span>

                            @elseif($borrow->status === 'ditolak')
                                <span style="color:#f87171;font-size:11px;"><i class="fas fa-times"></i> Ditolak</span>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr class="empty-row">
                    <td colspan="5">
                        <i class="fas fa-book" style="font-size:28px;color:#5a5248;display:block;margin-bottom:10px;"></i>
                        Belum ada riwayat peminjaman.
                        <br><a href="{{ route('books.catalog') }}" style="color:#c9a84c;font-size:13px;margin-top:8px;display:inline-block;">Lihat Katalog →</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<script>
    const btn     = document.getElementById('hamburgerBtn');
    const drawer  = document.getElementById('sidebarDrawer');
    const overlay = document.getElementById('sidebarOverlay');

    function openSidebar()  { drawer.classList.add('open');    overlay.classList.add('visible');    btn.classList.add('open'); }
    function closeSidebar() { drawer.classList.remove('open'); overlay.classList.remove('visible'); btn.classList.remove('open'); }

    btn.addEventListener('click', () => drawer.classList.contains('open') ? closeSidebar() : openSidebar());
    overlay.addEventListener('click', closeSidebar);
</script>

@endsection