@extends('layouts.app')

@section('title', 'Kelola Kategori - Perpustakaan Online')

@section('hideNavbar')
@endsection

@section('content')

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    background: #f7f3eb;
    font-family: 'Georgia', serif;
    color:#2b241c;
}

/* ================= WRAPPER ================= */

.category-wrapper{
    padding:40px;
}

/* ================= HEADER ================= */

.page-header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:20px;
    margin-bottom:30px;
    flex-wrap:wrap;
}

.page-title small{
    display:inline-block;
    background: rgba(12,59,111,0.12);
    color:#0c3b6f;
    padding:6px 14px;
    border-radius:30px;
    font-size:12px;
    margin-bottom:12px;
    font-weight:600;
}

.page-title h2{
    font-size:34px;
    font-weight:700;
    margin-bottom:8px;
    color:#1b1712;
}

.page-title p{
    color:#7a6c59;
    font-size:14px;
    max-width:650px;
    line-height:1.7;
}

.back-btn{
    background:#181511;
    color:#f1ddb0;
    padding:14px 24px;
    border-radius:16px;
    text-decoration:none;
    font-size:14px;
    font-weight:600;
    transition:.3s;
    display:flex;
    align-items:center;
    gap:10px;
    box-shadow:0 10px 30px rgba(0,0,0,0.05);
}

.back-btn:hover{
    background:#2b241c;
    color:#fff;
    text-decoration:none;
    transform:translateY(-2px);
}

/* ================= ALERT ================= */

.success-alert{
    background:#ecfff4;
    border:1px solid #0c3b6f;
    color:#167c45;
    padding:18px 22px;
    border-radius:18px;
    margin-bottom:28px;
    font-size:14px;
    box-shadow:0 8px 20px rgba(0,0,0,0.03);
}

/* ================= CARD ================= */

.glass-card{
    background:#ffffff;
    border:1px solid #eadfce;
    border-radius:24px;
    box-shadow:0 18px 40px rgba(0,0,0,0.04);
    overflow:hidden;
    margin-bottom:30px;
}

.card-top{
    padding:28px 30px;
    border-bottom:1px solid #f1e8db;
    background:linear-gradient(to right,#fffdf8,#fffaf1);
}

.card-top h4{
    font-size:22px;
    margin-bottom:6px;
    color:#1d1812;
}

.card-top p{
    font-size:13px;
    color:#8c7a63;
}

.card-body-custom{
    padding:30px;
}

/* ================= FORM ================= */
 
.form-grid{
    display:grid;
    grid-template-columns: 1fr 1.5fr 220px;
    gap:18px;
    align-items:center;
}

.input-modern{
    height:56px;
    border:1px solid #e5dac8;
    background:#fcfbf8;
    border-radius:16px;
    padding:0 18px;
    font-size:14px;
    outline:none;
    transition:.3s;
    width:100%;
    font-family:'Georgia', serif;
}

.input-modern:focus{
    border-color:#0c3b6f;
    background:#fff;
    box-shadow:0 0 0 5px rgba(12,59,111,0.08);
}

.submit-btn{
    height:56px;
    border:none;
    border-radius:16px;
    background:linear-gradient(135deg, #0c3b6f, #1c5c9e);
    color:#ffffff;
    font-weight:700;
    font-size:14px;
    cursor:pointer;
    transition:.3s;
}

.submit-btn:hover{
    transform:translateY(-2px);
    box-shadow:0 14px 25px rgba(12,59,111,0.2);
}

/* ================= TABLE ================= */

.table-title{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:22px;
    flex-wrap:wrap;
    gap:15px;
}

.table-title h4{
    font-size:22px;
    color:#1d1812;
}

.table-badge{
    background:#eef2f9;
    color:#0c3b6f;
    padding:8px 16px;
    border-radius:30px;
    font-size:12px;
    font-weight:600;
}

.table-responsive{
    overflow-x:auto;
}

.category-table{
    width:100%;
    border-collapse:collapse;
}

.category-table thead th{
    background:#fbf8f2;
    padding:18px;
    font-size:13px;
    text-transform:uppercase;
    letter-spacing:.05em;
    color:#786954;
    border-bottom:1px solid #eee3d4;
}

.category-table tbody td{
    padding:22px 18px;
    border-bottom:1px solid #f3ede4;
    font-size:14px;
    vertical-align:middle;
}

.category-table tbody tr:hover{
    background:#fffdf9;
}

.category-name{
    font-weight:700;
    font-size:15px;
    color:#1d1812;
}

.category-desc{
    color:#6f6251;
    line-height:1.6;
}

.action-area{
    text-align:right;
}

.delete-btn{
    border:none;
    background:#fff2f2;
    color:#c0392b;
    padding:11px 18px;
    border-radius:14px;
    cursor:pointer;
    font-size:13px;
    font-weight:600;
    transition:.3s;
}

.delete-btn:hover{
    background:#ffe3e3;
    transform:translateY(-1px);
}

.empty-state{
    text-align:center;
    padding:60px 20px;
    color:#9a8d79;
}

/* ================= FORM CARD KHUSUS BIRU (GLASS CARD PERTAMA) ================= */

.category-wrapper .glass-card:first-of-type{
    background:#0c3b6f !important;
    border:none !important;
}

.category-wrapper .glass-card:first-of-type .card-top{
    background:#0c3b6f !important;
    border-bottom:1px solid rgba(255,255,255,0.2);
}

.category-wrapper .glass-card:first-of-type .card-body-custom{
    background:#0c3b6f !important;
}

.category-wrapper .glass-card:first-of-type h4,
.category-wrapper .glass-card:first-of-type p{
    color:#ffffff !important;
}

.category-wrapper .glass-card:first-of-type .input-modern{
    background:#ffffff !important;
    color:#000 !important;
    border-color:#d4c4a8;
}

.category-wrapper .glass-card:first-of-type .submit-btn{
    background:linear-gradient(135deg, #0c3b6f, #1c5c9e) !important;
    color:#ffffff !important;
}

.category-wrapper .glass-card:first-of-type .submit-btn:hover{
    box-shadow:0 8px 18px rgba(0,0,0,0.2);
}

/* ================= RESPONSIVE ================= */

@media(max-width:992px){
    .form-grid{
        grid-template-columns:1fr;
    }
}

@media(max-width:768px){
    .category-wrapper{
        padding:20px;
    }

    .page-title h2{
        font-size:28px;
    }

    .card-body-custom{
        padding:20px;
    }

    .card-top{
        padding:22px;
    }
}

</style>

<div class="category-wrapper">

    <!-- HEADER -->
    <div class="page-header">

        <div class="page-title">
            <small>
                <i class="fas fa-layer-group"></i>
                MASTER DATA KATEGORI
            </small>

            <h2>
                <i class="fas fa-tags" style="color:#0c3b6f;"></i>
                Kelola Kategori Buku
            </h2>

            <p>
                Atur seluruh kategori buku perpustakaan dengan tampilan premium,
                modern, rapi, dan profesional agar pengelolaan data menjadi lebih mudah.
            </p>
        </div>

        <a href="{{ route('admin.dashboard') }}" class="back-btn">
            <i class="fas fa-arrow-left"></i>
            Kembali Dashboard
        </a>

    </div>

    <!-- ALERT -->
    @if(session('success'))
        <div class="success-alert">
            <i class="fas fa-check-circle"></i>
            {{ session('success') }}
        </div>
    @endif

    <!-- FORM CARD (background warna #0c3b6f) -->
    <div class="glass-card">

        <div class="card-top">
            <h4>Tambah Kategori Baru</h4>
            <p>Masukkan nama kategori dan deskripsi singkat kategori buku</p>
        </div>

        <div class="card-body-custom">

            <form action="{{ route('admin.categories.store') }}" method="POST">
                @csrf

                <div class="form-grid">

                    <input
                        type="text"
                        name="name"
                        class="input-modern"
                        placeholder="Nama kategori"
                        required
                    >

                    <input
                        type="text"
                        name="description"
                        class="input-modern"
                        placeholder="Deskripsi kategori"
                    >

                    <button type="submit" class="submit-btn">
                        <i class="fas fa-plus-circle"></i>
                        Tambah Kategori
                    </button>

                </div>
            </form>

        </div>
    </div>

    <!-- TABLE CARD -->
    <div class="glass-card">

        <div class="card-body-custom">

            <div class="table-title">
                <h4>
                    <i class="fas fa-bookmark" style="color:#0c3b6f;"></i>
                    Daftar Semua Kategori
                </h4>

                <div class="table-badge">
                    Total:
                    {{ $categories->count() }}
                    Kategori
                </div>
            </div>

            <div class="table-responsive">

                <table class="category-table">

                    <thead>
                        <tr>
                            <th>Nama Kategori</th>
                            <th>Deskripsi</th>
                            <th style="text-align:right;">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($categories as $category)
                            <tr>

                                <td class="category-name">
                                    {{ $category->name }}
                                </td>

                                <td class="category-desc">
                                    {{ $category->description ?? '-' }}
                                </td>

                                <td class="action-area">
                                    <form
                                        action="{{ route('admin.categories.destroy', $category) }}"
                                        method="POST"
                                        style="display:inline-block;"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="delete-btn"
                                            onclick="return confirm('Yakin ingin menghapus kategori ini?')"
                                        >
                                            <i class="fas fa-trash-alt"></i>
                                            Hapus
                                        </button>
                                    </form>
                                </td>

                            </tr>
                        @empty

                            <tr>
                                <td colspan="3">
                                    <div class="empty-state">
                                        <i class="fas fa-folder-open"></i>
                                        Belum ada kategori tersedia
                                    </div>
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

@endsection