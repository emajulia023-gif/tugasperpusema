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
            <span>👤 Ema Julia (Petugas Sirkulasi)</span>
            <div class="role-tag">📖 PETUGAS</div>
          <a href="{{ route('admin.dashboard') }}" style="text-decoration: none;">
        <button class="btn-logout">Keluar</button>
    </a>
        </div>
    </div>

    <!-- Statistik Harian Petugas -->
    <div class="stats-harian">
        <div class="stat-card"><div class="stat-label">Transaksi Hari Ini</div><div class="stat-number" id="totalTransaksi">4</div></div>
        <div class="stat-card"><div class="stat-label">Dipinjam (Aktif)</div><div class="stat-number" id="totalDipinjam">2</div></div>
        <div class="stat-card"><div class="stat-label">Dikembalikan Hari Ini</div><div class="stat-number" id="totalKembali">2</div></div>
        <div class="stat-card"><div class="stat-label">Terlambat</div><div class="stat-number" id="totalTerlambat">0</div></div>
    </div>

    <!-- Dua Kolom: Input Transaksi (Kiri) & Daftar Transaksi (Kanan) -->
    <div class="two-columns">
        <!-- Kolom Kiri: Form Peminjaman & Pengembalian -->
        <div>
            <!-- Form Peminjaman -->
            <div class="card" style="margin-bottom: 28px;">
                <h3>📖 Form Peminjaman</h3>
                <div class="form-group">
                    <label>Nama Anggota</label>
                    <input type="text" id="namaPeminjam" placeholder="Nama lengkap / NIM">
                </div>
                <div class="form-group">
                    <label>Judul Buku</label>
                    <input type="text" id="judulBuku" placeholder="Masukkan judul buku">
                </div>
                <div class="form-group">
                    <label>Kode Buku</label>
                    <input type="text" id="kodeBuku" placeholder="Contoh: NV-014">
                </div>
                <div class="form-group">
                    <label>Jatuh Tempo (hari)</label>
                    <select id="jatuhTempo">
                        <option value="3">3 Hari</option>
                        <option value="5" selected>5 Hari</option>
                        <option value="7">7 Hari</option>
                    </select>
                </div>
                <button class="btn-primary" onclick="tambahPeminjaman()">➕ Catat Peminjaman</button>
            </div>

            <!-- Form Pengembalian -->
            <div class="card">
                <h3>📦 Form Pengembalian</h3>
                <div class="form-group">
                    <label>Cari Transaksi (Nama atau Kode Buku)</label>
                    <input type="text" id="cariPengembalian" placeholder="Ketik nama anggota atau kode buku">
                </div>
                <div id="hasilCari" style="margin-top: 16px; font-size: 14px; background: #f8f6f0; padding: 12px; border-radius: 20px;">
                    <em>Ketik nama atau kode buku untuk mencari transaksi yang sedang dipinjam</em>
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Daftar Transaksi Aktif + Riwayat -->
        <div class="card">
            <h3>📋 Transaksi Aktif & Riwayat Hari Ini</h3>
            <div style="overflow-x: auto;">
                <table class="transaction-table" id="tabelTransaksi">
                    <thead>
                        <tr><th>Tanggal</th><th>Peminjam</th><th>Buku</th><th>Kode</th><th>Jatuh Tempo</th><th>Status</th><th>Aksi</th></tr>
                    </thead>
                    <tbody id="transaksiBody">
                        <!-- Data akan diisi JS -->
                    </tbody>
                </table>
            </div>
            <div style="margin-top: 20px; text-align: right;">
                <button class="btn-secondary" onclick="cetakLaporanHarian()">🖨️ Cetak Laporan Harian</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Cetak Bukti -->
<div id="modalCetak" class="modal">
    <div class="modal-content">
        <h3>🖨️ Cetak Bukti Transaksi</h3>
        <div id="printPreview" class="print-area"></div>
        <div style="display: flex; gap: 12px; justify-content: flex-end; margin-top: 20px;">
            <button class="btn-secondary" onclick="closeModal()">Tutup</button>
            <button class="btn-primary" onclick="cetakPDF()">Cetak / Simpan PDF</button>
        </div>
    </div>
</div>

<script>
    // Data awal (simulasi database untuk petugas)
    let transactions = [
        { id: 1, tgl: "2026-05-27", peminjam: "Kirana Maharani", judul: "Bandung After Rain", kode: "NV-014", jatuhTempo: "2026-05-31", status: "Dipinjam", denda: 0 },
        { id: 2, tgl: "2026-05-27", peminjam: "Rangga Aditya", judul: "Hujan Bulan Juni", kode: "NV-089", jatuhTempo: "2026-06-01", status: "Dipinjam", denda: 0 },
        { id: 3, tgl: "2026-05-27", peminjam: "Ema Julia", judul: "Laut Bercerita", kode: "NV-204", jatuhTempo: "2026-05-29", status: "Dikembalikan", tglKembali: "2026-05-27", denda: 0 },
        { id: 4, tgl: "2026-05-26", peminjam: "Budi Santoso", judul: "Cantik Itu Luka", kode: "NV-112", jatuhTempo: "2026-05-30", status: "Dikembalikan", tglKembali: "2026-05-27", denda: 0 }
    ];

    let nextId = 5;

    function formatTanggal(date) {
        let d = new Date(date);
        return d.toLocaleDateString('id-ID');
    }

    function hitungTerlambat(jatuhTempo) {
        let today = new Date();
        today.setHours(0,0,0,0);
        let jatuh = new Date(jatuhTempo);
        if(today > jatuh) return Math.ceil((today - jatuh) / (1000*60*60*24));
        return 0;
    }

    function updateStatusTerlambat() {
        let today = new Date();
        today.setHours(0,0,0,0);
        transactions.forEach(t => {
            if(t.status === "Dipinjam") {
                let jatuh = new Date(t.jatuhTempo);
                if(today > jatuh) {
                    t.status = "Terlambat";
                }
            }
        });
        renderTable();
    }

    function renderTable() {
        let tbody = document.getElementById('transaksiBody');
        tbody.innerHTML = '';
        let totalPinjam = 0, totalKembaliHariIni = 0, totalTerlambat = 0;
        let todayStr = new Date().toISOString().slice(0,10);

        transactions.forEach(t => {
            let statusClass = '';
            if(t.status === 'Dipinjam') statusClass = 'status-dipinjam';
            else if(t.status === 'Dikembalikan') statusClass = 'status-kembali';
            else if(t.status === 'Terlambat') statusClass = 'status-terlambat';

            if(t.status === 'Dipinjam' || t.status === 'Terlambat') totalPinjam++;
            if(t.status === 'Terlambat') totalTerlambat++;
            if(t.status === 'Dikembalikan' && t.tglKembali === todayStr) totalKembaliHariIni++;

            let row = `<tr>
                <td>${formatTanggal(t.tgl)}</td>
                <td>${t.peminjam}</td>
                <td>${t.judul}</td>
                <td>${t.kode}</td>
                <td>${formatTanggal(t.jatuhTempo)}</td>
                <td><span class="status-badge ${statusClass}">${t.status}</span></td>
                <td>
                    ${t.status === 'Dipinjam' || t.status === 'Terlambat' ? 
                        `<button class="btn-sm btn-selesai" onclick="prosesPengembalian(${t.id})">✔ Kembalikan</button>` : ''}
                    <button class="btn-sm btn-cetak" onclick="cetakBukti(${t.id})">🖨️ Cetak</button>
                </td>
            </tr>`;
            tbody.insertAdjacentHTML('beforeend', row);
        });

        document.getElementById('totalTransaksi').innerText = transactions.length;
        document.getElementById('totalDipinjam').innerText = totalPinjam;
        document.getElementById('totalKembali').innerText = totalKembaliHariIni;
        document.getElementById('totalTerlambat').innerText = totalTerlambat;
    }

    function tambahPeminjaman() {
        let nama = document.getElementById('namaPeminjam').value.trim();
        let judul = document.getElementById('judulBuku').value.trim();
        let kode = document.getElementById('kodeBuku').value.trim();
        let tempoHari = parseInt(document.getElementById('jatuhTempo').value);
        if(!nama || !judul || !kode) {
            alert("Harap isi semua field peminjaman!");
            return;
        }
        let tglPinjam = new Date().toISOString().slice(0,10);
        let jatuhTempo = new Date();
        jatuhTempo.setDate(jatuhTempo.getDate() + tempoHari);
        let jatuhStr = jatuhTempo.toISOString().slice(0,10);
        let newTrans = {
            id: nextId++,
            tgl: tglPinjam,
            peminjam: nama,
            judul: judul,
            kode: kode,
            jatuhTempo: jatuhStr,
            status: "Dipinjam",
            denda: 0
        };
        transactions.push(newTrans);
        document.getElementById('namaPeminjam').value = '';
        document.getElementById('judulBuku').value = '';
        document.getElementById('kodeBuku').value = '';
        renderTable();
        alert(`Peminjaman berhasil dicatat! Jatuh tempo: ${formatTanggal(jatuhStr)}`);
    }

    function prosesPengembalian(id) {
        let trans = transactions.find(t => t.id === id);
        if(!trans) return;
        let today = new Date().toISOString().slice(0,10);
        let jatuh = new Date(trans.jatuhTempo);
        let todayDate = new Date();
        let denda = 0;
        if(todayDate > jatuh) {
            let telat = Math.ceil((todayDate - jatuh) / (1000*60*60*24));
            denda = telat * 2000; // contoh denda Rp2000/hari
        }
        trans.status = "Dikembalikan";
        trans.tglKembali = today;
        trans.denda = denda;
        renderTable();
        alert(`Pengembalian dicatat. ${denda > 0 ? `Denda: Rp ${denda}` : 'Tidak ada denda'}`);
    }

    function cetakBukti(id) {
        let trans = transactions.find(t => t.id === id);
        if(!trans) return;
        let today = new Date().toLocaleDateString('id-ID');
        let isKembali = trans.status === "Dikembalikan";
        let html = `
            <div style="font-family: 'Courier New', monospace; text-align: center;">
                <h3>📚 Perpustakaan Literature</h3>
                <p>Jl. Perpustakaan No. 1, Jakarta Pusat</p>
                <p style="font-size:12px">"after rain, cerita kembali ke rak"</p>
                <hr>
                <h4>${isKembali ? 'BUKTI PENGEMBALIAN' : 'BUKTI PEMINJAMAN'}</h4>
                <p><strong>Tanggal:</strong> ${today}</p>
                <p><strong>Peminjam:</strong> ${trans.peminjam}</p>
                <p><strong>Judul Buku:</strong> ${trans.judul}</p>
                <p><strong>Kode Buku:</strong> ${trans.kode}</p>
                ${!isKembali ? `<p><strong>Jatuh Tempo:</strong> ${formatTanggal(trans.jatuhTempo)}</p>` : 
                    `<p><strong>Tanggal Kembali:</strong> ${formatTanggal(trans.tglKembali)}</p>
                     <p><strong>Denda:</strong> Rp ${trans.denda}</p>`}
                <hr>
                <p><em>“Buku yang dikembalikan membawa cerita baru.”</em></p>
                <p>Petugas,<br>Ema Julia</p>
            </div>
        `;
        document.getElementById('printPreview').innerHTML = html;
        document.getElementById('modalCetak').style.display = 'flex';
    }

    function cetakLaporanHarian() {
        let today = new Date().toISOString().slice(0,10);
        let todayTrans = transactions.filter(t => t.tgl === today);
        let html = `
            <div style="font-family: monospace;">
                <h3>Laporan Transaksi Harian</h3>
                <p>Tanggal: ${new Date().toLocaleDateString('id-ID')}</p>
                <p>Petugas: Ema Julia</p>
                <hr>
                <table border="1" cellpadding="5" style="width:100%; border-collapse:collapse;">
                    <tr><th>Peminjam</th><th>Buku</th><th>Status</th><th>Denda</th></tr>
                    ${todayTrans.map(t => `<tr><td>${t.peminjam}</td><td>${t.judul}</td><td>${t.status}</td><td>${t.denda || 0}</td></tr>`).join('')}
                </table>
                <p>Total transaksi hari ini: ${todayTrans.length}</p>
                <hr>
                <p>🌧️ "Setelah hujan, petugas mencatat setiap cerita"</p>
            </div>
        `;
        document.getElementById('printPreview').innerHTML = html;
        document.getElementById('modalCetak').style.display = 'flex';
    }

    function closeModal() {
        document.getElementById('modalCetak').style.display = 'none';
    }

    function cetakPDF() {
        window.print();
    }

    // Cari transaksi untuk pengembalian (real-time)
    document.getElementById('cariPengembalian').addEventListener('input', function(e){
        let keyword = e.target.value.toLowerCase();
        let hasil = transactions.filter(t => (t.status === 'Dipinjam' || t.status === 'Terlambat') && 
            (t.peminjam.toLowerCase().includes(keyword) || t.kode.toLowerCase().includes(keyword)));
        let hasilDiv = document.getElementById('hasilCari');
        if(keyword === ''){
            hasilDiv.innerHTML = '<em>Ketik nama anggota atau kode buku untuk mencari transaksi yang sedang dipinjam</em>';
            return;
        }
        if(hasil.length === 0){
            hasilDiv.innerHTML = '<span style="color:#c0392b;">Tidak ditemukan transaksi aktif</span>';
        } else {
            hasilDiv.innerHTML = hasil.map(t => `
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:8px; background:white; padding:8px 12px; border-radius:20px;">
                    <div><strong>${t.peminjam}</strong> - ${t.judul} (${t.kode})<br><small>Jatuh tempo: ${formatTanggal(t.jatuhTempo)}</small></div>
                    <button class="btn-sm btn-selesai" onclick="prosesPengembalian(${t.id})">✔ Kembalikan</button>
                </div>
            `).join('');
        }
    });

    // Update status terlambat setiap render
    updateStatusTerlambat();
    setInterval(() => {
        updateStatusTerlambat();
    }, 60000);
    renderTable();
</script>
</body>
</html>