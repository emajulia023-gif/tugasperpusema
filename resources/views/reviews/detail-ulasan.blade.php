{{-- resources/views/reviews/detail-ulasan.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>Detail Ulasan</title>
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
            max-width: 640px;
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
            margin-bottom: 1.5rem;
        }
        .book-info {
            background: #eef2ff;
            padding: 1rem;
            border-radius: 20px;
            margin-bottom: 1.2rem;
        }
        .book-title {
            font-size: 1.3rem;
            font-weight: 700;
            color: #0c3b6f;
            margin-bottom: 0.25rem;
        }
        .book-meta {
            font-size: 0.85rem;
            color: #475569;
        }
        hr {
            margin: 1rem 0;
            border: none;
            border-top: 1px solid #e2e8f0;
        }
        .detail-grid {
            background: #f8fafc;
            border-radius: 20px;
            padding: 1.2rem;
        }
        .detail-row {
            display: flex;
            flex-wrap: wrap;
            margin-bottom: 1rem;
            gap: 0.5rem;
        }
        .detail-label {
            font-weight: 700;
            min-width: 100px;
            color: #0c3b6f;
        }
        .detail-value {
            flex: 1;
            color: #1e293b;
        }
        .rating-readonly i {
            margin-right: 4px;
        }
        .btn-batal {
            display: block;
            width: 100%;
            padding: 0.85rem;
            background: transparent;
            border: 1.5px solid #cbd5e1;
            border-radius: 60px;
            font-weight: 600;
            text-align: center;
            cursor: pointer;
            margin-top: 1.5rem;
            text-decoration: none;
            color: #334155;
            transition: 0.2s;
        }
        .btn-batal:hover {
            background: #f8fafc;
        }
        @media (max-width: 550px) {
            .review-container { padding: 1.5rem; }
            .detail-label { min-width: 80px; }
        }
    </style>
</head>
<body>
<div class="review-card">
    <div class="review-container">
        <h1 class="review-title">Detail Ulasan</h1>

        <div class="book-info">
            <div class="book-title">{{ $review->book->title ?? 'Judul tidak tersedia' }}</div>
            <div class="book-meta">{{ $review->book->author ?? 'Penulis tidak diketahui' }}, {{ $review->book->year ?? '-' }}</div>
            <div class="book-meta">ISBN: {{ $review->book->isbn ?? '-' }}</div>
        </div>

        <hr>

        <div class="detail-grid">
            <div class="detail-row">
                <span class="detail-label">Pembaca :</span>
                <span class="detail-value">{{ $review->user->name ?? 'Anonim' }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Buku :</span>
                <span class="detail-value">{{ $review->book->title ?? '-' }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Rating :</span>
                <div class="rating-readonly" id="detailRatingStars"></div>
            </div>
            <div class="detail-row">
                <span class="detail-label">Ulasan :</span>
                <span class="detail-value">{{ $review->comment }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Tanggal :</span>
                <span class="detail-value">{{ $review->created_at->translatedFormat('d F Y') }}</span>
            </div>
        </div>

        <a href="{{ route('reviews.index') }}" class="btn-batal">Batal</a>
    </div>
</div>

<script>
    const rating = {{ $review->rating }};
    const container = document.getElementById('detailRatingStars');
    let starsHtml = '';
    for (let i = 1; i <= 5; i++) {
        if (i <= rating) starsHtml += '<i class="fas fa-star" style="color:#f5b042;"></i> ';
        else starsHtml += '<i class="far fa-star" style="color:#cbd5e1;"></i> ';
    }
    container.innerHTML = starsHtml + `<span style="margin-left:6px; font-weight:500;">${rating}/5</span>`;
</script>
</body>
</html>