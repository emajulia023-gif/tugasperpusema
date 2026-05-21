{{-- resources/views/reviews/daftar-ulasan.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard - Ulasan Pembaca</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;400;500;600;700&display=swap" rel="stylesheet">
  <style>
    * { margin:0; padding:0; box-sizing:border-box; }
    body {
      background: #f4f7fc;
      font-family: 'Inter', sans-serif;
      padding: 2rem 1.5rem;
      color: #1e2a3e;
    }
    .dashboard-container { max-width:1440px; margin:0 auto; }
    .page-header {
      margin-bottom: 1.75rem;
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
      gap: 1rem;
    }
    .header-left h1 {
      font-size: 1.85rem;
      font-weight: 600;
      color: #0f2b3d;
      display: flex;
      align-items: center;
      gap: 12px;
    }
    .header-left h1 i { color:#3b82f6; font-size:1.8rem; }
    .breadcrumb {
      color: #5b6e8c;
      font-size: 0.85rem;
      margin-top: 6px;
    }
    .breadcrumb a {
      text-decoration: none;
      color: #2c6e9e;
      font-weight: 600;
    }
    .breadcrumb a:hover { text-decoration:underline; }
    .btn-add {
      background: #3b82f6;
      color: white;
      padding: 0.7rem 1.4rem;
      border-radius: 40px;
      font-weight: 600;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      gap: 8px;
      transition: 0.2s;
    }
    .btn-add:hover { background:#2563eb; transform:translateY(-1px); }
    .table-wrapper {
      background: white;
      border-radius: 24px;
      box-shadow: 0 12px 30px rgba(0,0,0,0.05);
      overflow-x: auto;
    }
    .review-table {
      width: 100%;
      border-collapse: collapse;
      font-size: 0.9rem;
      min-width: 900px;
    }
    .review-table th {
      text-align: left;
      padding: 1.1rem 1.2rem;
      background: #f9fafc;
      border-bottom: 1px solid #e6edf4;
      font-weight: 600;
      color: #1e3a5f;
    }
    .review-table td {
      padding: 1.1rem 1.2rem;
      border-bottom: 1px solid #eff3f8;
      vertical-align: top;
    }
    .review-table tr:last-child td { border-bottom: none; }
    .review-table tbody tr:hover { background-color: #fefef9; }
    .pembaca-nama { font-weight:700; color:#0b355c; margin-bottom:4px; }
    .pembaca-lokasi { font-size:0.7rem; color:#6c7f9e; display:flex; align-items:center; gap:4px; }
    .buku-info { display:flex; flex-direction:column; }
    .buku-judul { font-weight:650; color:#115e67; }
    .buku-penulis { font-size:0.7rem; color:#6883a0; margin-top:4px; display:flex; align-items:center; gap:5px; }
    .rating-stars { display:flex; align-items:center; gap:4px; flex-wrap:wrap; }
    .star-filled { color:#f5b042; font-size:0.95rem; }
    .rating-number { font-weight:600; margin-left:6px; background:#f0f2f5; padding:2px 8px; border-radius:40px; font-size:0.75rem; }
    .ulasan-teks { max-width:280px; font-size:0.85rem; color:#2c3f58; line-height:1.45; display:-webkit-box; -webkit-line-clamp:3; -webkit-box-orient:vertical; overflow:hidden; }
    .tanggal-badge { background:#eef2fa; padding:4px 12px; border-radius:30px; font-size:0.75rem; font-weight:500; white-space:nowrap; display:inline-block; color:#2c6280; }
    .action-icons { display:flex; gap:12px; flex-wrap:wrap; align-items:center; }
    .action-icon {
      color: #8a9bb0;
      font-size: 1.1rem;
      transition: 0.15s;
      text-decoration: none;
      display: inline-flex;
    }
    .action-icon:hover { transform:scale(1.08); }
    .action-icon.view:hover { color:#3b82f6; }
    .action-icon.edit:hover { color:#e68a2e; }
    .action-icon.delete:hover { color:#dc4c4c; }
    .btn-delete {
      background: none;
      border: none;
      cursor: pointer;
      padding: 0;
    }
    .table-footer-note {
      margin-top: 18px;
      font-size: 0.75rem;
      color: #7c8ea0;
      text-align: right;
      border-top: 1px solid #e2e8f0;
      padding-top: 16px;
    }
    .alert-success {
      background: #d1fae5;
      color: #065f46;
      padding: 0.75rem 1rem;
      border-radius: 16px;
      margin-bottom: 1rem;
    }
    .pagination {
      display: inline-flex;
      gap: 0.25rem;
      list-style: none;
    }
    .pagination a, .pagination span {
      padding: 0.4rem 0.8rem;
      border-radius: 30px;
      background: white;
      color: #2c6e9e;
      text-decoration: none;
    }
    .pagination .active span {
      background: #3b82f6;
      color: white;
    }
  </style>
</head>
<body>
<div class="dashboard-container">
  <div class="page-header">
    <div class="header-left">
      <h1><i class="fas fa-book-open-reader"></i> Ulasan Pembaca</h1>
      <div class="breadcrumb">
        <i class="fas fa-tachometer-alt"></i> 
        <a href="{{ url('/dashboard') }}">Dashboard</a> 
        <i class="fas fa-chevron-right"></i> 
        <span>Ulasan Pembaca</span>
      </div>
    </div>
    <a href="{{ route('reviews.create') }}" class="btn-add"><i class="fas fa-plus-circle"></i> Tambah Ulasan</a>
  </div>

  @if(session('success'))
    <div class="alert-success">{{ session('success') }}</div>
  @endif

  <div class="table-wrapper">
    <table class="review-table">
      <thead>
        <tr><th>No</th><th>Pembaca</th><th>Buku</th><th>Rating</th><th>Ulasan</th><th>Tanggal</th><th>Aksi</th></tr>
      </thead>
      <tbody>
        @forelse($reviews as $index => $review)
        <tr>
          <td>{{ $reviews->firstItem() + $index }}</td>
          <td>
            <div class="pembaca-nama">{{ $review->user->name ?? 'Anonim' }}</div>
            <div class="pembaca-lokasi"><i class="fas fa-map-marker-alt"></i> {{ $review->user->city ?? 'Tidak diketahui' }}</div>
          </td>
          <td>
            <div class="buku-info">
              <span class="buku-judul">{{ $review->book->title ?? 'Buku tidak ditemukan' }}</span>
              <span class="buku-penulis"><i class="fas fa-feather-alt"></i> {{ $review->book->author ?? '-' }}</span>
            </div>
          </td>
          <td>
            <div class="rating-stars">
              @for($i=1; $i<=5; $i++)
                @if($i <= $review->rating)
                  <i class="fas fa-star star-filled"></i>
                @else
                  <i class="far fa-star" style="color:#d1d5db;"></i>
                @endif
              @endfor
              <span class="rating-number">{{ $review->rating }}</span>
            </div>
          </td>
          <td><div class="ulasan-teks">{{ $review->comment }}</div></td>
          <td><span class="tanggal-badge"><i class="far fa-calendar-alt"></i> {{ $review->created_at->translatedFormat('d F Y') }}</span></td>
          <td class="action-icons">
            <a href="{{ route('reviews.show', $review->id) }}" class="action-icon view" title="Lihat detail"><i class="fas fa-eye"></i></a>
            <a href="{{ route('reviews.edit', $review->id) }}" class="action-icon edit" title="Edit ulasan"><i class="fas fa-edit"></i></a>
            <form action="{{ route('reviews.destroy', $review->id) }}" method="POST" style="display:inline;">
              @csrf
              @method('DELETE')
              <button type="submit" class="btn-delete action-icon delete" title="Hapus" onclick="return confirm('Hapus ulasan ini?')"><i class="fas fa-trash-alt"></i></button>
            </form>
          </td>
        </tr>
        @empty
          <tr><td colspan="7" style="text-align:center; padding:2rem;">Belum ada ulasan. <a href="{{ route('reviews.create') }}">Tambah ulasan pertama</a></td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  <div class="table-footer-note">
    {{ $reviews->links() }}
  </div>
</div>
</body>
</html>