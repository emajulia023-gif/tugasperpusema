{{-- resources/views/reviews/tambah-ulasan.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>Tambah Ulasan</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body {
            background: #f0f2f5;
            font-family: system-ui, 'Segoe UI', 'Roboto', sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 1.5rem;
        }
        .review-card {
            max-width: 600px;
            width: 100%;
            background: white;
            border-radius: 28px;
            box-shadow: 0 20px 35px -12px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        .review-container { padding: 2rem 1.8rem; }
        .review-title {
            font-size: 1.85rem;
            font-weight: 700;
            color: #1e2a3e;
            margin-bottom: 1.75rem;
            border-left: 5px solid #0c3b6f;
            padding-left: 1rem;
            line-height: 1.2;
        }
        .form-group { margin-bottom: 1.75rem; }
        .field-label {
            font-weight: 600;
            font-size: 1.1rem;
            color: #0f172a;
            margin-bottom: 0.6rem;
            display: block;
        }
        .input-buku, select {
            width: 100%;
            padding: 0.9rem 1rem;
            font-size: 1rem;
            border: 1.5px solid #e2e8f0;
            border-radius: 18px;
            background: #fefefe;
            transition: all 0.2s;
            font-family: inherit;
            outline: none;
        }
        .input-buku:focus, select:focus {
            border-color: #0c3b6f;
            box-shadow: 0 0 0 3px rgba(12,59,111,0.2);
        }
        .textarea-ulasan {
            width: 100%;
            padding: 0.9rem 1rem;
            font-size: 1rem;
            border: 1.5px solid #e2e8f0;
            border-radius: 22px;
            font-family: inherit;
            resize: vertical;
            min-height: 120px;
            outline: none;
        }
        .textarea-ulasan:focus {
            border-color: #0c3b6f;
            box-shadow: 0 0 0 3px rgba(12,59,111,0.2);
        }
        .stars-container {
            display: flex;
            gap: 0.5rem;
            align-items: center;
            background: #f9fafb;
            padding: 0.6rem 1rem;
            border-radius: 48px;
            border: 1px solid #eef2ff;
            width: fit-content;
            cursor: pointer;
        }
        .star {
            font-size: 2rem;
            line-height: 1;
            transition: transform 0.1s;
            cursor: pointer;
            user-select: none;
        }
        .star-active { color: #f5b042; }
        .star-inactive { color: #cbd5e1; }
        .rating-hint {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            flex-wrap: wrap;
        }
        .click-hint {
            font-size: 0.75rem;
            color: #64748b;
            background: #f1f5f9;
            padding: 0.2rem 0.7rem;
            border-radius: 25px;
        }
        .button-group {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
            flex-wrap: wrap;
        }
        .btn {
            flex: 1;
            padding: 0.85rem;
            font-size: 1rem;
            font-weight: 600;
            border-radius: 60px;
            cursor: pointer;
            text-align: center;
            border: none;
            font-family: inherit;
            transition: 0.2s;
            text-decoration: none;
            display: inline-block;
        }
        .btn-batal {
            background: transparent;
            border: 1.5px solid #cbd5e1;
            color: #334155;
        }
        .btn-batal:hover { background: #f8fafc; }
        .btn-simpan {
            background: #0c3b6f;
            color: white;
            box-shadow: 0 2px 6px rgba(12,59,111,0.25);
        }
        .btn-simpan:hover { background: #0a2e5a; transform: translateY(-1px); }
        .alert-error {
            background: #fee2e2;
            border: 1px solid #fca5a5;
            color: #991b1b;
            padding: 12px 16px;
            border-radius: 12px;
            margin-bottom: 20px;
            font-size: 14px;
        }
        .empty-state {
            text-align: center;
            padding: 32px 16px;
            color: #64748b;
        }
        .empty-state i { font-size: 48px; color: #cbd5e1; margin-bottom: 12px; display: block; }
        .empty-state p { font-size: 15px; margin-bottom: 8px; }
        .empty-state a { color: #0c3b6f; font-weight: 600; text-decoration: none; }
        @media (max-width: 550px) {
            .review-container { padding: 1.5rem; }
            .review-title { font-size: 1.6rem; }
            .star { font-size: 1.6rem; }
        }
    </style>
</head>
<body>
<div class="review-card">
    <div class="review-container">
        <h1 class="review-title">Tambah Ulasan</h1>

        @if($errors->any())
            <div class="alert-error">
                @foreach($errors->all() as $error)
                    <div><i class="fas fa-exclamation-circle"></i> {{ $error }}</div>
                @endforeach
            </div>
        @endif

        @if($books->isEmpty())
            {{-- Tidak ada buku yang bisa diulas --}}
            <div class="empty-state">
                <i class="fas fa-star-half-alt"></i>
                <p>Kamu belum bisa mengulas buku apapun.</p>
                <p style="font-size:13px;color:#94a3b8;">Ulasan hanya bisa diberikan untuk buku yang sudah kamu pinjam dan kembalikan.</p>
                <br>
                <a href="{{ route('books.catalog') }}">Lihat Katalog Buku →</a>
            </div>
            <div class="button-group">
                <a href="{{ route('reviews.index') }}" class="btn btn-batal">Kembali</a>
            </div>
        @else
            <form action="{{ route('reviews.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <div class="field-label">Buku</div>
                    <select name="book_id" class="input-buku" required>
                        <option value="">Pilih buku yang ingin diulas</option>
                        @foreach($books as $book)
                            <option value="{{ $book->id }}"
                                {{ (old('book_id', $selectedBookId ?? '') == $book->id) ? 'selected' : '' }}>
                                {{ $book->title }} — {{ $book->author }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <div class="field-label">Rating</div>
                    <div class="rating-hint">
                        <div class="stars-container" id="starsContainer"></div>
                        <span class="click-hint">★ klik bintang untuk rating</span>
                    </div>
                    <input type="hidden" name="rating" id="ratingValue" value="{{ old('rating', 5) }}">
                </div>

                <div class="form-group">
                    <div class="field-label">Ulasan</div>
                    <textarea name="comment" class="textarea-ulasan"
                              placeholder="Tulis ulasan Anda tentang buku ini..."
                              rows="4" required>{{ old('comment') }}</textarea>
                </div>

                <div class="button-group">
                    <a href="{{ route('reviews.index') }}" class="btn btn-batal">Batalkan</a>
                    <button type="submit" class="btn btn-simpan">Simpan Ulasan</button>
                </div>
            </form>
        @endif
    </div>
</div>

<script>
    let currentRating = parseInt(document.getElementById('ratingValue').value) || 5;
    const starsContainer = document.getElementById('starsContainer');
    const ratingInput    = document.getElementById('ratingValue');

    function renderStars() {
        if (!starsContainer) return;
        starsContainer.innerHTML = '';
        for (let i = 0; i < 5; i++) {
            const star = document.createElement('span');
            star.classList.add('star');
            star.textContent = i < currentRating ? '★' : '☆';
            star.classList.add(i < currentRating ? 'star-active' : 'star-inactive');
            star.setAttribute('data-index', i);
            starsContainer.appendChild(star);
        }
    }

    if (starsContainer) {
        starsContainer.addEventListener('click', (e) => {
            const star = e.target.closest('.star');
            if (!star) return;
            currentRating = parseInt(star.getAttribute('data-index')) + 1;
            ratingInput.value = currentRating;
            renderStars();
        });
        renderStars();
    }
</script>
</body>
</html>
