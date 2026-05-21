@extends('layouts.app')

@section('title', 'Bukti {{ $borrow->status === "dipinjam" ? "Peminjaman" : "Pengembalian" }}')

@section('content')

<style>
@import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Lato:wght@300;400;700&display=swap');

*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

body {
    font-family: 'Lato', sans-serif;
    background: #cfc4a0;
    min-height: 100vh;
    padding: 30px 20px;
}

/* ====== WRAPPER ====== */
.page-wrapper {
    max-width: 680px;
    margin: 0 auto;
}

/* ====== BACK BUTTON ====== */
.top-actions {
    display: flex;
    justify-content: flex-end;
    margin-bottom: 16px;
}

.btn-back {
    background: #1e4a7a;
    color: #fff;
    padding: 9px 24px;
    border-radius: 8px;
    text-decoration: none;
    font-size: 13px;
    font-weight: 700;
    font-family: 'Lato', sans-serif;
    letter-spacing: .4px;
    transition: background .2s;
    border: none;
    cursor: pointer;
}
.btn-back:hover { background: #163a62; color: #fff; text-decoration: none; }

/* ====== RECEIPT CARD ====== */
.receipt-card {
    background: #1e3a6e;
    border-radius: 14px;
    overflow: hidden;
    box-shadow: 0 8px 32px rgba(0,0,0,.25);
}

/* ====== HEADER ====== */
.receipt-header {
    background: #1e3a6e;
    padding: 22px 28px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    border-bottom: 1px solid rgba(255,255,255,.12);
}

.header-left {
    display: flex;
    align-items: center;
    gap: 16px;
}

.library-icon {
    font-size: 48px;
    line-height: 1;
    filter: brightness(1.2);
}

.library-info h2 {
    font-family: 'Playfair Display', serif;
    font-size: 26px;
    color: #fff;
    font-weight: 700;
    line-height: 1.1;
    margin-bottom: 4px;
}

.library-info p {
    font-size: 12.5px;
    color: rgba(255,255,255,.75);
    line-height: 1.6;
}

.btn-cetak {
    background: #c9a84c;
    color: #1a1713;
    border: none;
    padding: 8px 18px;
    border-radius: 7px;
    font-size: 13px;
    font-weight: 700;
    font-family: 'Lato', sans-serif;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 6px;
    transition: background .2s;
    white-space: nowrap;
}
.btn-cetak:hover { background: #b8932e; }

/* ====== BODY ====== */
.receipt-body {
    background: #1e3a6e;
    padding: 0 28px 28px;
}

/* TITLE BAR */
.receipt-title-bar {
    text-align: center;
    padding: 16px 0 20px;
    border-bottom: 1px solid rgba(255,255,255,.12);
    margin-bottom: 22px;
}

.receipt-title-bar h3 {
    font-family: 'Lato', sans-serif;
    font-size: 14px;
    font-weight: 700;
    color: #c9a84c;
    letter-spacing: 2px;
    text-transform: uppercase;
}

/* INFO TABLE */
.info-table {
    width: 100%;
    margin-bottom: 22px;
}

.info-row {
    display: grid;
    grid-template-columns: 110px 12px 1fr;
    gap: 0 4px;
    margin-bottom: 9px;
    align-items: baseline;
}

.info-label {
    font-size: 13.5px;
    color: rgba(255,255,255,.85);
    font-weight: 400;
}

.info-colon {
    color: rgba(255,255,255,.6);
    font-size: 13.5px;
}

.info-value {
    font-size: 13.5px;
    color: #fff;
    font-weight: 400;
}

.info-value.status-dipinjam {
    color: #f0c040;
    font-weight: 700;
}

.info-value.status-dikembalikan {
    color: #5dd67a;
    font-weight: 700;
}

/* SIGNATURE AREA */
.signature-area {
    display: flex;
    justify-content: flex-end;
    margin-top: 10px;
    margin-bottom: 10px;
}

.signature-block {
    text-align: center;
    font-size: 13px;
    color: rgba(255,255,255,.8);
    line-height: 1.8;
    min-width: 160px;
}

.signature-line {
    margin-top: 38px;
    font-size: 13px;
    color: rgba(255,255,255,.7);
}

/* THANK YOU NOTE */
.thankyou-note {
    margin-top: 18px;
    padding-top: 16px;
    border-top: 1px solid rgba(255,255,255,.12);
    font-size: 13px;
    color: rgba(255,255,255,.7);
    text-align: left;
    line-height: 1.6;
}

/* PRINT */
@media print {
    body { background: #fff; padding: 0; }
    .top-actions { display: none; }
    .btn-cetak { display: none; }
    .receipt-card {
        box-shadow: none;
        border: 1px solid #ccc;
    }
}
</style>

<div class="page-wrapper">

    <!-- BACK BUTTON -->
    <div class="top-actions">
        <a href="{{ route('user.borrows') }}" class="btn-back">Kembali</a>
    </div>

    <!-- RECEIPT CARD -->
    <div class="receipt-card">

        <!-- HEADER -->
        <div class="receipt-header">
            <div class="header-left">
                <div class="library-icon">🏛️</div>
                <div class="library-info">
                    <h2>Literature</h2>
                    <p>Jl. Perpustakaan No. 1, Jakarta Pusat, 10110<br>Telp. (021) 1234567</p>
                </div>
            </div>
            <button class="btn-cetak" onclick="window.print()">🖨️ Cetak</button>
        </div>

        <!-- BODY -->
        <div class="receipt-body">

            <!-- TITLE -->
            <div class="receipt-title-bar">
                <h3>Bukti {{ $borrow->status === 'dipinjam' ? 'Peminjaman' : 'Pengembalian' }}</h3>
            </div>

            <!-- INFO -->
            <div class="info-table">
                <div class="info-row">
                    <span class="info-label">Nama User</span>
                    <span class="info-colon">:</span>
                    <span class="info-value">{{ $borrow->user->name }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Judul</span>
                    <span class="info-colon">:</span>
                    <span class="info-value">{{ $borrow->book->title }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Penulis</span>
                    <span class="info-colon">:</span>
                    <span class="info-value">{{ $borrow->book->author }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Penerbit</span>
                    <span class="info-colon">:</span>
                    <span class="info-value">{{ $borrow->book->publisher ?? '-' }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Tgl.Pinjam</span>
                    <span class="info-colon">:</span>
                    <span class="info-value">
                        {{ \Carbon\Carbon::parse($borrow->borrowed_at)->translatedFormat('d F Y') }}
                    </span>
                </div>
                <div class="info-row">
                    <span class="info-label">Tgl.Kembali</span>
                    <span class="info-colon">:</span>
                    <span class="info-value">
                        {{ $borrow->return_date ? \Carbon\Carbon::parse($borrow->return_date)->translatedFormat('d F Y') : '-' }}
                    </span>
                </div>
                <div class="info-row">
                    <span class="info-label">Status</span>
                    <span class="info-colon">:</span>
                    <span class="info-value {{ $borrow->status === 'dipinjam' ? 'status-dipinjam' : 'status-dikembalikan' }}">
                        {{ $borrow->status === 'dipinjam' ? 'Dipinjam' : 'Dikembalikan' }}
                    </span>
                </div>
            </div>

            <!-- SIGNATURE -->
            <div class="signature-area">
                <div class="signature-block">
                    Jakarta, {{ $borrow->status === 'dipinjam'
                        ? \Carbon\Carbon::parse($borrow->borrowed_at)->translatedFormat('d F Y')
                        : \Carbon\Carbon::parse($borrow->return_date)->translatedFormat('d F Y') }}<br>
                    Petugas
                    <div class="signature-line">(........................)</div>
                </div>
            </div>

            <!-- THANK YOU (only on return) -->
            @if($borrow->status !== 'dipinjam')
            <div class="thankyou-note">
                Terimakasih Telah mengembalikan buku.<br>
                sampai jumpa di perpustakaan kami!
            </div>
            @endif

        </div>
    </div>

</div>

@endsection