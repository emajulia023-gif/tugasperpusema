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
            color: #2c3a2b;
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
            background: #e0f0e0;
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
            color: #4d3e2b;
            font-weight: 600;
            border-bottom: 2px solid #dbcfa8;
        }

        .rain-table td {
            padding: 12px 8px;
            border-bottom: 1px solid #ede3cf;
            color: #3a2e1e;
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
            color: #4f4a36;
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
            color: #7f6e51;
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
            color: #3b2f1f;
            font-weight: 700;
        }

        .table-rain td {
            padding: 13px 12px;
            border-bottom: 1px solid #e3d8c2;
        }

        .rekap-footer {
            background: #242c1f;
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
            <div class="info-line"><span class="label">📅 Tanggal Pinjam</span><span class="value">26 April 2026 · 15:30 WIB</span></div>
            <div class="info-line"><span class="label">⏳ Jatuh Tempo</span><span class="value">3 Mei 2026 · Senja</span></div>
            <div class="info-line"><span class="label">🌧️ Status</span><span class="value"><span class="status-rain status-dipinjam">sedang dibaca · after rain</span></span></div>
            <div class="info-line"><span class="label">👤 Peminjam</span><span class="value">Kirana Maharani · NIM 2101023</span></div>
            <div class="info-line"><span class="label">🎭 Komunitas</span><span class="value">Bandung Literary Club</span></div>

            <table class="rain-table">
                <thead><tr><th>Kode</th><th>Judul Novel</th><th>Penulis</th><th>Jml</th></tr></thead>
                <tbody>
                    <tr><td>NV-014</td><td><i>Pulang - Perih</i></td><td>Leila S. Chudori</td><td>1 eks</td></tr>
                    <tr><td>NV-089</td><td><i>Hujan Bulan Juni</i></td><td>Sapardi Djoko Damono</td><td>1 eks</td></tr>
                    <tr><td>NV-112</td><td><i>Cantik Itu Luka</i></td><td>Eka Kurniawan</td><td>1 eks</td></tr>
                </tbody>
            </table>

            <div class="quote-area">
                “Dan setelah hujan, buku selalu mengerti cara merangkai sunyi.” <br>— Perpustakaan Novel Bandung
            </div>

            <div style="display: flex; justify-content: space-between; margin-top: 35px;">
                <div><div style="border-top: 1px solid #aa9f7e; width: 150px; margin-bottom: 6px;"></div>Peminjam,<br>Kirana M.</div>
                <div><div style="border-top: 1px solid #aa9f7e; width: 150px; margin-bottom: 6px;"></div>Pustakawan,<br>Mbak Dewi (Senja)</div>
            </div>
        </div>
    </div>

    <div class="nota-card">
        <div class="nota-header" style="background: linear-gradient(105deg, #325533, #1d3a1a);">
            <div class="library-name">☕ SLIP PENGEMBALIAN</div>
            <div class="library-sub">"setelah hujan, cerita kembali ke rak"</div>
        </div>
        <div class="nota-body">
            <div class="info-line"><span class="label">📆 Tanggal Kembali</span><span class="value">29 April 2026 · 11:20</span></div>
            <div class="info-line"><span class="label">🍂 Denda</span><span class="value">Rp 0 (tepat waktu)</span></div>
            <div class="info-line"><span class="label">📖 Status</span><span class="value"><span class="status-rain status-kembali">kembali & aman</span></span></div>
            <div class="info-line"><span class="label">Nama</span><span class="value">Rangga Aditya</span></div>
            <table class="rain-table">
                <thead><tr><th>Kode</th><th>Novel</th><th>Kondisi</th></tr></thead>
                <tbody><tr><td>NV-204</td><td><i>Laut Bercerita</i></td><td>sampul basah kena hujan? 😌 maaf</td></tr></tbody>
            </table>
            <div class="quote-area">“Buku yang dikembalikan membawa cerita baru.”</div>
        </div>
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
            <div class="stat-rain"><div class="stat-label">Total Peminjaman</div><div class="stat-number">42</div></div>
            <div class="stat-rain"><div class="stat-label">Sedang Dibaca</div><div class="stat-number">14</div></div>
            <div class="stat-rain"><div class="stat-label">Sudah Kembali</div><div class="stat-number">26</div></div>
            <div class="stat-rain"><div class="stat-label">Terlambat (denda)</div><div class="stat-number">2</div></div>
            <div class="stat-rain"><div class="stat-label">Total Denda</div><div class="stat-number">Rp 48.000</div></div>
        </div>
        <div style="overflow-x: auto; padding: 0 5px;">
            <table class="table-rain">
                <thead>
                    <tr><th>No</th><th>Tgl Pinjam</th><th>Tgl Kembali</th><th>Peminjam</th><th>Judul Novel</th><th>Status</th><th>Denda</th></tr>
                </thead>
                <tbody>
                    <tr><td>1</td><td>01 Apr 2026</td><td>05 Apr</td><td>Aisyah</td><td>Bumi Manusia</td><td><span class="status-rain status-kembali">kembali</span></td><td>0</td></tr>
                    <tr><td>2</td><td>03 Apr</td><td>-</td><td>Bima</td><td>Anak Semua Bangsa</td><td><span class="status-rain status-dipinjam">dipinjam</span></td><td>-</td></tr>
                    <tr><td>3</td><td>07 Apr</td><td>12 Apr</td><td>Citra</td><td>Ronggeng Dukuh Paruk</td><td><span class="status-rain status-kembali">kembali</span></td><td>0</td></tr>
                    <tr><td>4</td><td>10 Apr</td><td>-</td><td>Dimas</td><td>Hujan (Tere Liye)</td><td><span class="status-rain status-dipinjam">dipinjam</span></td><td>-</td></tr>
                    <tr><td>5</td><td>14 Apr</td><td>19 Apr</td><td>Elang</td><td>Negeri 5 Menara</td><td><span class="status-rain status-kembali">kembali</span></td><td>0</td></tr>
                    <tr><td>6</td><td>17 Apr</td><td>23 Apr</td><td>Fina</td><td>Laskar Pelangi</td><td><span class="status-rain status-kembali">kembali</span></td><td>0</td></tr>
                    <tr><td>7</td><td>20 Apr</td><td>-</td><td>Gilang</td><td>Perahu Kertas</td><td><span class="status-rain status-dipinjam">dipinjam</span></td><td>-</td></tr>
                    <tr><td>8</td><td>22 Apr</td><td>28 Apr</td><td>Hani</td><td>Dilan 1990</td><td><span class="status-rain status-kembali">kembali</span></td><td>0</td></tr>
                    <tr><td>9</td><td>25 Apr</td><td>-</td><td>Ika</td><td>Orang-Orang Biasa</td><td><span class="status-rain status-dipinjam">dipinjam</span></td><td>-</td></tr>
                    <tr><td>10</td><td>27 Apr</td><td>-</td><td>Juno</td><td>Rindu (Tere Liye)</td><td><span class="status-rain status-terlambat">terlambat</span></td><td>Rp 24.000</td></tr>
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