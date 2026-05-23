@extends('layouts.app')

@section('title', 'Ajukan Peminjaman')
@section('hideNavbar')
@endsection

@section('content')
<style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body { background: #f4f1eb; font-family: 'Georgia', serif; color: #0c3b6f; min-height: 100vh; }
    .page-wrapper { min-height: 100vh; display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 40px 20px; }
    .borrow-container { width: 100%; max-width: 780px; }
    .borrow-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 24px; }
    .borrow-header h2 { font-size: 24px; font-weight: 700; color: #0c3b6f; }
    .btn-kembali { background: #0c3b6f; color: #fff; border: none; padding: 10px 24px; border-radius: 7px; font-size: 13px; cursor: pointer; text-decoration: none; transition: background 0.2s; display: inline-flex; align-items: center; gap: 8px; }
    .btn-kembali:hover { background: #0a2f5a; color: #fff; text-decoration: none; }
    .borrow-card { background: #1a3a6b; border-radius: 14px; padding: 36px; display: flex; flex-direction: column; gap: 28px; box-shadow: 0 10px 30px rgba(12,59,111,0.15); }
    .book-info-row { display: flex; gap: 28px; align-items: flex-start; }
    .book-cover-wrap { width: 160px; flex-shrink: 0; border-radius: 8px; overflow: hidden; background: #0c3b6f; min-height: 220px; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 10px rgba(0,0,0,0.2); }
    .book-cover-wrap img { width: 100%; height: 100%; object-fit: cover; display: block; }
    .book-cover-wrap .no-cover { color: #c9a84c; font-size: 52px; }
    .book-detail-box { flex: 1; background: rgba(255,255,255,0.07); border-radius: 10px; padding: 22px 28px; display: flex; align-items: center; }
    .book-detail-table { width: 100%; border-collapse: collapse; }
    .book-detail-table tr td { padding: 8px 0; font-size: 14px; color: #e8dfc8; vertical-align: top; line-height: 1.4; }
    .book-detail-table tr td:first-child { font-weight: 700; width: 130px; color: #c9a84c; }
    .book-detail-table tr td:nth-child(2) { width: 12px; color: #c9a84c; font-weight: 700; }
    .form-area { display: flex; flex-direction: column; gap: 14px; }
    .date-row { display: flex; gap: 14px; }
    .date-input { flex: 1; background: rgba(255,255,255,0.08); border: 1px solid rgba(201,168,76,0.3); border-radius: 7px; padding: 12px 16px; color: #e8dfc8; font-size: 14px; font-family: 'Georgia', serif; outline: none; transition: all 0.2s; cursor: pointer; }
    .date-input:focus { background: rgba(255,255,255,0.12); border-color: #c9a84c; }
    .date-input::-webkit-calendar-picker-indicator { filter: invert(1) opacity(0.7); cursor: pointer; }
    .hint-text { background: rgba(255,255,255,0.06); border-radius: 7px; padding: 12px 16px; color: #a89970; font-size: 13px; border-left: 3px solid #c9a84c; }
    .btn-ajukan { background: #c9a84c; color: #0c3b6f; border: none; padding: 14px 28px; border-radius: 7px; font-size: 15px; font-weight: 700; font-family: 'Georgia', serif; cursor: pointer; transition: background 0.2s, transform 0.1s; align-self: flex-start; display: inline-flex; align-items: center; gap: 10px; }
    .btn-ajukan:hover { background: #b8940d; transform: translateY(-1px); }
    .btn-ajukan:disabled { opacity: 0.7; cursor: not-allowed; }
    .alert-error { background: rgba(220,53,69,0.15); border: 1px solid rgba(220,53,69,0.4); border-radius: 8px; padding: 12px 16px; color: #f5a0a8; font-size: 13px; margin-bottom: 10px; }
    @media (max-width: 600px) { .book-info-row { flex-direction: column; } .book-cover-wrap { width: 100%; min-height: 180px; } .date-row { flex-direction: column; } .borrow-header { flex-direction: column; align-items: flex-start; gap: 10px; } }
</style>

<div class="page-wrapper">
    <div class="borrow-container">

        <div class="borrow-header">
            <h2><i class="fas fa-book-reader" style="margin-right:10px;"></i>Ajukan Peminjaman</h2>
            <a href="{{ route('books.catalog') }}" class="btn-kembali">
                <i class="fas fa-arrow-left"></i> Kembali ke Katalog
            </a>
        </div>

        <div class="borrow-card">

            @if($errors->any())
                <div class="alert-error">
                    @foreach($errors->all() as $error)
                        <div><i class="fas fa-exclamation-circle" style="margin-right:6px;"></i>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <div class="book-info-row">
                <div class="book-cover-wrap">
                    @if(!empty($book->cover))
                        <img src="{{ str_starts_with($book->cover, 'assets/') ? asset($book->cover) : asset('storage/' . $book->cover) }}" alt="{{ $book->title }}">
                    @else
                        <div class="no-cover"><i class="fas fa-book"></i></div>
                    @endif
                </div>

                <div class="book-detail-box">
                    <table class="book-detail-table">
                        <tr><td>Judul Buku</td><td>:</td><td>{{ $book->title }}</td></tr>
                        <tr><td>Penulis</td><td>:</td><td>{{ $book->author }}</td></tr>
                        <tr><td>Penerbit</td><td>:</td><td>{{ $book->publisher }}</td></tr>
                        <tr><td>Tahun</td><td>:</td><td>{{ $book->published_year }}</td></tr>
                        <tr><td>Stok</td><td>:</td><td style="color:#7FD693;font-weight:bold;">{{ $book->stock }} Eksemplar</td></tr>
                    </table>
                </div>
            </div>

            <form id="borrowForm" action="{{ route('books.borrow.store', $book) }}" method="POST">
                @csrf
                <div class="form-area">
                    <div class="date-row">
                        <input type="date" id="start_date" name="start_date" class="date-input"
                               value="{{ old('start_date', now()->toDateString()) }}"
                               min="{{ now()->toDateString() }}" required
                               onchange="updateReturnDate()" title="Tanggal mulai pinjam">

                        <input type="date" id="return_date" name="return_date" class="date-input"
                               value="{{ old('return_date', now()->addWeek()->toDateString()) }}"
                               required title="Tanggal kembali">
                    </div>

                    <div class="hint-text">
                        <i class="fas fa-info-circle"></i> Masa peminjaman maksimal <strong>7 hari</strong>. Harap kembalikan buku tepat waktu.
                    </div>

                    <button type="submit" id="submitBtn" class="btn-ajukan">
                        <i class="fas fa-paper-plane"></i> Ajukan Peminjaman
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>

<script>
function updateReturnDate() {
    const startDateInput  = document.getElementById('start_date');
    const returnDateInput = document.getElementById('return_date');
    if (startDateInput.value) {
        const d = new Date(startDateInput.value);
        d.setDate(d.getDate() + 7);
        const newDate = d.toISOString().split('T')[0];
        returnDateInput.value = newDate;
        returnDateInput.min   = newDate;
    }
}
document.addEventListener('DOMContentLoaded', () => {
    updateReturnDate();
    const form = document.getElementById('borrowForm');
    const btn  = document.getElementById('submitBtn');
    form.addEventListener('submit', () => {
        btn.disabled   = true;
        btn.innerHTML  = '<i class="fas fa-spinner fa-spin"></i> Memproses...';
    });
});
</script>
@endsection
