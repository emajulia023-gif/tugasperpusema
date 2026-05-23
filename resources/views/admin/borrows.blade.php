@extends('layouts.admin')

@section('title', 'Kelola Peminjaman')

@section('content')
<style>
    .app-wrapper { width: 100%; padding: 20px 40px; }
    .header {
        background: linear-gradient(135deg, #1a3a5c 0%, #0f2a44 100%);
        color: #fff;
        padding: 16px 20px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 20px;
        box-shadow: 0 4px 16px rgba(26,58,92,0.2);
    }
    .header-icon { font-size: 26px; }
    .header-text { flex: 1; }
    .title-wrapper { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; }
    .header-text .title { font-size: 16px; font-weight: 600; }
    .header-text .subtitle { font-size: 12px; opacity: 0.75; margin-top: 6px; }
    .btn-back {
        background: rgba(255,255,255,0.15);
        border: 1px solid rgba(255,255,255,0.25);
        color: #fff;
        padding: 6px 14px;
        border-radius: 8px;
        font-size: 12px;
        text-decoration: none;
    }
    .btn-back:hover { background: rgba(255,255,255,0.28); color: #fff; }
    .stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px; margin-bottom: 20px; }
    .stat-card {
        background: #fff;
        border: 1px solid #e8eaed;
        border-radius: 10px;
        padding: 16px;
        text-align: center;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    }
    .stat-number { font-size: 28px; font-weight: 700; color: #1a3a5c; }
    .stat-label { font-size: 12px; color: #6b7280; margin-top: 4px; }
    .table-section {
        background: #fff;
        border: 1px solid #e8eaed;
        border-radius: 12px;
        padding: 20px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    }
    .section-title { font-size: 15px; font-weight: 600; color: #1a3a5c; margin-bottom: 4px; }
    .section-sub { font-size: 12px; color: #6b7280; margin-bottom: 16px; }
    .table-wrapper { overflow-x: auto; }
    table { width: 100%; border-collapse: collapse; font-size: 13px; min-width: 900px; }
    thead th {
        text-align: left;
        padding: 10px 12px;
        color: #6b7280;
        font-weight: 600;
        font-size: 12px;
        border-bottom: 2px solid #e8eaed;
        background: #f9fafb;
        text-transform: uppercase;
    }
    tbody td { padding: 12px; border-bottom: 1px solid #f3f4f6; vertical-align: middle; color: #374151; }
    tbody tr:last-child td { border-bottom: none; }
    tbody tr:hover { background: #f9fafb; }
    .badge {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
    }
    .badge-menunggu         { background: #fef3c7; color: #92400e; }
    .badge-dipinjam         { background: #dbeafe; color: #1e40af; }
    .badge-menunggu_kembali { background: #ede9fe; color: #5b21b6; }
    .badge-dikembalikan     { background: #d1fae5; color: #065f46; }
    .badge-ditolak          { background: #fee2e2; color: #991b1b; }
    .btn {
        border: none;
        padding: 6px 12px;
        border-radius: 7px;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        transition: opacity 0.15s;
        display: inline-block;
        text-align: center;
    }
    .btn-success { background: #059669; color: #fff; }
    .btn-success:hover { background: #047857; }
    .btn-danger  { background: #dc2626; color: #fff; }
    .btn-danger:hover  { background: #b91c1c; }
    .btn-teal    { background: #0d9488; color: #fff; }
    .btn-teal:hover    { background: #0f766e; }
    .user-cell { display: flex; align-items: center; gap: 10px; }
    .book-cover {
        width: 34px; height: 44px;
        background: linear-gradient(135deg, #1a3a5c, #2563eb);
        border-radius: 4px;
        display: flex; align-items: center; justify-content: center;
        font-size: 16px; flex-shrink: 0;
        overflow: hidden;
    }
    .book-cover img { width: 100%; height: 100%; object-fit: cover; }
    .user-name { font-weight: 600; font-size: 13px; color: #1a1a2e; }
    .book-title-small { font-size: 11px; color: #9ca3af; margin-top: 2px; }
    .alert-success {
        background: #d1fae5; border: 1px solid #6ee7b7;
        color: #065f46; padding: 12px 16px; border-radius: 8px;
        margin-bottom: 16px; font-size: 13px;
    }
    .alert-error {
        background: #fee2e2; border: 1px solid #fca5a5;
        color: #991b1b; padding: 12px 16px; border-radius: 8px;
        margin-bottom: 16px; font-size: 13px;
    }
    .btn-group { display: flex; gap: 6px; flex-wrap: wrap; }
    @media (max-width: 768px) {
        .app-wrapper { padding: 20px 16px; }
        .stats-grid { grid-template-columns: repeat(2, 1fr); }
    }
</style>

<div class="app-wrapper">

    <div class="header">
        <div class="header-icon">📚</div>
        <div class="header-text">
            <div class="title-wrapper">
                <span class="title">Kelola Peminjaman & Pengembalian Buku</span>
                <a href="{{ route('admin.dashboard') }}" class="btn-back">← Kembali ke Dashboard</a>
            </div>
            <div class="subtitle">Pantau dan verifikasi seluruh aktivitas peminjaman buku pengguna.</div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert-success">✅ {{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert-error">
            @foreach($errors->all() as $e) <div>❌ {{ $e }}</div> @endforeach
        </div>
    @endif

    @php
        $total           = $borrows->count();
        $dipinjam        = $borrows->where('status', 'dipinjam')->count();
        $dikembalikan    = $borrows->where('status', 'dikembalikan')->count();
        $menunggu        = $borrows->where('status', 'menunggu')->count();
        $menungguKembali = $borrows->where('status', 'menunggu_kembali')->count();
    @endphp

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-number">{{ $total }}</div>
            <div class="stat-label">Total Peminjaman</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">{{ $menunggu }}</div>
            <div class="stat-label">Menunggu Verifikasi</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">{{ $dipinjam }}</div>
            <div class="stat-label">Sedang Dipinjam</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">{{ $menungguKembali }}</div>
            <div class="stat-label">Menunggu Konfirmasi Kembali</div>
        </div>
    </div>

    <div class="table-section">
        <div class="section-title">Riwayat Peminjaman</div>
        <div class="section-sub">Daftar lengkap transaksi peminjaman seluruh pengguna</div>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Peminjam & Buku</th>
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
                                        <img src="{{ str_starts_with($borrow->book->cover, 'assets/') ? asset($borrow->book->cover) : asset('storage/' . $borrow->book->cover) }}"
                                             alt="{{ $borrow->book->title }}">
                                    @else
                                        📖
                                    @endif
                                </div>
                                <div>
                                    <div class="user-name">{{ $borrow->user->name }}</div>
                                    <div class="book-title-small">
                                        {{ $borrow->book->title }} — {{ $borrow->book->author }}
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td>
                            {{ $borrow->borrowed_at ? \Carbon\Carbon::parse($borrow->borrowed_at)->format('d M Y') : '-' }}
                        </td>
                        <td>
                            @if($borrow->return_date)
                                @php
                                    $due      = \Carbon\Carbon::parse($borrow->return_date);
                                    $daysLeft = now()->diffInDays($due, false);
                                @endphp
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
                            @else
                                -
                            @endif
                        </td>
                        <td>
                            @php
                                $badgeMap = [
                                    'menunggu'         => ['cls' => 'badge-menunggu',         'label' => 'Menunggu Verifikasi'],
                                    'dipinjam'         => ['cls' => 'badge-dipinjam',         'label' => 'Dipinjam'],
                                    'menunggu_kembali' => ['cls' => 'badge-menunggu_kembali', 'label' => 'Menunggu Konfirmasi'],
                                    'dikembalikan'     => ['cls' => 'badge-dikembalikan',     'label' => 'Dikembalikan'],
                                    'ditolak'          => ['cls' => 'badge-ditolak',          'label' => 'Ditolak'],
                                ];
                                $badge = $badgeMap[$borrow->status] ?? ['cls' => 'badge-menunggu', 'label' => $borrow->status];
                            @endphp
                            <span class="badge {{ $badge['cls'] }}">{{ $badge['label'] }}</span>
                        </td>
                        <td>
                            <div class="btn-group">
                                @if($borrow->status === 'menunggu')
                                    {{-- Verifikasi Peminjaman --}}
                                    <form action="{{ route('admin.borrows.approve', $borrow) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-success">✓ Setujui</button>
                                    </form>
                                    <form action="{{ route('admin.borrows.reject', $borrow) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-danger">✗ Tolak</button>
                                    </form>

                                @elseif($borrow->status === 'menunggu_kembali')
                                    {{-- Konfirmasi Pengembalian --}}
                                    <form action="{{ route('admin.borrows.confirmReturn', $borrow) }}" method="POST">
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
@endsection