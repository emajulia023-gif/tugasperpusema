<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>LibraSpace — Katalog Buku Digital</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
:root {
  --cream: #FAF7F2;
  --cream2: #F2EDE4;
  --brown-light: #E8DDD0;
  --brown: #C4A882;
  --brown-dark: #8B6E4E;
  --brown-deep: #5C4A35;
  --text: #2C2416;
  --text-muted: #7A6A58;
  --white: #FFFFFF;
  --accent: #D4854A;
  --green: #4A7C59;
  --green-light: #E8F2EC;
  --red: #C84B4B;
  --red-light: #F9ECEC;
  --shadow-lg: 0 8px 40px rgba(92,74,53,0.18);
}
*{margin:0;padding:0;box-sizing:border-box}
body{font-family:'DM Sans',sans-serif;background:#e7ddb8;color:var(--text)}
.catalog-container{max-width:1400px;margin:0 auto;padding:30px 32px}

/* header + admin button */
.catalog-header{display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:16px;margin-bottom:28px}
.logo-area{display:flex;align-items:center;gap:12px}
.logo-icon{font-size:32px;color:var(--brown-deep)}
.logo-text h1{font-family:'Playfair Display',serif;font-size:28px;font-weight:700;color:var(--brown-deep)}
.logo-text p{font-size:12px;color:var(--text-muted)}
.btn-admin{background:var(--brown-deep);color:white;border:none;padding:8px 18px;border-radius:40px;font-weight:600;cursor:pointer;text-decoration:none;display:inline-flex;align-items:center;gap:8px;transition:0.2s}
.btn-admin:hover{background:var(--accent)}

.cat-banner{background:#1e4a7a;color:#fff;padding:26px 30px;border-radius:14px;margin-bottom:28px;display:flex;justify-content:space-between;align-items:center}
.cat-banner h3{font-family:'Playfair Display',serif;font-size:24px;margin-bottom:8px}
.cat-banner-icon{font-size:64px;color:rgba(255,255,255,0.15)}

.cat-filters{display:flex;gap:12px;flex-wrap:wrap;margin-bottom:28px;background:rgba(255,255,255,0.5);padding:8px 12px;border-radius:60px}
.cat-filter-search{flex:2;min-width:220px;display:flex;gap:8px;background:#fff;border:1px solid #c9a84c;border-radius:40px;padding:10px 18px}
.cat-filter-search input{flex:1;border:none;background:transparent;outline:none}
.cat-filter-sel{padding:10px 18px;border:1px solid #c9a84c;border-radius:40px;background:#fff;cursor:pointer}

.cat-grid{display:flex;flex-wrap:wrap;gap:24px}
.bk-card{width:210px;background:#1e4a7a;border-radius:16px;overflow:hidden;color:#fff;cursor:pointer;transition:0.25s}
.bk-card:hover{transform:translateY(-6px)}
.bk-cover{height:280px;background:#16395d;display:flex;align-items:center;justify-content:center}
.bk-cover img{width:100%;height:100%;object-fit:cover}
.bk-cover-ph i{font-size:52px;color:rgba(255,255,255,0.3)}
.bk-info{padding:14px}
.bk-info h5{font-size:15px;margin-bottom:4px}
.bk-author{font-size:12px;color:#c8d8ea}
.bk-rating{font-size:12px;color:#f5c842;margin:4px 0}
.bk-status{font-size:11px;font-weight:600;padding:4px 10px;border-radius:20px;display:inline-block}
.bk-status.av{background:rgba(80,200,120,0.2);color:#7FD693}
.bk-status.bw{background:rgba(255,180,50,0.2);color:#f5c842}
.bk-status.lt{background:rgba(255,100,100,0.2);color:#f88}
.btn-pinjam{background:#e7ddb8;color:#1a1713;border:none;border-radius:40px;padding:8px;margin-top:12px;width:100%;font-weight:bold;cursor:pointer}
.btn-pinjam:disabled{opacity:0.5;cursor:not-allowed}

.empty-state{text-align:center;padding:60px;background:rgba(255,255,255,0.6);border-radius:28px;margin-top:30px;width:100%}
.empty-state i{font-size:70px;color:#c8b89a}

.modal-overlay{position:fixed;inset:0;background:rgba(44,36,22,0.75);display:flex;align-items:center;justify-content:center;z-index:200;opacity:0;pointer-events:none;transition:0.2s}
.modal-overlay.show{opacity:1;pointer-events:all}
.modal{background:white;border-radius:28px;width:620px;max-width:90vw;max-height:90vh;overflow-y:auto;padding:28px}
.modal-header{display:flex;justify-content:space-between;margin-bottom:20px}
.modal-title{font-family:'Playfair Display',serif;font-size:26px}
.book-detail-grid{display:grid;grid-template-columns:170px 1fr;gap:24px}
.book-detail-cover{width:100%;border-radius:14px}
.book-meta-list{margin:18px 0}
.meta-row{display:flex;gap:12px;font-size:14px;margin-bottom:8px}
.meta-key{color:var(--text-muted);min-width:90px}
.btn-borrow{width:100%;padding:13px;background:var(--brown-deep);color:white;border:none;border-radius:40px;margin-top:20px;cursor:pointer}
</style>
</head>
<body>

<div class="catalog-container">
  <div class="catalog-header">
    <div class="logo-area"><i class="fa-solid fa-book-open-reader logo-icon"></i><div class="logo-text"><h1>LibraSpace</h1><p>Katalog Buku Digital</p></div></div>
    <a href="admin.html" class="btn-admin"><i class="fa-solid fa-gear"></i> Admin Panel</a>
  </div>

  <div class="cat-banner"><div><h3>Berkah Membaca,<br>Cerita yang Menginspirasi</h3><p>Koleksi terbaik dari berbagai genre</p></div><i class="fa-solid fa-book-open cat-banner-icon"></i></div>

  <div class="cat-filters">
    <div class="cat-filter-search"><i class="fa-solid fa-magnifying-glass"></i><input type="text" id="userSearch" placeholder="Cari judul, pengarang..." oninput="filterCatalog()"></div>
    <select class="cat-filter-sel" id="userGenre" onchange="filterCatalog()"><option value="">📚 Semua Kategori</option></select>
    <select class="cat-filter-sel" id="userStatus" onchange="filterCatalog()"><option value="">📖 Semua Status</option><option value="Tersedia">Tersedia</option><option value="Dipinjam">Dipinjam</option><option value="Terbatas">Terbatas</option></select>
  </div>

  <div class="cat-grid" id="catalogGrid"></div>
  <div id="emptyState" class="empty-state" style="display:none"><i class="fa-solid fa-book-open"></i><h3>Buku tidak ditemukan</h3><p>Coba kata kunci lain</p></div>
</div>

<div id="detailModal" class="modal-overlay"><div class="modal"><div class="modal-header"><div class="modal-title">Detail Buku</div><button class="btn-cancel" onclick="closeModal()"><i class="fa-solid fa-xmark"></i></button></div><div id="detailContent"></div></div></div>

<script>
let books = [];

function loadBooks(){
  const stored = localStorage.getItem('perpustakaan_buku');
  if(stored) books = JSON.parse(stored);
  else { 
    // fallback data default
    books = [
      {id:1,title:'Bumi Manusia',author:'Pramoedya Ananta Toer',cat:'Sastra',year:1980,pub:'Hasta Mitra',isbn:'978-979-428-500-2',stock:3,status:'Tersedia',cover:null,desc:'Novel pertama Tetralogi Pulau Buru.'},
      {id:2,title:'Laskar Pelangi',author:'Andrea Hirata',cat:'Fiksi',year:2005,pub:'Bentang Pustaka',isbn:'979-3062-79-7',stock:5,status:'Tersedia',cover:null,desc:'Kisah inspiratif 10 anak Belitung.'}
    ];
    localStorage.setItem('perpustakaan_buku', JSON.stringify(books));
  }
  populateGenreFilter();
  filterCatalog();
}
function populateGenreFilter(){
  let cats = [...new Set(books.map(b=>b.cat))].sort();
  let sel = document.getElementById('userGenre');
  sel.innerHTML = '<option value="">📚 Semua Kategori</option>' + cats.map(c=>`<option value="${c}">${c}</option>`).join('');
}
function filterCatalog(){
  let q = document.getElementById('userSearch').value.toLowerCase();
  let genre = document.getElementById('userGenre').value;
  let status = document.getElementById('userStatus').value;
  let filtered = books.filter(b=> (!q || b.title.toLowerCase().includes(q) || b.author.toLowerCase().includes(q)) && (!genre || b.cat===genre) && (!status || b.status===status) );
  renderGrid(filtered);
}
function renderGrid(list){
  let grid = document.getElementById('catalogGrid');
  let emptyDiv = document.getElementById('emptyState');
  if(!list.length){ grid.innerHTML=''; emptyDiv.style.display='block'; return; }
  emptyDiv.style.display='none';
  grid.innerHTML = list.map(b=>{
    let statusClass = b.status==='Tersedia'?'av':b.status==='Dipinjam'?'bw':'lt';
    let avail = b.status==='Tersedia' && b.stock>0;
    return `<div class="bk-card" onclick="showDetail(${b.id})">
      <div class="bk-cover">${b.cover?`<img src="${b.cover}">`:`<div class="bk-cover-ph"><i class="fa-solid fa-book-open"></i></div>`}</div>
      <div class="bk-info"><h5>${escapeHtml(b.title)}</h5><div class="bk-author">${escapeHtml(b.author)}</div><div class="bk-rating"><i class="fa-regular fa-star"></i> 4.5</div>
      <span class="bk-status ${statusClass}">${b.status}</span>
      <button class="btn-pinjam" ${!avail?'disabled':''} onclick="event.stopPropagation();goToPinjam(${b.id})">${avail?'📥 Pinjam':'Tidak Tersedia'}</button></div>
    </div>`;
  }).join('');
}
function goToPinjam(bookId){
  window.location.href = `pinjam.html?id=${bookId}`;
}
function showDetail(id){
  let b = books.find(x=>x.id===id);
  if(!b) return;
  let statusClass = b.status==='Tersedia'?'av':b.status==='Dipinjam'?'bw':'lt';
  let avail = b.status==='Tersedia' && b.stock>0;
  document.getElementById('detailContent').innerHTML = `
    <div class="book-detail-grid">
      <div>${b.cover?`<img src="${b.cover}" class="book-detail-cover">`:`<div class="bk-cover-ph"><i class="fa-solid fa-book-open"></i></div>`}</div>
      <div><h2 style="font-size:24px">${escapeHtml(b.title)}</h2><p style="margin-bottom:12px">${escapeHtml(b.author)}</p>
      <div><span class="bk-status ${statusClass}">${b.status}</span> <span class="cat-badge" style="background:#eef;padding:4px 12px;border-radius:40px">${escapeHtml(b.cat)}</span></div>
      <div class="book-meta-list"><div class="meta-row"><span class="meta-key">Tahun</span><span>${b.year||'-'}</span></div><div class="meta-row"><span class="meta-key">Penerbit</span><span>${escapeHtml(b.pub||'-')}</span></div><div class="meta-row"><span class="meta-key">ISBN</span><span>${b.isbn||'-'}</span></div><div class="meta-row"><span class="meta-key">Stok</span><span>${b.stock}</span></div></div>
      <div class="book-desc" style="background:#f9f6ef;padding:12px;border-radius:14px">${b.desc||'Tidak ada sinopsis'}</div>
      <button class="btn-borrow" ${!avail?'disabled style="opacity:0.6"':''} onclick="goToPinjam(${b.id})"><i class="fa-solid fa-hand-holding-heart"></i> ${avail?'Ajukan Peminjaman':'Stok Habis'}</button></div>
    </div>`;
  openModal();
}
function openModal(){ document.getElementById('detailModal').classList.add('show'); }
function closeModal(){ document.getElementById('detailModal').classList.remove('show'); }
function escapeHtml(s){ return s?String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;'):''; }
document.querySelectorAll('.modal-overlay').forEach(o=>o.addEventListener('click',function(e){if(e.target===this) closeModal();}));
window.addEventListener('storage', function(e) { if(e.key==='perpustakaan_buku') { loadBooks(); } });
loadBooks();
</script>
</body>
</html>