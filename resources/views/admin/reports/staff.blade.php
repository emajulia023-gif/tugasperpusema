<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Data Petugas • Perpustakaan Novel Bandung</title>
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

        /* Rain effect background */
        body::before {
            content: "";
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: repeating-linear-gradient(135deg, rgba(80,100,120,0.06) 0px, rgba(80,100,120,0.06) 2px, transparent 2px, transparent 8px);
            pointer-events: none;
            z-index: 0;
        }

        /* Action buttons */
        .action-bar {
            max-width: 1300px;
            margin: 0 auto 25px auto;
            display: flex;
            justify-content: flex-end;
            gap: 15px;
            flex-wrap: wrap;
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
            background: #082c52;
        }

        .btn-back {
            background: #5a4d33;
        }
        .btn-back:hover {
            background: #3e3422;
        }

        /* Main container */
        .petugas-container {
            max-width: 1300px;
            margin: 0 auto;
            background: #fefaf0f5;
            backdrop-filter: blur(2px);
            border-radius: 32px;
            box-shadow: 0 20px 35px -8px rgba(28, 28, 20, 0.3);
            border: 1px solid #ccc297;
            overflow: hidden;
            position: relative;
            z-index: 5;
        }

        /* Header premium */
        .petugas-header {
            background: linear-gradient(120deg, #0c3b6f, #1a4d7a);
            padding: 32px 40px;
            color: #fcf3da;
            position: relative;
        }

        .petugas-header::after {
            content: "☕ after rain • petugas setia";
            position: absolute;
            bottom: 12px;
            right: 35px;
            font-size: 11px;
            opacity: 0.6;
            font-style: italic;
        }

        .petugas-header h1 {
            font-size: 32px;
            font-weight: 700;
            letter-spacing: 1px;
        }

        .petugas-header h1 span {
            font-weight: 300;
            font-style: italic;
            font-size: 24px;
        }

        .petugas-header p {
            margin-top: 10px;
            opacity: 0.8;
            font-size: 13px;
        }

        /* Filter info */
        .filter-info {
            background: #f2ecd9;
            padding: 16px 40px;
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            font-size: 13px;
            color: #4f4a36;
            border-bottom: 1px solid #e2d6bd;
        }

        .filter-badge {
            background: #e8dfca;
            padding: 5px 14px;
            border-radius: 30px;
            font-size: 12px;
        }

        /* Statistik petugas */
        .stat-petugas {
            display: flex;
            gap: 22px;
            padding: 28px 40px;
            background: #fffaf0;
            flex-wrap: wrap;
            border-bottom: 1px solid #e7ddc6;
        }

        .stat-card-rain {
            background: #f6f0e2;
            padding: 16px 28px;
            border-radius: 28px;
            min-width: 150px;
            border-left: 6px solid #0c3b6f;
            transition: 0.2s;
        }

        .stat-card-rain .stat-label {
            font-size: 11px;
            text-transform: uppercase;
            color: #7f6e51;
            letter-spacing: 1px;
        }

        .stat-card-rain .stat-number {
            font-size: 34px;
            font-weight: 800;
            color: #0c3b6f;
            line-height: 1.2;
        }

        /* Table petugas */
        .table-wrapper {
            padding: 20px 40px 40px 40px;
            overflow-x: auto;
        }

        .table-petugas {
            width: 100%;
            border-collapse: collapse;
        }

        .table-petugas th {
            background: #efe6d3;
            padding: 16px 14px;
            text-align: left;
            color: #3b2f1f;
            font-weight: 700;
            font-size: 13px;
            border-bottom: 2px solid #d6c8aa;
        }

        .table-petugas td {
            padding: 15px 14px;
            border-bottom: 1px solid #e3d8c2;
            color: #3a2e1e;
            font-size: 14px;
        }

        /* Avatar & nama */
        .petugas-avatar {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .avatar-icon {
            width: 42px;
            height: 42px;
            background: linear-gradient(145deg, #dad0b8, #efe3cb);
            border-radius: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            color: #5e4a2e;
            font-size: 16px;
        }

        /* Badge status & role */
        .role-badge {
            padding: 6px 14px;
            border-radius: 40px;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
        }

        .role-librarian {
            background: #e8e0d0;
            color: #8b6b3d;
            border-left: 3px solid #b8860b;
        }

        .role-admin {
            background: #d9e0d3;
            color: #2d6a4f;
            border-left: 3px solid #2d6a4f;
        }

        .role-tech {
            background: #d6dfe8;
            color: #2c5f8a;
            border-left: 3px solid #2c5f8a;
        }

        .status-aktif {
            background: #e0f0e0;
            color: #2d6a4f;
            border-left: 3px solid #2d6a4f;
            padding: 4px 12px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 600;
        }

        .status-cuti {
            background: #fff0db;
            color: #c97e0a;
            border-left: 3px solid #e67e22;
            padding: 4px 12px;
            border-radius: 30px;
            font-size: 12px;
        }

        .status-nonaktif {
            background: #fee0e0;
            color: #c0392b;
            border-left: 3px solid #c0392b;
            padding: 4px 12px;
            border-radius: 30px;
            font-size: 12px;
        }

        /* Footer */
        .petugas-footer {
            background: #242c1f;
            padding: 22px 40px;
            color: #c7c9aa;
            font-size: 11px;
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
        }

        .signature-line {
            font-family: 'Courier New', monospace;
            margin-top: 8px;
            font-style: italic;
        }

        /* Print style */
        @media print {
            body {
                background: white;
                padding: 0;
                margin: 0;
            }
            .action-bar {
                display: none;
            }
            .petugas-container {
                box-shadow: none;
                border: 1px solid #ccc;
                margin: 0;
                border-radius: 0;
            }
            body::before {
                display: none;
            }
            .role-badge, .status-aktif, .status-cuti, .status-nonaktif {
                border: 1px solid #aaa;
                background: #f5f5f5 !important;
                color: black !important;
            }
        }
    </style>
</head>
<body>

<div class="action-bar">
    <a href="{{ route('admin.dashboard') }}" style="text-decoration: none;">
        <button class="btn-rain btn-back">← Kembali ke Dashboard Admin</button>
    </a>
    <button class="btn-rain" onclick="window.print()">🖨️ Cetak / Simpan PDF</button>
    <button class="btn-rain" onclick="window.location.reload()">🍃 Refresh Data</button>
</div>

<div class="petugas-container">
    <div class="petugas-header">
        <h1>📚 DATA PETUGAS <span>· penjaga cerita</span></h1>
        <p>Perpustakaan Novel Bandung "After Rain" • Sore yang basah dan kopi tubruk</p>
    </div>

    <div class="filter-info">
        <span>🌧️ Status: Seluruh Petugas Terdaftar</span>
        <span>📅 Periode Laporan: {{ now()->format('F Y') }}</span>
        <span class="filter-badge">🕒 Dicetak: {{ now()->format('d F Y · H:i') }} WIB</span>
    </div>

    <div class="stat-petugas">
        <div class="stat-card-rain">
            <div class="stat-label">TOTAL PETUGAS</div>
            <div class="stat-number">{{ $totalStaff }}</div>
        </div>
        <div class="stat-card-rain">
            <div class="stat-label">TERDAFTAR</div>
            <div class="stat-number">{{ $totalStaff }}</div>
        </div>
        <div class="stat-card-rain">
            <div class="stat-label">DARI DATABASE</div>
            <div class="stat-number">{{ $totalStaff }}</div>
        </div>
        <div class="stat-card-rain">
            <div class="stat-label">ROLE PETUGAS</div>
            <div class="stat-number">{{ $totalStaff }}</div>
        </div>
        <div class="stat-card-rain">
            <div class="stat-label">PETUGAS AKTIF</div>
            <div class="stat-number">{{ $totalStaff }}</div>
        </div>
    </div>

    <div class="table-wrapper">
        <table class="table-petugas">
            <thead>
                <tr>
                    <th>ID Petugas</th>
                    <th>Nama Lengkap</th>
                    <th>Jabatan / Role</th>
                    <th>Kontak</th>
                    <th>Shift</th>
                    <th>Status</th>
                    <th>Terdaftar Sejak</th>
                </tr>
            </thead>
            <tbody>
                @forelse($staff as $person)
                    <tr>
                        <td>PTG-{{ str_pad($person->id, 3, '0', STR_PAD_LEFT) }}</td>
                        <td>
                            <div class="petugas-avatar">
                                <div class="avatar-icon">{{ strtoupper(substr($person->name, 0, 2)) }}</div>
                                <span>{{ $person->name }}</span>
                            </div>
                        </td>
                        <td><span class="role-badge role-librarian">📖 {{ ucfirst($person->role ?? 'petugas') }}</span></td>
                        <td>{{ $person->email }}</td>
                        <td>-</td>
                        <td><span class="status-aktif">● Aktif</span></td>
                        <td>{{ optional($person->created_at)->format('d M Y') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align:center;">Tidak ada petugas terdaftar.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="petugas-footer">
        <div>
            🍂 "Setiap petugas adalah penjaga cerita, penerang di antara rak-rak yang basah hujan."
            <div class="signature-line">— Perpustakaan Novel Bandung, after rain edition</div>
        </div>
        <div>✅ Laporan resmi • Ditandatangani digital Pustakawan</div>
    </div>
</div>

</body>
</html>