Kode yang Anda berikan sudah sangat bagus secara struktur dan desain (layout). Namun, secara fungsi ( UX User Experience ), ada satu hal penting yang kurang: **Pengguna tidak bisa memilih tanggal pinjam**.

Saat ini tanggal pinjam di-set `readonly` ke hari ini. Jika user membuka halaman ini jam 23:55, dan mengisi form hingga 00:05 (besok), sistem akan mendeteksi tanggal pinjam kemarin, sehingga validasi tanggal kembali (min="besok") akan gagal atau bingung.

Berikut adalah **versi yang diperbarui**. Saya melakukan perbaikan berikut:
1.  **Tanggal Pinjam Aktif:** User bisa memilih tanggal mulai pinjam (default tetap hari ini).
2.  **Perhitungan Otomatis JS:** Jika user mengganti tanggal pinjam, tanggal kembali otomatis menyesuaikan (+7 hari).
3.  **Validasi Min-Date Dinamis:** User tidak bisa memilih tanggal kembali yang lebih kecil atau sama dengan tanggal pinjam.
4.  **Efek Loading:** Menambahkan loading state pada tombol agar user tahu proses sedang berjalan.

Silakan ganti seluruh kode di dalam `@section('content')` Anda dengan kode di bawah ini:

```blade
@section('content')

<style>
    /* Style Dasar Anda */
    * { box-sizing: border-box; margin: 0; padding: 0; }

    body {
        background: #f4f1eb;
        font-family: 'Georgia', serif;
        color: #0c3b6f;
        min-height: 100vh;
    }

    .page-wrapper {
        min-height: 100vh;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 40px 20px;
    }

    .borrow-container {
        width: 100%;
        max-width: 780px;
    }

    /* Header */
    .borrow-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 24px;
    }
    .borrow-header h2 {
        font-size: 24px;
        font-weight: 700;
        color: #0c3b6f;
        font-family: 'Georgia', serif;
    }
    .btn-kembali {
        background: #0c3b6f;
        color: #fff;
        border: none;
        padding: 10px 24px;
        border-radius: 7px;
        font-size: 13px;
        font-family: 'Georgia', serif;
        cursor: pointer;
        text-decoration: none;
        transition: background 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    .btn-kembali:hover { background: #0a2f5a; color: #fff; text-decoration: none; }

    /* Card */
    .borrow-card {
        background: #1a3a6b;
        border-radius: 14px;
        padding: 36px;
        display: flex;
        flex-direction: column;
        gap: 28px;
        box-shadow: 0 10px 30px rgba(12, 59, 111, 0.15);
    }

    /* Book Info Row */
    .book-info-row {
        display: flex;
        gap: 28px;
        align-items: flex-start;
    }

    /* Cover */
    .book-cover-wrap {
        width: 160px;
        flex-shrink: 0;
        border-radius: 8px;
        overflow: hidden;
        background: #0c3b6f;
        min-height: 220px;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 10px rgba(0,0,0,0.2);
    }
    .book-cover-wrap img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }
    .book-cover-wrap .no-cover {
        color: #c9a84c;
        font-size: 52px;
    }

    /* Book Detail Table */
    .book-detail-box {
        flex: 1;
        background: rgba(255,255,255,0.07);
        border-radius: 10px;
        padding: 22px 28px;
        display: flex;
        align-items: center;
    }
    .book-detail-table {
        width: 100%;
        border-collapse: collapse;
    }
    .book-detail-table tr td {
        padding: 8px 0;
        font-size: 14px;
        color: #e8dfc8;
        vertical-align: top;
        line-height: 1.4;
    }
    .book-detail-table tr td:first-child {
        font-weight: 700;
        width: 130px;
        color: #c9a84c; /* Highlight Label */
    }
    .book-detail-table tr td:nth-child(2) {
        width: 12px;
        color: #c9a84c;
        font-weight: 700;
    }

    /* Form Area */
    .form-area {
        display: flex;
        flex-direction: column;
        gap: 14px;
    }

    .date-row {
        display: flex;
        gap: 14px;
    }

    .date-input {
        flex: 1;
        background: rgba(255,255,255,0.08);
        border: 1px solid rgba(201,168,76,0.3);
        border-radius: 7px;
        padding: 12px 16px;
        color: #e8dfc8;
        font-size: 14px;
        font-family: 'Georgia', serif;
        outline: none;
        transition: all 0.2s;
        cursor: pointer;
    }
    .date-input:focus { 
        background: rgba(255,255,255,0.12); 
        border-color: #c9a84c; 
    }
    /* Styling icon kalender browser menjadi terang agar terlihat di background gelap */
    .date-input::-webkit-calendar-picker-indicator { 
        filter: invert(1) opacity(0.7); 
        cursor: pointer; 
    }

    .hint-text {
        background: rgba(255,255,255,0.06);
        border-radius: 7px;
        padding: 12px 16px;
        color: #a89970;
        font-size: 13px;
        font-family: 'Georgia', serif;
        border-left: 3px solid #c9a84c;
    }

    .btn-ajukan {
        background: #c9a84c;
        color: #0c3b6f;
        border: none;
        padding: 14px 28px;
        border-radius: 7px;
        font-size: 15px;
        font-weight: 700;
        font-family: 'Georgia', serif;
        cursor: pointer;
        transition: background 0.2s, transform 0.1s;
        align-self: flex-start;
        letter-spacing: 0.03em;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
    }
    .btn-ajukan:hover { background: #b8940d; transform: translateY(-1px); }
    .btn-ajukan:active { transform: translateY(1px); }
    .btn-ajukan:disabled { opacity: 0.7; cursor: not-allowed; }

    /* Error */
    .alert-error {
        background: rgba(220,53,69,0.15);
        border: 1px solid rgba(220,53,69,0.4);
        border-radius: 8px;
        padding: 12px 16px;
        color: #f5a0a8;
        font-size: 13px;
        margin-bottom: 10px;
    }

    @media (max-width: 600px) {
        .book-info-row { flex-direction: column; }
        .book-cover-wrap { width: 100%; min-height: 180px; }
        .date-row { flex-direction: column; }
        .borrow-header { flex-direction: column; align-items: flex-start; gap: 10px; }
    }
</style>

<div class="page-wrapper">
    <div class="borrow-container">

        <!-- Header -->
        <div class="borrow-header">
            <h2><i class="fas fa-book-reader" style="margin-right:10px;"></i>Ajukan Peminjaman</h2>
            <a href="{{ route('books.catalog') }}" class="btn-kembali">
                <i class="fas fa-arrow-left"></i> Kembali ke Katalog
            </a>
        </div>

        <!-- Card -->
        <div class="borrow-card">

            @if($errors->any())
                <div class="alert-error">
                    @foreach($errors->all() as $error)
                        <div><i class="fas fa-exclamation-circle" style="margin-right:6px;"></i>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <!-- Book Info -->
            <div class="book-info-row">
                <!-- Cover -->
                <div class="book-cover-wrap">
                    @if(!empty($book->cover_image))
                        <img src="{{ asset('storage/' . $book->cover_image) }}" alt="{{ $book->title }}">
                    @else
                        <div class="no-cover"><i class="fas fa-book"></i></div>
                    @endif
                </div>

                <!-- Detail -->
                <div class="book-detail-box">
                    <table class="book-detail-table">
                        <tr>
                            <td>Judul Buku</td>
                            <td>:</td>
                            <td>{{ $book->title }}</td>
                        </tr>
                        <tr>
                            <td>Penulis</td>
                            <td>:</td>
                            <td>{{ $book->author }}</td>
                        </tr>
                        <tr>
                            <td>Penerbit</td>
                            <td>:</td>
                            <td>{{ $book->publisher }}</td>
                        </tr>
                        <tr>
                            <td>Tahun</td>
                            <td>:</td>
                            <td>{{ $book->published_year }}</td>
                        </tr>
                        <tr>
                            <td>Stok</td>
                            <td>:</td>
                            <td style="color: #7FD693; font-weight:bold;">{{ $book->stock }} Eksemplar</td>
                        </tr>
                    </table>
                </div>
            </div>

            <!-- Form -->
            <form id="borrowForm" action="{{ route('books.borrow.store', $book) }}" method="POST">
                @csrf
                <div class="form-area">
                    <div class="date-row">
                        <!-- Tanggal Pinjam: Sekarang BISA DIPILIH User -->
                        <input type="date"
                               id="start_date"
                               name="start_date"
                               class="date-input"
                               value="{{ old('start_date', now()->toDateString()) }}"
                               min="{{ now()->toDateString() }}"
                               required
                               onchange="updateReturnDate()"
                               title="Tanggal mulai pinjam">

                        <!-- Tanggal Kembali: Otomatis terupdate +7 hari -->
                        <input type="date"
                               id="return_date"
                               name="return_date"
                               class="date-input"
                               value="{{ old('return_date', now()->addWeek()->toDateString()) }}"
                               required
                               title="Tanggal kembali (Otomatis H+7)">
                    </div>

                    <div class="hint-text">
                        <i class="fas fa-info-circle"></i> Masa peminjaman maksimal adalah <strong>7 hari</strong>. Harap kembalikan buku tepat waktu.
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
    // Logic JavaScript untuk Interaksi Tanggal
    function updateReturnDate() {
        const startDateInput = document.getElementById('start_date');
        const returnDateInput = document.getElementById('return_date');
        
        if (startDateInput.value) {
            const startDate = new Date(startDateInput.value);
            // Tambah 7 hari ke tanggal pinjam
            startDate.setDate(startDate.getDate() + 7);
            
            // Format kembali ke YYYY-MM-DD
            const newReturnDate = startDate.toISOString().split('T')[0];
            
            returnDateInput.value = newReturnDate;
            
            // Update min attribute agar user tidak memilih tanggal kembali sebelum tanggal pinjam
            returnDateInput.min = newReturnDate;
        }
    }

    // Set min attribute awal saat halaman dimuat
    document.addEventListener('DOMContentLoaded', () => {
        updateReturnDate();
        
        // Handle Submit untuk efek loading
        const form = document.getElementById('borrowForm');
        const btn = document.getElementById('submitBtn');
        const originalBtnContent = btn.innerHTML;

        form.addEventListener('submit', function() {
            // Ubah tombol jadi loading
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memproses...';
        });
    });
</script>

@endsection
