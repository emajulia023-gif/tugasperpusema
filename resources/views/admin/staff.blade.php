<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Petugas Sirkulasi • Perpustakaan Literature</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(145deg, #e4e9f0 0%, #d1d9e6 100%);
            font-family: 'Inter', 'Segoe UI', 'Poppins', system-ui, sans-serif;
            padding: 24px;
            position: relative;
        }

        /* Rain effect background */
        body::before {
            content: "";
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: repeating-linear-gradient(135deg, rgba(80,100,120,0.04) 0px, rgba(80,100,120,0.04) 2px, transparent 2px, transparent 8px);
            pointer-events: none;
            z-index: 0;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            position: relative;
            z-index: 2;
        }

        /* Header & Nav */
        .header {
            background: white;
            border-radius: 28px;
            padding: 20px 32px;
            margin-bottom: 28px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            border: 1px solid #e9e0cf;
        }

        .logo h1 {
            font-size: 24px;
            background: linear-gradient(135deg, #0c3b6f, #0c3b6f);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        .logo p {
            font-size: 12px;
            color: #8b7a66;
            font-style: italic;
        }

        .user-badge {
            display: flex;
            align-items: center;
            gap: 20px;
            background: #f8f6f0;
            padding: 8px 24px;
            border-radius: 60px;
        }
        .role-tag {
            background: #0c3b6f;
            color: white;
            padding: 6px 18px;
            border-radius: 40px;
            font-size: 12px;
            font-weight: 600;
        }
        .btn-logout {
            background: none;
            border: 1px solid #d4c5a8;
            padding: 8px 20px;
            border-radius: 40px;
            cursor: pointer;
        }

        /* Statistik harian */
        .stats-harian {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 20px;
            margin-bottom: 32px;
        }
        .stat-card {
            background: white;
            border-radius: 24px;
            padding: 18px 22px;
            border-left: 5px solid #0c3b6f;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        }
        .stat-label {
            font-size: 12px;
            text-transform: uppercase;
            color: #6b5c48;
        }
        .stat-number {
            font-size: 32px;
            font-weight: 800;
            color: #1e3a2f;
            margin-top: 6px;
        }

        /* Dua kolom: form transaksi + daftar transaksi */
        .two-columns {
            display: grid;
            grid-template-columns: 1fr 1.5fr;
            gap: 28px;
            margin-bottom: 32px;
        }
        @media (max-width: 900px) {
            .two-columns { grid-template-columns: 1fr; }
        }

        /* Card style */
        .card {
            background: white;
            border-radius: 28px;
            padding: 24px;
            border: 1px solid #e9e0cf;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        }
        .card h3 {
            font-size: 20px;
            margin-bottom: 20px;
            padding-bottom: 12px;
            border-bottom: 2px solid #efe3cb;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* Form */
        .form-group {
            margin-bottom: 18px;
        }
        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #4a3b28;
            margin-bottom: 6px;
        }
        .form-group input, .form-group select {
            width: 100%;
            padding: 12px 16px;
            border: 1px solid #e2d6c2;
            border-radius: 20px;
            font-family: inherit;
            background: #fefcf8;
        }
        .btn-primary {
            background: #0c3b6f;
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 40px;
            font-weight: 600;
            cursor: pointer;
            width: 100%;
        }
        .btn-secondary {
            background: #e8dfca;
            color: #4a3b28;
            border: none;
            padding: 10px 20px;
            border-radius: 40px;
            cursor: pointer;
        }

        /* Tabel transaksi */
        .transaction-table {
            width: 100%;
            border-collapse: collapse;
        }
        .transaction-table th, .transaction-table td {
            padding: 12px 8px;
            text-align: left;
            border-bottom: 1px solid #f0e7d8;
            font-size: 13px;
        }
        .transaction-table th {
            color: #6b5c48;
            font-weight: 600;
        }
        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 30px;
            font-size: 11px;
            font-weight: 600;
        }
        .status-dipinjam { background: #fff3e0; color: #e67e22; }
        .status-kembali { background: #e0f0e0; color: #0c3b6f; }
        .status-terlambat { background: #fee0e0; color: #c0392b; }
        .btn-sm {
            padding: 4px 12px;
            border-radius: 30px;
            font-size: 11px;
            border: none;
            cursor: pointer;
            margin: 2px;
        }
        .btn-cetak { background: #d4a017; color: white; }
        .btn-selesai { background: #0c3b6f; color: white; }

        /* Modal cetak */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 1000;
            justify-content: center;
            align-items: center;
        }
        .modal-content {
            background: white;
            border-radius: 28px;
            width: 500px;
            max-width: 90%;
            padding: 24px;
        }
        .print-area {
            font-family: 'Courier New', monospace;
            padding: 16px;
            border: 1px dashed #ccc;
            margin: 16px 0;
        }
        @media print {
            .modal, .btn-cetak, .btn-selesai, .header, .stats-harian, .two-columns > :first-child, .btn-logout {
                display: none;
            }
            .two-columns { display: block; }
            .card { box-shadow: none; border: 1px solid #ccc; }
            .print-area { border: none; }
        }
    </style>
</head>
<body>
<div class="container">
    <!-- Header -->
    <div class="header">
        <div class="logo">
            <h1>📚 Perpustakaan Literature</h1>
            <p>Jl. Perpustakaan No. 1, Jakarta Pusat · after rain</p>
        </div>
        <div class="user-badge">
            <span>👤 {{ auth()->user()->name ?? 'Admin' }} ({{ ucfirst(auth()->user()->role ?? 'admin') }})</span>
            <div class="role-tag">📖 {{ ucfirst(auth()->user()->role ?? 'admin') }}</div>
            <a href="{{ route('logout') }}" style="text-decoration: none;">
                <button class="btn-logout">Keluar</button>
            </a>
        </div>
    </div>

    <!-- Statistik Harian Petugas -->
    <div class="stats-harian">
        <div class="stat-card"><div class="stat-label">Transaksi Hari Ini</div><div class="stat-number" id="totalTransaksi">{{ $totalTransaksi ?? 0 }}</div></div>
        <div class="stat-card"><div class="stat-label">Dipinjam (Aktif)</div><div class="stat-number" id="totalDipinjam">{{ $totalDipinjam ?? 0 }}</div></div>
        <div class="stat-card"><div class="stat-label">Dikembalikan Hari Ini</div><div class="stat-number" id="totalKembali">{{ $totalKembali ?? 0 }}</div></div>
        <div class="stat-card"><div class="stat-label">Terlambat</div><div class="stat-number" id="totalTerlambat">{{ $totalTerlambat ?? 0 }}</div></div>
    </div>

    <!-- Dua Kolom: Daftar Petugas Terdaftar & Transaksi Hari Ini -->
    <div class="two-columns">
        <!-- Kolom Kiri: Daftar Petugas -->
        <div>
            <div class="card" style="margin-bottom: 28px;">
                <h3>👥 Petugas Terdaftar</h3>
                <div style="overflow-x:auto;">
                    <table class="transaction-table" style="min-width:100%;">
                        <thead>
                            <tr>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Terdaftar</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($staff as $person)
                                <tr>
                                    <td>{{ $person->name }}</td>
                                    <td>{{ $person->email }}</td>
                                    <td>{{ optional($person->created_at)->format('Y-m-d') }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="3" style="text-align:center;">Belum ada petugas terdaftar.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Daftar Transaksi Hari Ini -->
        <div class="card">
            <h3>📋 Transaksi Hari Ini</h3>
            <div style="overflow-x: auto;">
                <table class="transaction-table">
                    <thead>
                        <tr><th>Tanggal</th><th>Peminjam</th><th>Buku</th><th>Kode</th><th>Jatuh Tempo</th><th>Status</th><th>Aksi</th></tr>
                    </thead>
                    <tbody>
                        @forelse($transactions ?? [] as $t)
                            <tr>
                                <td>{{ optional($t->borrowed_at)->format('Y-m-d') }}</td>
                                <td>{{ $t->user->name ?? '—' }}</td>
                                <td>{{ $t->book->title ?? ($t->book->name ?? '—') }}</td>
                                <td>{{ $t->book->code ?? '-' }}</td>
                                <td>{{ $t->return_date ? \Carbon\Carbon::parse($t->return_date)->format('Y-m-d') : '-' }}</td>
                                <td><span class="status-badge {{ $t->status == 'dipinjam' ? 'status-dipinjam' : ($t->status == 'dikembalikan' ? 'status-kembali' : 'status-terlambat') }}">{{ ucfirst($t->status) }}</span></td>
                                <td>
                                    @if($t->status == 'dipinjam' || $t->status == 'menunggu_kembali')
                                        <form method="POST" action="{{ route('admin.borrows.confirmReturn', $t->id) }}" style="display:inline">
                                            @csrf
                                            <button class="btn-sm btn-selesai">✔ Kembalikan</button>
                                        </form>
                                    @endif
                                    <a class="btn-sm btn-cetak" href="{{ route('borrows.print', $t->id) }}">🖨️ Cetak</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" style="text-align:center">Tidak ada transaksi hari ini</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
</body>
</html>