<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perpustakaan Novel Bandung • After Rain</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(145deg, #d6dce5 0%, #c2ccd9 100%);
            font-family: 'Segoe UI', 'Poppins', 'Inter', 'Garamond', serif;
            padding: 35px 25px;
            position: relative;
        }

        body::before {
            content: "";
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: repeating-linear-gradient(135deg, rgba(100,120,140,0.05) 0px, rgba(100,120,140,0.05) 2px, transparent 2px, transparent 8px);
            pointer-events: none;
            z-index: 0;
        }

        /* Tab mode */
        .mode-tabs {
            max-width: 1100px;
            margin: 0 auto 25px auto;
            display: flex;
            gap: 18px;
            justify-content: center;
            position: relative;
            z-index: 10;
        }

        .mode-tab {
            background: rgba(245, 240, 230, 0.9);
            backdrop-filter: blur(8px);
            border: 1px solid #b7b09c;
            padding: 10px 28px;
            border-radius: 60px;
            font-weight: 600;
            cursor: pointer;
            color: #0c3b6f;
            transition: 0.2s;
        }

        .mode-tab.active {
            background: #0c3b6f;
            color: #f2e8cf;
            border-color: #a7c5a3;
            box-shadow: 0 6px 14px rgba(0,0,0,0.15);
        }

        /* Action buttons sejajar di bawah tab */
        .action-row {
            max-width: 1100px;
            margin: 0 auto 30px auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            position: relative;
            z-index: 10;
        }

        .btn-rain {
            padding: 12px 26px;
            border: none;
            border-radius: 50px;
            font-weight: 600;
            cursor: pointer;
            font-family: inherit;
            transition: 0.3s;
            background: #0c3b6f;
            color: #f3efdf;
            backdrop-filter: blur(4px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.2);
        }

        .btn-rain:hover {
            transform: translateY(-3px);
            background: #0c3b6f;
        }

        .btn-back {
            background: #5a4d33;
        }
        .btn-back:hover {
            background: #3e3422;
        }

        /* ========== NOTA STYLE ========== */
        .nota-card {
            max-width: 700px;
            margin: 0 auto 40px auto;
            background: #fefaf0;
            border-radius: 28px;
            box-shadow: 0 20px 35px -10px rgba(28, 32, 28, 0.3);
            overflow: hidden;
            border: 1px solid #ddd2b6;
            position: relative;
            z-index: 5;
        }

        .nota-header {
            background: linear-gradient(105deg, #0c3b6f 0%, #0c3b6f 100%);
            padding: 28px 30px;
            text-align: center;
            position: relative;
        }

        .nota-header::after {
            content: "☕ after rain";
            position: absolute;
            bottom: 8px;
            right: 20px;
            font-size: 10px;
            opacity: 0.5;
            color: #dcd0a4;
            letter-spacing: 1px;
        }

        .library-name {
            font-size: 26px;
            font-weight: 700;
            color: #f2e3bc;
            letter-spacing: 1px;
        }

        .library-name span {
            font-style: italic;
            font-weight: 300;
            font-size: 18px;
        }

        .library-sub {
            font-size: 12px;
            color: #cfd8b6;
            margin-top: 6px;
        }

        .nota-body {
            padding: 28px 30px;
        }

        .info-line {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px dashed #e0d3bb;
        }

        .label {
            font-weight: 600;
            color: #5a4d33;
        }

        .value {
            color: #0c3b6f;
        }

        .status-rain {
            display: inline-block;
            padding: 5px 14px;
            border-radius: 40px;
            font-size: 12px;
            font-weight: 700;
        }

        .status-dipinjam {
            background: #e7e1cf;
            color: #8b6b3d;
            border-left: 3px solid #b8860b;
        }

        .status-kembali {
            background: #d7e5f1;
            color: #0c3b6f;
            border-left: 3px solid #0c3b6f;
        }

        .rain-table {
            width: 100%;
            margin: 25px 0;
            border-collapse: collapse;
        }

        .rain-table th {
            text-align: left;
            padding: 12px 8px;
            background: #f6efdf;
            color: #0c3b6f;
            font-weight: 600;
            border-bottom: 2px solid #dbcfa8;
        }

        .rain-table td {
            padding: 12px 8px;
            border-bottom: 1px solid #ede3cf;
            box-shadow: 0 20px 35px -8px (28, 28, 20, 0.3);
            box-shadow: 0 20px 35px -8px (28, 28, 20, 0.3);
            color: #0c3b6f;
        }

        .quote-area {
            margin-top: 30px;
            font-style: italic;
            font-size: 12px;
            text-align: center;
            color: #9b8c70;
            border-top: 1px dashed #e5d5ba;
            padding-top: 20px;
        }

        /* ========== REKAP STYLE ========== */
        .rekap-rain {
            max-width: 1300px;
            margin: 20px auto;
            background: #fefaeef5;
            backdrop-filter: blur(2px);
            border-radius: 32px;
            box-shadow: 0 20px 35px -8px rgba(28, 28, 20, 0.3);
            border: 1px solid #ccc297;
            overflow: hidden;
        }

        .rekap-header {
            background: linear-gradient(120deg, #0c3b6f, #0c3b6f);
            padding: 28px 35px;
            color: #fcf3da;
        }

        .rekap-header h2 {
            font-size: 28px;
            font-weight: 600;
        }

        .rekap-header h2 i {
            font-style: italic;
            font-weight: 300;
            font-size: 20px;
        }

        .filter-info {
            background: #f2ecd9;
            padding: 14px 35px;
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            font-size: 13px;
            color: #0c3b6f;
            border-bottom: 1px solid #e2d6bd;
        }

        .stat-row {
            display: flex;
            gap: 20px;
            padding: 30px 35px;
            background: #fffaf0;
            flex-wrap: wrap;
            border-bottom: 1px solid #e7ddc6;
        }

        .stat-rain {
            background: #f6f0e2;
            padding: 14px 24px;
            border-radius: 28px;
            min-width: 140px;
            border-left: 6px solid #a7b89e;
        }

        .stat-rain .stat-label {
            font-size: 11px;
            text-transform: uppercase;
            color: #0c3b6f;
        }

        .stat-rain .stat-number {
            font-size: 32px;
            font-weight: 800;
            color: #0c3b6f;
        }

        .table-rain {
            width: 100%;
            border-collapse: collapse;
        }

        .table-rain th {
            background: #efe6d3;
            padding: 14px 12px;
            text-align: left;
            color: #0c3b6f;
            font-weight: 700;
        }

        .table-rain td {
            padding: 13px 12px;
            border-bottom: 1px solid #e3d8c2;
        }

        .rekap-footer {
            background: #0c3b6f;
            padding: 20px 35px;
            color: #c7c9aa;
            font-size: 11px;
            display: flex;
            justify-content: space-between;
        }

        /* mode switch */
        .mode-nota, .mode-rekap {
            display: none;
        }
        .mode-nota.active-mode, .mode-rekap.active-mode {
            display: block;
        }

        @media print {
            body {
                background: white;
                padding: 0;
            }
            .mode-tabs, .action-row {
                display: none;
            }
            .nota-card, .rekap-rain {
                box-shadow: none;
                border: 1px solid #ccc;
            }
            body::before {
                display: none;
            }
            .status-rain {
                border: 1px solid #aaa;
            }
        }
    </style>
</head>
<body>

<div class="mode-tabs">
    <div class="mode-tab active" onclick="setRainMode('nota')">📖 Nota Peminjaman · Sastra</div>
    <div class="mode-tab" onclick="setRainMode('rekap')">🌧️ Laporan After Rain · Rekap</div>
</div>

<!-- TOMBOL SEJAJAR DI BAWAH TAB -->
<div class="action-row">
    <a href="{{ route('petugas.dashboard') }}" class="btn-rain btn-back" style="text-decoration: none; display: inline-block;">← Kembali ke Dashboard Petugas</a>
    <button class="btn-rain" onclick="window.print()">🖨️ Cetak / Simpan PDF</button>
</div>

<!-- ========== NOTA PEMINJAMAN ========= -->
<div class="mode-nota active-mode" id="modeNotaRain">
    <div class="nota-card">
        <div class="nota-header">
            <div class="library-name">📘 PERPUSTAKAAN <span>"Novel Bandung"</span></div>
            <div class="library-sub">Jl. Cihampelas No. 89 · Kopi, Hujan, dan Cerita</div>
        </div>
        <div class="nota-body">
            @if(isset($noteBorrow) && $noteBorrow)
                <div class="info-line"><span class="label">📅 Tanggal Pinjam</span><span class="value">{{ optional($noteBorrow->borrowed_at) ? \Carbon\Carbon::parse($noteBorrow->borrowed_at)->translatedFormat('d F Y H:i') : '-' }}</span></div>
                <div class="info-line"><span class="label">⏳ Jatuh Tempo</span><span class="value">{{ $noteBorrow->return_date ? \Carbon\Carbon::parse($noteBorrow->return_date)->translatedFormat('d F Y') : '-' }}</span></div>
                <div class="info-line"><span class="label">🌧️ Status</span><span class="value"><span class="status-rain {{ $noteBorrow->status == 'dipinjam' ? 'status-dipinjam' : 'status-kembali' }}">{{ $noteBorrow->status }}</span></span></div>
                <div class="info-line"><span class="label">👤 Peminjam</span><span class="value">{{ $noteBorrow->user->name ?? '—' }}</span></div>
                <div class="info-line"><span class="label">🎭 Komunitas</span><span class="value">{{ $noteBorrow->user->community ?? '-' }}</span></div>

                <table class="rain-table">
                    <thead><tr><th>Kode</th><th>Judul Novel</th><th>Penulis</th><th>Jml</th></tr></thead>
                    <tbody>
                        <tr>
                            <td>{{ $noteBorrow->book->code ?? '-' }}</td>
                            <td><i>{{ $noteBorrow->book->title ?? ($noteBorrow->book->name ?? '-') }}</i></td>
                            <td>{{ $noteBorrow->book->author ?? '-' }}</td>
                            <td>1 eks</td>
                        </tr>
                    </tbody>
                </table>

                <div class="quote-area">
                    “Dan setelah hujan, buku selalu mengerti cara merangkai sunyi.” <br>— Perpustakaan Novel Bandung
                </div>

                <div style="display: flex; justify-content: space-between; margin-top: 35px;">
                    <div><div style="border-top: 1px solid #aa9f7e; width: 150px; margin-bottom: 6px;"></div>Peminjam,<br>{{ $noteBorrow->user->name ?? '' }}</div>
                    <div><div style="border-top: 1px solid #aa9f7e; width: 150px; margin-bottom: 6px;"></div>Pustakawan,<br>Mbak Dewi (Senja)</div>
                </div>
            @else
                <div class="info-line"><span class="label">Tidak ada nota untuk ditampilkan.</span></div>
            @endif
        </div>
    </div>

    <div class="nota-card">
    <div class="nota-header" style="background: linear-gradient(105deg, #0c3b6f, #274466);">
        <div class="library-name">☕ SLIP PENGEMBALIAN</div>
        <div class="library-sub">"setelah hujan, cerita kembali ke rak"</div>
    </div>
    <div class="nota-body">
        @if(isset($noteBorrow) && $noteBorrow)
            <div class="info-line"><span class="label">📆 Tanggal Kembali</span><span class="value">{{ $noteBorrow->returned_at ? \Carbon\Carbon::parse($noteBorrow->returned_at)->translatedFormat('d F Y H:i') : '-' }}</span></div>
            <div class="info-line"><span class="label">🍂 Denda</span><span class="value">Rp 0 (tepat waktu)</span></div>
            <div class="info-line"><span class="label">📖 Status</span><span class="value"><span class="status-rain status-kembali">{{ $noteBorrow->status }}</span></span></div>
            <div class="info-line"><span class="label">👤 Nama</span><span class="value">{{ $noteBorrow->user->name ?? '—' }}</span></div>
            <table class="rain-table">
                <thead><tr><th>Kode</th><th>Novel</th><th>Penulis</th><th>Jml</th></tr></thead>
                <tbody>
                    <tr>
                        <td>{{ $noteBorrow->book->code ?? '-' }}</td>
                        <td><i>{{ $noteBorrow->book->title ?? ($noteBorrow->book->name ?? '-') }}</i></td>
                        <td>{{ $noteBorrow->book->author ?? '-' }}</td>
                        <td>1 eks</td>
                    </tr>
                </tbody>
            </table>
            <div class="quote-area">"Buku yang dikembalikan membawa cerita baru."</div>
            <div style="display: flex; justify-content: space-between; margin-top: 35px;">
                <div><div style="border-top: 1px solid #aa9f7e; width: 150px; margin-bottom: 6px;"></div>Peminjam,<br>{{ $noteBorrow->user->name ?? '' }}</div>
                <div><div style="border-top: 1px solid #aa9f7e; width: 150px; margin-bottom: 6px;"></div>Pustakawan,<br>Mbak Dewi (Senja)</div>
            </div>
        @else
            <div class="info-line"><span class="label">Tidak ada data pengembalian.</span></div>
        @endif
    </div>
</div>

<!-- ========== LAPORAN REKAP ========= -->
<div class="mode-rekap" id="modeRekapRain">
    <div class="rekap-rain">
        <div class="rekap-header">
            <h2>🌦️ LAPORAN SIRKULASI <i>· after rain edition</i></h2>
            <p style="margin-top: 8px; opacity:0.8;">Periode: April 2026 · Bandung雨后</p>
        </div>
        <div class="filter-info">
            <span>📅 1 April - 30 April 2026</span>
            <span>👤 Pustakawan: Acan (Shift Sore)</span>
            <span>🍃 Dicetak saat gerimis: 29 April 2026</span>
        </div>
        <div class="stat-row">
            <div class="stat-rain"><div class="stat-label">Total Peminjaman</div><div class="stat-number">{{ $totalBorrows ?? 0 }}</div></div>
            <div class="stat-rain"><div class="stat-label">Sedang Dibaca</div><div class="stat-number">{{ $totalActive ?? 0 }}</div></div>
            <div class="stat-rain"><div class="stat-label">Sudah Kembali</div><div class="stat-number">{{ $totalReturned ?? 0 }}</div></div>
            <div class="stat-rain"><div class="stat-label">Terlambat (denda)</div><div class="stat-number">{{ $totalLate ?? 0 }}</div></div>
            <div class="stat-rain"><div class="stat-label">Total Denda</div><div class="stat-number">Rp {{ number_format($totalFine ?? 0, 0, ',', '.') }}</div></div>
        </div>
        <div style="overflow-x: auto; padding: 0 5px;">
            <table class="table-rain">
                <thead>
                    <tr><th>No</th><th>Tgl Pinjam</th><th>Tgl Kembali</th><th>Peminjam</th><th>Judul Novel</th><th>Status</th><th>Denda</th></tr>
                </thead>
                <tbody>
                    @forelse($borrows as $index => $borrow)
                        @php
                            $status = $borrow->status ?? '';
                            $statusClass = 'status-dipinjam';
                            if (in_array($status, ['dikembalikan', 'kembali'])) $statusClass = 'status-kembali';
                            if (in_array($status, ['terlambat', 'ditolak', 'menunggu_kembali'])) $statusClass = 'status-terlambat';
                            $borrowedAt = optional($borrow->borrowed_at) ? \Carbon\Carbon::parse($borrow->borrowed_at)->format('d M Y') : '-';
                            $returnedAt = optional($borrow->returned_at) ? \Carbon\Carbon::parse($borrow->returned_at)->format('d M Y') : ($borrow->return_date ? \Carbon\Carbon::parse($borrow->return_date)->format('d M Y') : '-');
                            $fine = $borrow->fine ?? 0;
                        @endphp
                        <tr>
                            <td><a href="?borrow_id={{ $borrow->id }}" style="text-decoration:none;color:inherit">{{ $index + 1 }}</a></td>
                            <td>{{ $borrowedAt }}</td>
                            <td>{{ $returnedAt }}</td>
                            <td>{{ $borrow->user->name ?? '—' }}</td>
                            <td>{{ $borrow->book->title ?? ($borrow->book->name ?? '—') }}</td>
                            <td><span class="status-rain {{ $statusClass }}">{{ $status }}</span></td>
                            <td>{{ $fine ? 'Rp ' . number_format($fine, 0, ',', '.') : '-' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="7" style="text-align:center;">Tidak ada data peminjaman</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="rekap-footer">
            <div>🍂 "Setelah hujan, cerita yang terpinjam kembali ke rak"</div>
            <div>Dicetak dari sistem Perpus Novel Bandung | Aksara & Kopi</div>
        </div>
    </div>
</div>

<script>
    function setRainMode(mode) {
        const notaDiv = document.getElementById('modeNotaRain');
        const rekapDiv = document.getElementById('modeRekapRain');
        const tabs = document.querySelectorAll('.mode-tab');
        
        if(mode === 'nota') {
            notaDiv.classList.add('active-mode');
            rekapDiv.classList.remove('active-mode');
            tabs[0].classList.add('active');
            tabs[1].classList.remove('active');
        } else {
            notaDiv.classList.remove('active-mode');
            rekapDiv.classList.add('active-mode');
            tabs[0].classList.remove('active');
            tabs[1].classList.add('active');
        }
    }
</script>

</body>
</html>