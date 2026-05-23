@extends('layouts.app')
@section('title', 'Data Buku - Petugas')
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
.page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 22px; }
.page-header h2 { font-size: 22px; color: #0c3b6f; }
.btn-back { background: #0c3b6f; color: #fff; padding: 9px 22px; border-radius: 8px; text-decoration: none; font-size: 13px; font-weight: 700; transition: background .2s; }
.btn-back:hover { background: #0a3060; color: #fff; }

.table-wrap { background: #1e3a6e; border-radius: 12px; overflow: hidden; box-shadow: 0 6px 20px rgba(0,0,0,.2); }
table { width: 100%; border-collapse: collapse; }
thead { background: #163260; }
thead th { color: #c9a84c; font-size: 12px; font-weight: 700; letter-spacing: 1px; text-transform: uppercase; padding: 14px 16px; text-align: left; }
tbody tr { border-bottom: 1px solid rgba(255,255,255,.08); transition: background .2s; }
tbody tr:hover { background: rgba(255,255,255,.05); }
tbody td { padding: 12px 16px; color: #fff; font-size: 13.5px; vertical-align: middle; }
.cover-thumb { width: 42px; height: 52px; object-fit: cover; border-radius: 4px; }
.no-cover { width: 42px; height: 52px; background: rgba(255,255,255,.1); border-radius: 4px; display: flex; align-items: center; justify-content: center; font-size: 18px; }
.badge { padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 700; }
.badge-available { background: rgba(93,214,122,.15); color: #5dd67a; }
.badge-unavailable { background: rgba(240,100,100,.15); color: #f06464; }

@media (max-width: 768px) { .main-content { padding: 20px; } .topbar { padding: 0 20px; } .topbar-search { display: none; } }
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
    <a href="{{ route('petugas.book') }}" class="sidebar-link active"><i class="fas fa-book"></i> Data Buku</a>
    <a href="{{ route('petugas.borrows') }}" class="sidebar-link"><i class="fas fa-book-reader"></i> Peminjaman &amp; Pengembalian</a>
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
    <div class="page-header">
        <h2>Daftar Buku</h2>
        <a href="{{ route('petugas.dashboard') }}" class="btn-back">← Kembali ke Dashboard</a>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Cover</th><th>Judul</th><th>Penulis</th><th>Kategori</th><th>Penerbit</th><th>Stok</th><th>Status</th>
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
                    <td>{{ $book->category->name ?? '-' }}</td>
                    <td>{{ $book->publisher ?? '-' }}</td>
                    <td>{{ $book->stock }}</td>
                    <td>
                        <span class="badge {{ $book->status === 'available' ? 'badge-available' : 'badge-unavailable' }}">
                            {{ $book->status === 'available' ? 'Tersedia' : 'Tidak Tersedia' }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" style="text-align:center;color:rgba(255,255,255,.5);padding:30px;">Belum ada buku.</td></tr>
                @endforelse
            </tbody>
        </table>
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
