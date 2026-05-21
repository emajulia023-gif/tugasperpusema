<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
  <title>Dashboard - Ulasan Pembaca</title>
  <!-- Font Awesome 6 (gratis) untuk ikon-ikon modern -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <!-- Google Fonts: Inter untuk tipografi bersih -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      background: #f4f7fc;
      font-family: 'Inter', sans-serif;
      padding: 2rem 1.5rem;
      color: #1e2a3e;
    }

    /* container dashboard */
    .dashboard-container {
      max-width: 1440px;
      margin: 0 auto;
    }

    /* header / judul */
    .page-header {
      margin-bottom: 1.75rem;
    }

    .page-header h1 {
      font-size: 1.85rem;
      font-weight: 600;
      color: #0f2b3d;
      letter-spacing: -0.3px;
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .page-header h1 i {
      color: #3b82f6;
      font-size: 1.8rem;
    }

    .breadcrumb {
      color: #5b6e8c;
      font-size: 0.85rem;
      margin-top: 6px;
      font-weight: 500;
    }

    .breadcrumb i {
      font-size: 0.75rem;
      margin: 0 6px;
    }

    /* card tabel */
    .table-wrapper {
      background: #ffffff;
      border-radius: 24px;
      box-shadow: 0 12px 30px rgba(0, 0, 0, 0.05), 0 4px 8px rgba(0, 0, 0, 0.02);
      overflow-x: auto;
      transition: all 0.2s;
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
      background-color: #f9fafc;
      border-bottom: 1px solid #e6edf4;
      font-weight: 600;
      color: #1e3a5f;
      font-size: 0.9rem;
      letter-spacing: 0.3px;
    }

    .review-table td {
      padding: 1.1rem 1.2rem;
      border-bottom: 1px solid #eff3f8;
      vertical-align: top;
      color: #1f2e45;
      line-height: 1.45;
    }

    /* baris terakhir tanpa border */
    .review-table tr:last-child td {
      border-bottom: none;
    }

    /* hover pada baris */
    .review-table tbody tr:hover {
      background-color: #fefef9;
      transition: 0.1s;
    }

    /* gaya untuk pembaca (bold, fleksibel) */
    .pembaca-nama {
      font-weight: 700;
      color: #0b355c;
      display: block;
      margin-bottom: 4px;
    }
    .pembaca-lokasi {
      font-size: 0.7rem;
      color: #6c7f9e;
      display: flex;
      align-items: center;
      gap: 4px;
      margin-top: 2px;
    }
    .pembaca-lokasi i {
      font-size: 0.65rem;
      width: 14px;
    }

    /* judul buku & penulis */
    .buku-info {
      display: flex;
      flex-direction: column;
    }
    .buku-judul {
      font-weight: 650;
      color: #115e67;
    }
    .buku-penulis {
      font-size: 0.7rem;
      color: #6883a0;
      margin-top: 4px;
      display: flex;
      align-items: center;
      gap: 5px;
    }

    /* rating bintang */
    .rating-stars {
      display: flex;
      align-items: center;
      gap: 4px;
      flex-wrap: wrap;
    }
    .star-filled {
      color: #f5b042;
      font-size: 0.95rem;
    }
    .rating-number {
      font-weight: 600;
      margin-left: 6px;
      background: #f0f2f5;
      padding: 2px 8px;
      border-radius: 40px;
      font-size: 0.75rem;
      color: #2c4c6e;
    }

    /* ulasan teks */
    .ulasan-teks {
      max-width: 280px;
      font-size: 0.85rem;
      color: #2c3f58;
      line-height: 1.45;
      display: -webkit-box;
      -webkit-line-clamp: 3;
      -webkit-box-orient: vertical;
      overflow: hidden;
    }

    /* tanggal */
    .tanggal-badge {
      background: #eef2fa;
      padding: 4px 12px;
      border-radius: 30px;
      font-size: 0.75rem;
      font-weight: 500;
      white-space: nowrap;
      display: inline-block;
      color: #2c6280;
    }
    .tanggal-badge i {
      margin-right: 4px;
      font-size: 0.7rem;
    }

    /* aksi tombol icon */
    .action-icons {
      display: flex;
      gap: 12px;
      flex-wrap: wrap;
    }
    .action-icon {
      color: #8a9bb0;
      font-size: 1.05rem;
      transition: 0.15s;
      cursor: default;
    }
    .action-icon:hover {
      color: #3f6b9e;
      transform: scale(1.05);
    }
    .action-icon.danger:hover {
      color: #dc4c4c;
    }
    .action-icon.warning:hover {
      color: #e68a2e;
    }

    /* icon kecil tambahan untuk illustrasi */
    .small-icon {
      width: 22px;
      display: inline-flex;
      justify-content: center;
    }

    /* catatan kaki (opsional) */
    .table-footer-note {
      margin-top: 18px;
      font-size: 0.75rem;
      color: #7c8ea0;
      text-align: right;
      border-top: 1px solid #e2e8f0;
      padding-top: 16px;
    }

    /* responsif tambahan */
    @media (max-width: 700px) {
      body {
        padding: 1rem;
      }
      .review-table th, .review-table td {
        padding: 0.9rem 0.8rem;
      }
    }
  </style>
</head>
<body>
<div class="dashboard-container">
  <div class="page-header">
    <h1>
      <i class="fas fa-book-open-reader"></i> 
      Ulasan Pembaca
    </h1>
    <div class="breadcrumb">
      <i class="fas fa-tachometer-alt"></i> Dashboard <i class="fas fa-chevron-right"></i> 
      <span style="color:#2c6e9e; font-weight:500;">Ulasan Pembaca</span>
    </div>
  </div>

  <div class="table-wrapper">
    <table class="review-table">
      <thead>
        <tr>
          <th>No</th>
          <th>Pembaca</th>
          <th>Buku</th>
          <th>Rating</th>
          <th>Ulasan</th>
          <th>Tanggal</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <!-- 1. Ema Julia - Bandung After Rain -->
        <tr>
          <td style="font-weight: 500;">1</td>
          <td>
            <div class="pembaca-nama">Ema Julia</div>
            <div class="pembaca-lokasi">
              <i class="fas fa-map-marker-alt"></i> Bandung
            </div>
          </td>
          <td>
            <div class="buku-info">
              <span class="buku-judul">After Rain - Rintik Sedu</span>
              <span class="buku-penulis"><i class="fas fa-feather-alt"></i> Rintik Sedu</span>
            </div>
          </td>
          <td>
            <div class="rating-stars">
              <i class="fas fa-star star-filled"></i>
              <i class="fas fa-star star-filled"></i>
              <i class="fas fa-star star-filled"></i>
              <i class="fas fa-star star-filled"></i>
              <i class="fas fa-star star-filled"></i>
              <span class="rating-number">5.0</span>
            </div>
          </td>
          <td>
            <div class="ulasan-teks">
              Novel ini menghadkan kesan romantis yang hebat dan menyentuh cita-cita litar Bandung yang indah. 
              Ceritanya ringan, malas, dan penuh niat tentang cita, harapan, dan perbincangan hati.
            </div>
          </td>
          <td><span class="tanggal-badge"><i class="far fa-calendar-alt"></i> 31 Mei 2026</span></td>
          <td>
            <div class="action-icons">
              <i class="fas fa-eye action-icon" title="Lihat detail"></i>
              <i class="fas fa-edit action-icon warning" title="Edit ulasan"></i>
              <i class="fas fa-trash-alt action-icon danger" title="Hapus"></i>
              <i class="fas fa-flag action-icon" title="Laporkan"></i>
            </div>
          </td>
        </tr>
        
        <!-- 2. Melan azzamine - Sophie Aulia -->
        <tr>
          <td style="font-weight: 500;">2</td>
          <td>
            <div class="pembaca-nama">Melan Azzamine</div>
            <div class="pembaca-lokasi">
              <i class="fas fa-map-marker-alt"></i> Jakarta
            </div>
          </td>
          <td>
            <div class="buku-info">
              <span class="buku-judul">Azzamine</span>
              <span class="buku-penulis"><i class="fas fa-pen-fancy"></i> Sophie Aulia</span>
            </div>
          </td>
          <td>
            <div class="rating-stars">
              <i class="fas fa-star star-filled"></i>
              <i class="fas fa-star star-filled"></i>
              <i class="fas fa-star star-filled"></i>
              <i class="fas fa-star star-filled"></i>
              <i class="fas fa-star star-filled"></i>
              <span class="rating-number">5.0</span>
            </div>
          </td>
          <td>
            <div class="ulasan-teks">
              Novel ini memerlukan kesan cerita yang maris, sederhana, dan penuh nilai kehidupan. 
              Alunnya ringan, nyaman dibaca, serta mengajarkan tentang kesabaran, kaburga, dan keikhlasan.
            </div>
          </td>
          <td><span class="tanggal-badge"><i class="far fa-calendar-alt"></i> 27 Mei 2026</span></td>
          <td>
            <div class="action-icons">
              <i class="fas fa-eye action-icon"></i>
              <i class="fas fa-edit action-icon warning"></i>
              <i class="fas fa-trash-alt action-icon danger"></i>
              <i class="fas fa-flag action-icon"></i>
            </div>
          </td>
        </tr>
        
        <!-- 3. Rizal Maulana - Laut bercerita / Leila S. Chudor -->
        <tr>
          <td style="font-weight: 500;">3</td>
          <td>
            <div class="pembaca-nama">Rizal Maulana</div>
            <div class="pembaca-lokasi">
              <i class="fas fa-map-marker-alt"></i> Surabaya
            </div>
          </td>
          <td>
            <div class="buku-info">
              <span class="buku-judul">Laut Bercerita</span>
              <span class="buku-penulis"><i class="fas fa-user-edit"></i> Leila S. Chudori</span>
            </div>
          </td>
          <td>
            <div class="rating-stars">
              <i class="fas fa-star star-filled"></i>
              <i class="fas fa-star star-filled"></i>
              <i class="fas fa-star star-filled"></i>
              <i class="fas fa-star star-filled"></i>
              <i class="fas fa-star star-filled"></i>
              <span class="rating-number">5.0</span>
            </div>
          </td>
          <td>
            <div class="ulasan-teks">
              Motivasi dalam setiap helaman. Perasaan sariwa dan akadensis yang disertakan dengan sangat menyenangkan.
              Selain satu novel bertulis yang pernah saya baca.
            </div>
          </td>
          <td><span class="tanggal-badge"><i class="far fa-calendar-alt"></i> 7 Mei 2026</span></td>
          <td>
            <div class="action-icons">
              <i class="fas fa-eye action-icon"></i>
              <i class="fas fa-edit action-icon warning"></i>
              <i class="fas fa-trash-alt action-icon danger"></i>
              <i class="fas fa-flag action-icon"></i>
            </div>
          </td>
        </tr>
        
        <!-- 4. Andi Pratama - Bumi / Tere Liye -->
        <tr>
          <td style="font-weight: 500;">4</td>
          <td>
            <div class="pembaca-nama">Andi Pratama</div>
            <div class="pembaca-lokasi">
              <i class="fas fa-map-marker-alt"></i> Makassar
            </div>
          </td>
          <td>
            <div class="buku-info">
              <span class="buku-judul">Bumi</span>
              <span class="buku-penulis"><i class="fas fa-feather-alt"></i> Tere Liye</span>
            </div>
          </td>
          <td>
            <div class="rating-stars">
              <i class="fas fa-star star-filled"></i>
              <i class="fas fa-star star-filled"></i>
              <i class="fas fa-star star-filled"></i>
              <i class="fas fa-star star-filled"></i>
              <i class="fas fa-star star-filled"></i>
              <span class="rating-number">5.0</span>
            </div>
          </td>
          <td>
            <div class="ulasan-teks">
              Buku yang luar biasa. Prancetnya berhasil menggambarkan perjuangan dan keberanian dengan bahasa yang sangat indah.
              Wajib dibaca semua orang Indonesia.
            </div>
          </td>
          <td><span class="tanggal-badge"><i class="far fa-calendar-alt"></i> 27 April 2026</span></td>
          <td>
            <div class="action-icons">
              <i class="fas fa-eye action-icon"></i>
              <i class="fas fa-edit action-icon warning"></i>
              <i class="fas fa-trash-alt action-icon danger"></i>
              <i class="fas fa-flag action-icon"></i>
            </div>
          </td>
        </tr>
        
        <!-- 5. Sari Dewi - Leo / ziggy -->
        <tr>
          <td style="font-weight: 500;">5</td>
          <td>
            <div class="pembaca-nama">Sari Dewi</div>
            <div class="pembaca-lokasi">
              <i class="fas fa-map-marker-alt"></i> Yogyakarta
            </div>
          </td>
          <td>
            <div class="buku-info">
              <span class="buku-judul">Leo</span>
              <span class="buku-penulis"><i class="fas fa-magic"></i> Ziggy</span>
            </div>
          </td>
          <td>
            <div class="rating-stars">
              <i class="fas fa-star star-filled"></i>
              <i class="fas fa-star star-filled"></i>
              <i class="fas fa-star star-filled"></i>
              <i class="fas fa-star star-filled"></i>
              <i class="fas fa-star star-filled"></i>
              <span class="rating-number">5.0</span>
            </div>
          </td>
          <td>
            <div class="ulasan-teks">
              Cerita yang sangat menarik. Khas tentang seorang anak-anak leluhur di sebuah kampung yang 
              menangani masalah yang sering terjadi di kota yang bersinar.
            </div>
          </td>
          <td><span class="tanggal-badge"><i class="far fa-calendar-alt"></i> 15 April 2026</span></td>
          <td>
            <div class="action-icons">
              <i class="fas fa-eye action-icon"></i>
              <i class="fas fa-edit action-icon warning"></i>
              <i class="fas fa-trash-alt action-icon danger"></i>
              <i class="fas fa-flag action-icon"></i>
            </div>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
  <div class="table-footer-note">
    <i class="fas fa-info-circle"></i> Menampilkan 5 ulasan terbaru · 
    <i class="fas fa-star" style="color:#f5b042;"></i> semua rating 5 bintang dari pembaca setia
  </div>
</div>
</body>
</html>