{{-- resources/views/reviews/edit-ulasan.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>Edit Ulasan</title>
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
        }
        .review-container { padding: 2rem 1.8rem; }
        .review-title {
            font-size: 1.85rem;
            font-weight: 700;
            border-left: 5px solid #0c3b6f;
            padding-left: 1rem;
            margin-bottom: 1.75rem;
        }
        .form-group { margin-bottom: 1.75rem; }
        .field-label {
            font-weight: 600;
            font-size: 1.1rem;
            margin-bottom: 0.6rem;
            display: block;
        }
        .input-buku, select {
            width: 100%;
            padding: 0.9rem 1rem;
            border: 1.5px solid #e2e8f0;
            border-radius: 18px;
            background: #fefefe;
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
            border: 1.5px solid #e2e8f0;
            border-radius: 22px;
            font-family: inherit;
            resize: vertical;
            min-height: 140px;
            outline: none;
        }
        .textarea-ulasan:focus {
            border-color: #0c3b6f;
            box-shadow: 0 0 0 3px rgba(12,59,111,0.2);
        }
        .stars-container {
            display: flex;
            gap: 0.5rem;
            background: #f9fafb;
            padding: 0.6rem 1rem;
            border-radius: 48px;
            width: fit-content;
            cursor: pointer;
        }
        .star { font-size: 2rem; cursor: pointer; }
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
        }
        .btn {
            flex: 1;
            padding: 0.85rem;
            font-weight: 600;
            border-radius: 60px;
            cursor: pointer;
            text-align: center;
            border: none;
            font-family: inherit;
            text-decoration: none;
            display: inline-block;
        }
        .btn-batal {
            background: transparent;
            border: 1.5px solid #cbd5e1;
            color: #334155;
        }
        .btn-update {
            background: #0c3b6f;
            color: white;
            box-shadow: 0 2px 6px rgba(12,59,111,0.25);
        }
        .btn-update:hover { background: #0a2e5a; transform: translateY(-1px); }
        @media (max-width: 550px) {
            .review-container { padding: 1.5rem; }
            .star { font-size: 1.6rem; }
        }
    </style>
</head>
<body>
<div class="review-card">
    <div class="review-container">
        <h1 class="review-title">Edit Ulasan</h1>

        <form action="{{ route('reviews.update', $review->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <div class="field-label">Buku</div>
                <select name="book_id" class="input-buku" required>
                    @foreach($books as $book)
                        <option value="{{ $book->id }}" {{ $review->book_id == $book->id ? 'selected' : '' }}>
                            {{ $book->title }} - {{ $book->author }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <div class="field-label">Rating</div>
                <div class="rating-hint">
                    <div class="stars-container" id="starsContainer"></div>
                    <span class="click-hint">★ klik bintang untuk ubah rating</span>
                </div>
                <input type="hidden" name="rating" id="ratingValue" value="{{ $review->rating }}">
            </div>

            <div class="form-group">
                <div class="field-label">Ulasan</div>
                <textarea name="comment" class="textarea-ulasan" rows="5" required>{{ old('comment', $review->comment) }}</textarea>
            </div>

            <div class="button-group">
                <a href="{{ route('reviews.index') }}" class="btn btn-batal">Batal</a>
                <button type="submit" class="btn btn-update">update</button>
            </div>
        </form>
    </div>
</div>

<script>
    let currentRating = {{ $review->rating }};
    const starsContainer = document.getElementById('starsContainer');
    const ratingInput = document.getElementById('ratingValue');

    function renderStars() {
        starsContainer.innerHTML = '';
        for (let i = 0; i < 5; i++) {
            const star = document.createElement('span');
            star.classList.add('star');
            if (i < currentRating) {
                star.textContent = '★';
                star.classList.add('star-active');
            } else {
                star.textContent = '☆';
                star.classList.add('star-inactive');
            }
            star.setAttribute('data-index', i);
            starsContainer.appendChild(star);
        }
    }

    starsContainer.addEventListener('click', (e) => {
        const star = e.target.closest('.star');
        if (!star) return;
        const idx = parseInt(star.getAttribute('data-index'));
        currentRating = idx + 1;
        ratingInput.value = currentRating;
        renderStars();
    });

    renderStars();
</script>
</body>
</html>