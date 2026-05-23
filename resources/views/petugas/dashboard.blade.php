@extends('layouts.app')
@section('title', 'Dashboard Petugas - Perpustakaan Online')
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
.hero-card { background: #0c3b6f; border-radius: 18px; padding: 40px; margin-bottom: 30px; color: white; }
.hero-card h2 { color: rgb(176,223,241); margin-bottom: 10px; font-size: 28px; }
.hero-card p { color: #c7f0fa; line-height: 1.7; }
.stat-grid { display: grid; grid-template-columns: repeat(4,1fr); gap: 20px; }
.stat-card { background: white; border: 1px solid rgb(168,228,236); border-radius: 14px; padding: 28px; transition: .3s; }
.stat-card:hover { transform: translateY(-4px); box-shadow: 0 10px 25px rgba(0,0,0,0.05); }
.stat-card h3 { font-size: 30px; margin-bottom: 8px; color: #181511; }
.stat-card p { color: #8a7e66; font-size: 13px; }

@media(max-width: 768px) { .topbar-search { display: none; } .stat-grid { grid-template-columns: repeat(2,1fr); } .main-content { padding: 20px; } .topbar { padding: 0 20px; } }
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
    <div class="sidebar-header">
        <h4>Petugas Dashboard</h4>
        <p>Perpustakaan Online</p>
    </div>
    <div class="sidebar-label">Manajemen</div>
    <a href="{{ route('petugas.book') }}" class="sidebar-link"><i class="fas fa-book"></i> Data Buku</a>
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
    <div class="hero-card">
        <h2>Selamat Datang, {{ Auth::user()->name }}</h2>
        <p>Pantau dan kelola aktivitas peminjaman buku perpustakaan dengan mudah melalui dashboard petugas.</p>
    </div>
    <div class="stat-grid">
        <div class="stat-card"><h3>{{ $books }}</h3><p>Total Buku</p></div>
        <div class="stat-card"><h3>{{ $borrowed }}</h3><p>Sedang Dipinjam</p></div>
        <div class="stat-card"><h3>{{ $returned }}</h3><p>Dikembalikan</p></div>
        <div class="stat-card"><h3>{{ $users }}</h3><p>Total User</p></div>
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
