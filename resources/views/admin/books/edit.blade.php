@extends('layouts.app')
@section('title', 'Edit Buku')
@section('hideNavbar')
@endsection

@section('content')
<style>
@import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Lato:wght@300;400;700&display=swap');
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
body { font-family: 'Lato', sans-serif; background: #cfc4a0; min-height: 100vh; }

.topbar {
    background: #1a1713; padding: 14px 24px;
    display: flex; align-items: center; gap: 16px;
    border-bottom: 2px solid #c9a84c;
    position: fixed; top: 0; left: 0; right: 0; z-index: 900; height: 56px;
}
.topbar-title { color: #c9a84c; font-family: 'Playfair Display', serif; font-size: 20px; }
.topbar-back { color: rgba(255,255,255,.6); text-decoration: none; font-size: 13px; margin-left: auto; }
.topbar-back:hover { color: #c9a84c; }

.main { margin-top: 56px; padding: 32px; display: flex; justify-content: center; }

.form-card {
    background: #1e3a6e; border-radius: 14px;
    padding: 36px; width: 100%; max-width: 680px;
    box-shadow: 0 6px 24px rgba(0,0,0,.25);
}
.form-card h2 {
    font-family: 'Playfair Display', serif; color: #c9a84c;
    font-size: 22px; margin-bottom: 28px;
    padding-bottom: 16px; border-bottom: 1px solid rgba(201,168,76,.2);
}

.form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }

.form-group { margin-bottom: 18px; }
.form-group label {
    display: block; color: rgba(255,255,255,.85);
    font-size: 12px; font-weight: 700; margin-bottom: 7px;
    letter-spacing: .5px; text-transform: uppercase;
}
.form-group input,
.form-group select,
.form-group textarea {
    width: 100%; background: rgba(255,255,255,.07);
    border: 1px solid rgba(255,255,255,.15); border-radius: 8px;
    color: #fff; font-family: 'Lato', sans-serif; font-size: 14px;
    padding: 10px 14px; transition: border .2s; outline: none;
}
.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus { border-color: #c9a84c; background: rgba(255,255,255,.1); }
.form-group select option { background: #1e3a6e; color: #fff; }
.form-group textarea { resize: vertical; min-height: 100px; }
.form-group input[type="file"] { padding: 8px 14px; cursor: pointer; color: rgba(255,255,255,.7); }
.form-group input[type="file"]::-webkit-file-upload-button {
    background: rgba(201,168,76,.2); border: 1px solid rgba(201,168,76,.4);
    color: #c9a84c; padding: 5px 14px; border-radius: 6px;
    cursor: pointer; font-family: 'Lato', sans-serif; font-size: 12px; margin-right: 10px;
}

.hint { color: rgba(255,255,255,.4); font-size: 11px; margin-top: 5px; }
.error-msg { color: #f06464; font-size: 12px; margin-top: 5px; }

.cover-upload-area {
    border: 2px dashed rgba(201,168,76,.3);
    border-radius: 10px; padding: 20px; transition: border .2s;
}
.cover-upload-area:hover { border-color: rgba(201,168,76,.6); }

.current-cover-wrap {
    display: flex; align-items: flex-start; gap: 16px; margin-bottom: 14px;
}
.current-cover-img {
    width: 80px; height: 104px; object-fit: cover;
    border-radius: 6px; border: 2px solid rgba(201,168,76,.4);
}
.cover-actions { display: flex; flex-direction: column; gap: 8px; justify-content: center; }
.btn-remove-cover {
    background: rgba(240,100,100,.15); color: #f06464;
    border: 1px solid rgba(240,100,100,.3); padding: 5px 12px;
    border-radius: 6px; font-size: 12px; cursor: pointer;
    font-family: 'Lato', sans-serif;
}
.btn-remove-cover:hover { background: rgba(240,100,100,.3); }

.cover-preview-wrap { display: flex; align-items: flex-start; gap: 16px; margin-top: 14px; }
.cover-preview-img {
    width: 80px; height: 104px; object-fit: cover;
    border-radius: 6px; border: 2px solid rgba(201,168,76,.4); display: none;
}
.cover-preview-info { color: rgba(255,255,255,.5); font-size: 12px; line-height: 1.6; }

.form-actions {
    display: flex; gap: 12px; margin-top: 28px;
    padding-top: 20px; border-top: 1px solid rgba(255,255,255,.08);
}
.btn-save {
    background: #c9a84c; color: #1a1713; border: none;
    padding: 11px 32px; border-radius: 8px; font-size: 14px;
    font-weight: 700; cursor: pointer; font-family: 'Lato', sans-serif;
    transition: background .2s;
}
.btn-save:hover { background: #b8932e; }
.btn-cancel {
    background: rgba(255,255,255,.07); color: rgba(255,255,255,.7);
    border: 1px solid rgba(255,255,255,.15); padding: 11px 24px;
    border-radius: 8px; font-size: 14px; text-decoration: none;
    font-weight: 700; transition: background .2s;
}
.btn-cancel:hover { background: rgba(255,255,255,.13); color: #fff; text-decoration: none; }

.alert-error {
    background: rgba(240,100,100,.12); border: 1px solid rgba(240,100,100,.3);
    color: #f06464; padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; font-size: 13px;
}
</style>

<div class="topbar">
    <div class="topbar-title">📚 Admin — Edit Buku</div>
    <a href="{{ route('admin.books') }}" class="topbar-back">← Kembali ke Daftar Buku</a>
</div>

<div class="main">
    <div class="form-card">
        <h2>✏️ Edit Buku</h2>

        @if($errors->any())
            <div class="alert-error">
                @foreach($errors->all() as $e)
                    <div>• {{ $e }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('admin.books.update', $book) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-row">
                <div class="form-group">
                    <label>Judul Buku *</label>
                    <input type="text" name="title" value="{{ old('title', $book->title) }}" required>
                    @error('title') <div class="error-msg">{{ $message }}</div> @enderror
                </div>
                <div class="form-group">
                    <label>Penulis *</label>
                    <input type="text" name="author" value="{{ old('author', $book->author) }}" required>
                    @error('author') <div class="error-msg">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Penerbit *</label>
                    <input type="text" name="publisher" value="{{ old('publisher', $book->publisher) }}" required>
                    @error('publisher') <div class="error-msg">{{ $message }}</div> @enderror
                </div>
                <div class="form-group">
                    <label>Tahun Terbit</label>
                    <input type="number" name="published_year" value="{{ old('published_year', $book->published_year) }}" min="1900" max="{{ date('Y') + 5 }}">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Kategori *</label>
                    <select name="category_id" required>
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id', $book->category_id) == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id') <div class="error-msg">{{ $message }}</div> @enderror
                </div>
                <div class="form-group">
                    <label>Stok *</label>
                    <input type="number" name="stock" value="{{ old('stock', $book->stock) }}" min="0" required>
                    @error('stock') <div class="error-msg">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="form-group">
                <label>Status</label>
                <select name="status">
                    <option value="available"   {{ old('status', $book->status) === 'available'   ? 'selected' : '' }}>Tersedia</option>
                    <option value="unavailable" {{ old('status', $book->status) === 'unavailable' ? 'selected' : '' }}>Tidak Tersedia</option>
                </select>
            </div>

            <div class="form-group">
                <label>Sinopsis</label>
                <textarea name="summary">{{ old('summary', $book->summary) }}</textarea>
            </div>

            <div class="form-group">
                <label>Cover Buku</label>
                <div class="cover-upload-area">

                    {{-- Tampilkan cover saat ini --}}
                    @if($book->cover)
                    <div class="current-cover-wrap" id="currentCoverWrap">
                        <img class="current-cover-img"
                             src="{{ str_starts_with($book->cover, 'assets/') ? asset($book->cover) : asset('storage/' . $book->cover) }}"
                             alt="Cover saat ini">
                        <div class="cover-actions">
                            <span style="color:rgba(255,255,255,.5);font-size:12px;">Cover saat ini</span>
                            <button type="button" class="btn-remove-cover" onclick="removeCover()">
                                🗑 Hapus Cover
                            </button>
                        </div>
                    </div>
                    <input type="hidden" name="remove_cover" id="removeCoverInput" value="0">
                    @endif

                    <input type="file" name="cover" id="coverInput" accept="image/jpg,image/jpeg,image/png,image/webp"
                           onchange="previewCover(event)">
                    <div class="hint" style="margin-top:8px;">Upload cover baru untuk mengganti · JPG, PNG, WEBP · Maks 2MB</div>

                    <div class="cover-preview-wrap">
                        <img id="cover-img" class="cover-preview-img" src="#" alt="Preview baru">
                        <div class="cover-preview-info" id="coverInfo"></div>
                    </div>
                </div>
                @error('cover') <div class="error-msg">{{ $message }}</div> @enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-save">💾 Simpan Perubahan</button>
                <a href="{{ route('admin.books') }}" class="btn-cancel">Batal</a>
            </div>
        </form>
    </div>
</div>

<script>
function previewCover(event) {
    const file = event.target.files[0];
    if (!file) return;
    const img  = document.getElementById('cover-img');
    const info = document.getElementById('coverInfo');
    img.src = URL.createObjectURL(file);
    img.style.display = 'block';
    info.textContent  = 'Cover baru: ' + file.name + ' (' + (file.size / 1024).toFixed(0) + ' KB)';
}

function removeCover() {
    const wrap  = document.getElementById('currentCoverWrap');
    const input = document.getElementById('removeCoverInput');
    if (wrap)  wrap.style.display  = 'none';
    if (input) input.value = '1';
}
</script>
@endsection
