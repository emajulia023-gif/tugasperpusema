@extends('layouts.app')
@section('title', 'Peminjaman & Pengembalian - Petugas')
@section('hideNavbar')
@endsection

@section('content')
<style>
* { margin: 0; padding: 0; box-sizing: border-box; }
body { background: #f5f1ea; font-family: 'Georgia', serif; color: #0c3b6f; }

.topbar { position: sticky; top: 0; z-index: 999; height: 74px; background: #0c3b6f; border-bottom: 2px solid rgba(201,168,76,0.20); display: flex; align-items: center; padding: 0 40px; gap: 18px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
.hamburger-btn { width: 48px; height: 48px; border: none; background: rgba(248,249,250,0.89); border: 1px solid rgba(250,250,249,0.94); border-radius: 14px; display: flex; flex-direction: column; justify-content: center; align-items: center; gap: 5px; cursor: pointer; transition: .3s; }
.hamburger-btn:hover { background: rgba(34,85,143,0.15); }
.hamburger-btn span { width: 22px; height: 2px; background: #0c3b6f; border-radius: 10px; transition: .3s; }
.hamburger-btn.open span:nth-child(1) { transform: translateY(7px) rotate(45deg); }
.hamburger-btn.open span:nth-child(2) { opacity: 0; }
.hamburger-btn.open span:nth-child(3) { transform: translateY(-7px) rotate(-45deg); }
.topbar-title { font-size: 21px; font-weight: 700; color: #f1ddb0; display: flex; align-items: center; gap: 10px; }
.role-badge { background: rgba(12,59,111,0.10); border: 1px solid rgba(237,245,253,0.25); color: #dde3eb; padding: 6px 15px; border-radius: 30px; font-size: 11px; display: flex; align-items: center; gap: 6px; }
.topbar-right { margin-left: auto; display: flex; align-items: center; gap: 18px; }
.topbar-search { width: 250px; height: 44px; border: 1px solid rgba(244,249,255,0.98); background: rgba(255,255,255,0.84); border-radius: 12px; padding: 0 18px; color: #0c3b6f; outline: none; }
.topbar-search::placeholder { color: #0c3b6f; }
.topbar-user { display: flex; align-items: center; gap: 10px; color: rgb(240,239,238); font-size: 14px; }
.user-dot { width: 38px; height: 38px; border-radius: 50%; border: 1px solid #f3f5f8; display: flex; align-items: center; justify-content: center; color: #e8edf1; }

.sidebar-overlay { position: fixed; inset: 0; background: rgba(0,0,0,0.55); z-index: 999; opacity: 0; pointer-events: none; transition: .3s; }
.sidebar-overlay.visible { opacity: 1; pointer-events: all; }
.sidebar-drawer { position: fixed; top: 0; left: 0; width: 320px; height: 100%; background: #0c3b6f; z-index: 9999; transform: translateX(-100%); transition: .35s; border-right: 1px solid rgba(12,59,111,0.2); display: flex; flex-direction: column; overflow-y: auto; }
.sidebar-drawer.open { transform: translateX(0); }
.sidebar-header { padding: 32px 28px; border-bottom: 1px solid rgba(12,59,111,0.08); }
.sidebar-header h4 { color: #e4eaf1; font-size: 20px; }
.sidebar-header p { color: #bccadf; margin-top: 6px; font-size: 13px; }
.sidebar-label { padding: 20px 28px 8px; color: #abc1dd; font-size: 11px; text-transform: uppercase; letter-spacing: .08em; }
.sidebar-link { display: flex; align-items: center; gap: 14px; padding: 14px 28px; color: #bcae88; text-decoration: none; font-size: 14px; transition: .2s; border-left: 3px solid transparent; }
.sidebar-link:hover, .sidebar-link.active { background: rgba(4,30,59,0.08); color: #f1ddb0; border-left: 3px solid #c9a84c; text-decoration: none; }
.sidebar-footer { margin-top: auto; padding: 24px 28px; border-top: 1px solid rgba(12,59,111,0.08); }

.main-content { padding: 40px; }
.header { background: linear-gradient(135deg, #1a3a5c 0%, #0f2a44 100%); color: #fff; padding: 16px 20px; border-radius: 12px; display: flex; align-items: center; gap: 12px; margin-bottom: 20px; box-shadow: 0 4px 16px rgba(26,58,92,0.2); }
.header-icon { font-size: 26px; }
.header-text { flex: 1; }
.title-wrapper { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; }
.header-text .title { font-size: 16px; font-weight: 600; }
.header-text .subtitle { font-size: 12px; opacity: 0.75; margin-top: 6px; }
.btn-back { background: rgba(255,255,255,0.15); border: 1px solid rgba(255,255,255,0.25); color: #fff; padding: 6px 14px; border-radius: 8px; font-size: 12px; text-decoration: none; }
.btn-back:hover { background: rgba(255,255,255,0.28); color: #fff; }

.stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px; margin-bottom: 20px; }
.stat-card { background: #fff; border: 1px solid #e8eaed; border-radius: 10px; padding: 16px; text-align: center; box-shadow: 0 2px 8px rgba(0,0,0,0.05); }
.stat-number { font-size: 28px; font-weight: 700; color: #1a3a5c; }
.stat-label { font-size: 12px; color: #6b7280; margin-top: 4px; }

.table-section { background: #fff; border: 1px solid #e8eaed; border-radius: 12px; padding: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); }
.section-title { font-size: 15px; font-weight: 600; color: #1a3a5c; margin-bottom: 4px; }
.section-sub { font-size: 12px; color: #6b7280; margin-bottom: 16px; }
.table-wrapper { overflow-x: auto; }
table { width: 100%; border-collapse: collapse; font-size: 13px; min-width: 900px; }
thead th { text-align: left; padding: 10px 12px; color: #6b7280; font-weight: 600; font-size: 12px; border-bottom: 2px solid #e8eaed; background: #f9fafb; text-transform: uppercase; }
tbody td { padding: 12px; border-bottom: 1px solid #f3f4f6; vertical-align: middle; color: #374151; }
tbody tr:last-child td { border-bottom: none; }
tbody tr:hover { background: #f9fafb; }

.badge { display: inline-block; padding: 4px 10px; border-radius: 20px; font-size: 11px; font-weight: 600; }
.badge-menunggu         { background: #fef3c7; color: #92400e; }
.badge-dipinjam         { background: #dbeafe; color: #1e40af; }
.badge-menunggu_kembali { background: #ede9fe; color: #5b21b6; }
.badge-dikembalikan     { background: #d1fae5; color: #065f46; }
.badge-ditolak          { background: #fee2e2; color: #991b1b; }

.btn { border: none; padding: 6px 12px; border-radius: 7px; font-size: 12px; font-weight: 600; cursor: pointer; transition: opacity 0.15s; display: inline-block; text-align: center; font-family: 'Georgia', serif; }
.btn-teal { background: #0d9488; color: #fff; }
.btn-teal:hover { background: #0f766e; }

.user-cell { display: flex; align-items: center; gap: 10px; }
.book-cover { width: 34px; height: 44px; background: linear-gradient(135deg, #1a3a5c, #2563eb); border-radius: 4px; display: flex; align-items: center; justify-content: center; font-size: 16px; flex-shrink: 0; overflow: hidden; }
.book-cover img { width: 100%; height: 100%; object-fit: cover; }
.user-name { font-weight: 600; font-size: 13px; color: #1a1a2e; }
.book-title-small { font-size: 11px; color: #9ca3af; margin-top: 2px; }

.alert-success { background: #d1fae5; border: 1px solid #6ee7b7; color: #065f46; padding: 12px 16px; border-radius: 8px; margin-bottom: 16px; font-size: 13px; }
.alert-error { background: #fee2e2; border: 1px solid #fca5a5; color: #991b1b; padding: 12px 16px; border-radius: 8px; margin-bottom: 16px; font-size: 13px; }
.btn-group { display: flex; gap: 6px; flex-wrap: wrap; }

@media (max-width: 768px) { .main-content { padding: 20px; } .stats-grid { grid-template-columns: repeat(2, 1fr); } .topbar { padding: 0 20px; } .topbar-search { display: none; } }
</style>

<div class="topbar">
    <button class="hamburger-btn" id="hamburgerBtn"><span></span><span></span><span></span></button>
    <div class="topbar-title"><i class="fas fa-book-open"></i> Perpustakaan Online</div>
    <div class="role-badge"><i class="fas fa-user-tie"></i> PETUGAS PANEL</div>
    <div class="topbar-right">
        <input type="text" class="topbar-search" placeholder="Cari data...">
        <div class="topbar-user">
            <div class="user-dot"><i class="fas fa-user-tie"></i></div>
            {{ Auth::user()->name }}
        </div>
    </div>
</div>

<div class="sidebar-overlay" id="sidebarOverlay"></div>
<div class="sidebar-drawer" id="sidebarDrawer">
    <div class="sidebar-header"><h4>Petugas Dashboard</h4><p>Perpustakaan Online</p></div>
    <div class="sidebar-label">Manajemen</div>
    <a href="{{ route('petugas.book') }}" class="sidebar-link"><i class="fas fa-book"></i> Data Buku</a>
    <a href="{{ route('petugas.borrows') }}" class="sidebar-link active"><i class="fas fa-book-reader"></i> Peminjaman &amp; Pengembalian</a>
    <div class="sidebar-label">Generate Laporan</div>
    <a href="{{ route('petugas.reports.books') }}" class="sidebar-link"><i class="fas fa-file-alt"></i> Laporan Buku</a>
    <a href="{{ route('petugas.reports.borrows') }}" class="sidebar-link"><i class="fas fa-file-invoice"></i> Laporan Peminjaman</a>
    <div class="sidebar-footer">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" style="background:none;border:none;color:#bcae88;cursor:pointer;font-size:14px;font-family:Georgia,serif;">
                <i class="fas fa-sign-out-alt"></i> Logout
            </button>
        </form>
    </div>
</div>

<div class="main-content">

    <div class="header">
        <div class="header-icon">📚</div>
        <div class="header-text">
            <div class="title-wrapper">
                <span class="title">Kelola Peminjaman &amp; Pengembalian Buku</span>
                <a href="{{ route('petugas.dashboard') }}" class="btn-back">← Kembali ke Dashboard</a>
            </div>
            <div class="subtitle">Konfirmasi pengembalian buku dari pengguna.</div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert-success">✅ {{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="alert-error">@foreach($errors->all() as $e)<div>❌ {{ $e }}</div>@endforeach</div>
    @endif

    @php
        $total           = $borrows->count();
        $dipinjam        = $borrows->where('status', 'dipinjam')->count();
        $dikembalikan    = $borrows->where('status', 'dikembalikan')->count();
        $menungguKembali = $borrows->where('status', 'menunggu_kembali')->count();
    @endphp

    <div class="stats-grid">
        <div class="stat-card"><div class="stat-number">{{ $total }}</div><div class="stat-label">Total Peminjaman</div></div>
        <div class="stat-card"><div class="stat-number">{{ $dipinjam }}</div><div class="stat-label">Sedang Dipinjam</div></div>
        <div class="stat-card"><div class="stat-number">{{ $dikembalikan }}</div><div class="stat-label">Sudah Dikembalikan</div></div>
        <div class="stat-card"><div class="stat-number">{{ $menungguKembali }}</div><div class="stat-label">Menunggu Konfirmasi Kembali</div></div>
    </div>

    <div class="table-section">
        <div class="section-title">Riwayat Peminjaman</div>
        <div class="section-sub">Daftar lengkap transaksi peminjaman seluruh pengguna</div>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Peminjam &amp; Buku</th>
                        <th>Tgl Pinjam</th>
                        <th>Jatuh Tempo</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($borrows as $borrow)
                    <tr>
                        <td>
                            <div class="user-cell">
                                <div class="book-cover">
                                    @if(!empty($borrow->book->cover))
                                        <img src="{{ str_starts_with($borrow->book->cover, 'assets/') ? asset($borrow->book->cover) : asset('storage/' . $borrow->book->cover) }}" alt="{{ $borrow->book->title }}">
                                    @else
                                        📖
                                    @endif
                                </div>
                                <div>
                                    <div class="user-name">{{ $borrow->user->name }}</div>
                                    <div class="book-title-small">{{ $borrow->book->title }} — {{ $borrow->book->author }}</div>
                                </div>
                            </div>
                        </td>
                        <td>{{ $borrow->borrowed_at ? \Carbon\Carbon::parse($borrow->borrowed_at)->format('d M Y') : '-' }}</td>
                        <td>
                            @if($borrow->return_date)
                                @php $due = \Carbon\Carbon::parse($borrow->return_date); $daysLeft = now()->diffInDays($due, false); @endphp
                                {{ $due->format('d M Y') }}
                                @if($borrow->status === 'dipinjam')
                                    @if($daysLeft < 0)
                                        <div style="font-size:11px;color:#dc2626;">Terlambat {{ abs($daysLeft) }} hari</div>
                                    @elseif($daysLeft <= 3)
                                        <div style="font-size:11px;color:#f59e0b;">{{ $daysLeft }} hari lagi</div>
                                    @else
                                        <div style="font-size:11px;color:#059669;">{{ $daysLeft }} hari lagi</div>
                                    @endif
                                @endif
                            @else -
                            @endif
                        </td>
                        <td>
                            @php
                                $badgeMap = ['menunggu'=>['cls'=>'badge-menunggu','label'=>'Menunggu Verifikasi'],'dipinjam'=>['cls'=>'badge-dipinjam','label'=>'Dipinjam'],'menunggu_kembali'=>['cls'=>'badge-menunggu_kembali','label'=>'Menunggu Konfirmasi'],'dikembalikan'=>['cls'=>'badge-dikembalikan','label'=>'Dikembalikan'],'ditolak'=>['cls'=>'badge-ditolak','label'=>'Ditolak']];
                                $badge = $badgeMap[$borrow->status] ?? ['cls'=>'badge-menunggu','label'=>$borrow->status];
                            @endphp
                            <span class="badge {{ $badge['cls'] }}">{{ $badge['label'] }}</span>
                        </td>
                        <td>
                            <div class="btn-group">
                                @if($borrow->status === 'menunggu_kembali')
                                    {{-- Petugas hanya bisa konfirmasi pengembalian --}}
                                    <form action="{{ route('petugas.borrows.confirmReturn', $borrow) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-teal">✓ Konfirmasi Kembali</button>
                                    </form>
                                @else
                                    <span style="color:#9ca3af;font-size:12px;">—</span>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" style="text-align:center;padding:40px;color:#9ca3af;">
                            <div style="font-size:40px;margin-bottom:10px;">📭</div>
                            Belum ada data peminjaman.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
const btn = document.getElementById("hamburgerBtn");
const drawer = document.getElementById("sidebarDrawer");
const overlay = document.getElementById("sidebarOverlay");
function openSidebar() { drawer.classList.add("open"); overlay.classList.add("visible"); btn.classList.add("open"); }
function closeSidebar() { drawer.classList.remove("open"); overlay.classList.remove("visible"); btn.classList.remove("open"); }
btn.addEventListener("click", () => drawer.classList.contains("open") ? closeSidebar() : openSidebar());
overlay.addEventListener("click", closeSidebar);
</script>
@endsection
