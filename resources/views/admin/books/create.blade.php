@extends('layouts.app')
@section('title', isset($book) ? 'Edit Buku' : 'Tambah Buku')
@section('hideNavbar')
@endsection

@section('content')
<style>
@import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Lato:wght@300;400;700&display=swap');
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
body { font-family: 'Lato', sans-serif; background: #cfc4a0; min-height: 100vh; }

.topbar {
    background: #1a1713; padding: 14px 24px;
    display: flex; align-items: center;
    border-bottom: 2px solid #c9a84c;
    position: fixed; top: 0; left: 0; right: 0; z-index: 900; height: 56px;
}
.topbar-title { color: #c9a84c; font-family: 'Playfair Display', serif; font-size: 20px; }

.main { margin-top: 56px; padding: 28px 32px; }
.form-card {
    background: #1e3a6e; border-radius: 14px;
    padding: 32px; max-width: 640px;
    box-shadow: 0 6px 24px rgba(0,0,0,.25);
}

.form-card h2 { font-family: 'Playfair Display', serif; color: #c9a84c;
    font-size: 20px; margin-bottom: 24px; }

.form-group { margin-bottom: 18px; }
.form-group label { display: block; color: rgba(255,255,255,.8);
    font-size: 13px; font-weight: 700; margin-bottom: 6px; letter-spacing: .4px; }

.form-group input,
.form-group select,
.form-group textarea {
    width: 100%; background: rgba(255,255,255,.08);
    border: 1px solid rgba(255,255,255,.15); border-radius: 8px;
    color: #fff; font-family: 'Lato', sans-serif; font-size: 14px;
    padding: 10px 14px; transition: border .2s;
}
.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus {
    outline: none; border-color: #c9a84c;
}
.form-group select option { background: #1e3a6e; }
.form-group textarea { resize: vertical; min-height: 90px; }

.form-group input[type="file"] { padding: 8px 14px; cursor: pointer; }

.cover-preview { margin-top: 10px; }
.cover-preview img { width: 80px; height: 100px; object-fit: cover;
    border-radius: 6px; border: 2px solid rgba(201,168,76,.4); }

.error-msg { color: #f06464; font-size: 12px; margin-top: 4px; }

.form-actions { display: flex; gap: 12px; margin-top: 24px; }

.btn-save { background: #c9a84c; color: #1a1713; border: none;
    padding: 10px 28px; border-radius: 8px; font-size: 14px;
    font-weight: 700; cursor: pointer; font-family: 'Lato', sans-serif;
    transition: background .2s; }
.btn-save:hover { background: #b8932e; }

.btn-cancel { background: rgba(255,255,255,.08); color: rgba(255,255,255,.7);
    border: 1px solid rgba(255,255,255,.15); padding: 10px 22px;
    border-radius: 8px; font-size: 14px; text-decoration: none;
    font-weight: 700; transition: background .2s; }
.btn-cancel:hover { background: rgba(255,255,255,.14); color: #fff; }
</style>

<div class="topbar">
    <div class="topbar-title">📚 Admin — {{ isset($book) ? 'Edit Buku' : 'Tambah Buku' }}</div>
</div>

<div class="main">
    <div class="form-card">
        <h2>{{ isset($book) ? '✏️ Edit Buku' : '➕ Tambah Buku Baru' }}</h2>

        <form action="{{ isset($book) ? route('admin.books.update', $book) : route('admin.books.store') }}"
              method="POST" enctype="multipart/form-data">
            @csrf
            @if(isset($book)) @method('PUT') @endif

            <div class="form-group">
                <label>Judul Buku *</label>
                <input type="text" name="title" value="{{ old('title', $book->title ?? '') }}" placeholder="Masukkan judul buku">
                @error('title') <div class="error-msg">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Penulis *</label>
                <input type="text" name="author" value="{{ old('author', $book->author ?? '') }}" placeholder="Nama penulis">
                @error('author') <div class="error-msg">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Penerbit</label>
                <input type="text" name="publisher" value="{{ old('publisher', $book->publisher ?? '') }}" placeholder="Nama penerbit">
            </div>

            <div class="form-group">
                <label>Tahun Terbit</label>
                <input type="number" name="published_year" value="{{ old('published_year', $book->published_year ?? '') }}" placeholder="2024">
            </div>

            <div class="form-group">
                <label>Kategori</label>
                <select name="category_id">
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id', $book->category_id ?? '') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Stok *</label>
                <input type="number" name="stock" value="{{ old('stock', $book->stock ?? 0) }}" min="0">
                @error('stock') <div class="error-msg">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Sinopsis</label>
                <textarea name="summary" placeholder="Deskripsi singkat buku...">{{ old('summary', $book->summary ?? '') }}</textarea>
            </div>

            <div class="form-group">
                <label>Cover Buku</label>
                <input type="file" name="cover" accept="image/*" onchange="previewCover(event)">
                <small style="color:rgba(255,255,255,.5); font-size:11px;">Format: JPG, PNG, WEBP. Maks 2MB.</small>
                @error('cover') <div class="error-msg">{{ $message }}</div> @enderror

                {{-- Preview cover lama --}}
                @if(isset($book) && $book->cover)
                <div class="cover-preview">
                    <img id="cover-img" src="{{ asset('storage/' . $book->cover) }}" alt="Cover">
                </div>
                @else
                <div class="cover-preview">
                    <img id="cover-img" src="#" alt="Preview" style="display:none;">
                </div>
                @endif
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-save">💾 Simpan</button>
                <a href="{{ route('admin.books.index') }}" class="btn-cancel">Batal</a>
            </div>
        </form>
    </div>
</div>

<script>
function previewCover(event) {
    const img = document.getElementById('cover-img');
    img.src = URL.createObjectURL(event.target.files[0]);
    img.style.display = 'block';
}
</script>
@endsection