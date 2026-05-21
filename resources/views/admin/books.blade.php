<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Panel — Kelola Buku | LibraSpace</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
*{margin:0;padding:0;box-sizing:border-box}
:root{
  --dark:#1a1713;
  --gold:#c9a84c;
  --gold-dim:rgba(201,168,76,0.15);
  --cream:#e7ddb8;
  --cream2:#f5f0e8;
  --navy:#1e4a7a;
  --white:#fff;
  --text:#1a1713;
  --muted:#666;
  --border:rgba(201,168,76,0.4);
  --red:#c84b4b;
  --red-bg:#f9ecec;
  --green:#3a8a55;
  --green-bg:#eaf5ee;
  --orange:#c07020;
  --shadow:0 4px 16px rgba(0,0,0,0.08);
}
body{font-family:'DM Sans',sans-serif;background:var(--cream);color:var(--text)}
.container{max-width:1400px;margin:0 auto;padding:24px 28px}

/* header admin */
.admin-header{
  background:var(--dark);padding:14px 24px;border-radius:14px;
  display:flex;justify-content:space-between;align-items:center;
  margin-bottom:28px;flex-wrap:wrap;gap:12px;
}
.logo{display:flex;align-items:center;gap:10px}
.logo i{font-size:26px;color:var(--gold)}
.logo h1{font-family:'Playfair Display',serif;font-size:20px;color:white}
.btn-user-link{
  background:var(--gold-dim);border:1px solid var(--gold);color:var(--gold);
  padding:8px 18px;border-radius:40px;font-weight:600;cursor:pointer;
  text-decoration:none;display:inline-flex;align-items:center;gap:8px;
  transition:0.2s;
}
.btn-user-link:hover{background:var(--gold);color:var(--dark)}

/* stats */
.stats-row{display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin-bottom:28px}
.stat-box{background:white;border-radius:14px;padding:18px 20px;border:1px solid var(--border);display:flex;align-items:center;gap:14px}
.stat-ico{width:44px;height:44px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:20px}
.stat-ico.gold{background:rgba(201,168,76,0.12);color:var(--gold)}
.stat-ico.green{background:var(--green-bg);color:var(--green)}
.stat-ico.red{background:var(--red-bg);color:var(--red)}
.stat-ico.navy{background:rgba(30,74,122,0.1);color:var(--navy)}
.stat-num{font-family:'Playfair Display',serif;font-size:28px;font-weight:700}
.stat-lbl{font-size:12px;color:var(--muted);margin-top:2px}

/* toolbar */
.toolbar{display:flex;gap:12px;flex-wrap:wrap;margin-bottom:20px}
.tb-search{flex:2;min-width:220px;display:flex;gap:8px;background:white;border:1px solid var(--border);border-radius:40px;padding:10px 18px}
.tb-search input{flex:1;border:none;background:transparent;outline:none}
.tb-search i{color:var(--gold)}
.tb-sel{padding:8px 16px;border:1px solid var(--border);border-radius:40px;background:white;cursor:pointer}
.btn-add{background:var(--dark);color:var(--gold);border:2px solid var(--gold);border-radius:40px;padding:8px 20px;font-weight:600;cursor:pointer;display:flex;align-items:center;gap:8px;transition:0.2s}
.btn-add:hover{background:var(--gold);color:var(--dark)}

/* table */
.table-wrap{background:white;border-radius:20px;overflow-x:auto;border:1px solid var(--border)}
.data-table{width:100%;border-collapse:collapse;min-width:800px}
.data-table th{background:var(--dark);color:var(--gold);padding:14px 16px;font-size:12px;text-align:left}
.data-table td{padding:12px 16px;border-bottom:1px solid #f0ebe0;vertical-align:middle}
.tbl-cover{width:44px;height:60px;object-fit:cover;border-radius:6px}
.cat-badge{background:rgba(30,74,122,0.08);padding:3px 10px;border-radius:20px;font-size:12px}
.status-badge{padding:4px 10px;border-radius:20px;font-size:11px;font-weight:600}
.st-av{background:var(--green-bg);color:var(--green)}
.st-bw{background:var(--orange);color:white}
.st-lt{background:var(--red-bg);color:var(--red)}
.btn-act{width:32px;height:32px;border-radius:8px;border:none;cursor:pointer;margin:0 3px}
.btn-edit{background:#eef2ff;color:#2c4f8c}
.btn-edit:hover{background:#2c4f8c;color:white}
.btn-del{background:var(--red-bg);color:var(--red)}
.btn-del:hover{background:var(--red);color:white}
.empty-state{text-align:center;padding:50px;color:var(--muted)}
.pagination{display:flex;justify-content:flex-end;align-items:center;gap:8px;padding:16px 20px}
.pg-btn{width:34px;height:34px;border-radius:8px;border:1px solid var(--border);background:white;cursor:pointer}
.pg-btn.active{background:var(--dark);color:var(--gold);border-color:var(--dark)}

/* MODAL */
.modal-overlay{position:fixed;inset:0;background:rgba(0,0,0,0.6);display:flex;align-items:center;justify-content:center;z-index:300;opacity:0;pointer-events:none;transition:0.2s}
.modal-overlay.show{opacity:1;pointer-events:all}
.modal{background:white;border-radius:28px;width:600px;max-width:90vw;max-height:90vh;overflow-y:auto;padding:28px}
.modal-header{display:flex;justify-content:space-between;margin-bottom:20px}
.modal-header h2{font-family:'Playfair Display',serif;font-size:22px}
.form-grid{display:grid;grid-template-columns:1fr 1fr;gap:14px}
.field{display:flex;flex-direction:column;gap:5px}
.field.span2{grid-column:1/-1}
.field label{font-size:12px;font-weight:600}
.field input,.field select,.field textarea{padding:10px 12px;border:1.5px solid #ddd;border-radius:10px;font-family:inherit}
.cover-zone{border:2px dashed #ccc;border-radius:16px;padding:20px;text-align:center;cursor:pointer}
.cover-preview{max-height:160px;margin-top:10px;display:none;object-fit:contain}
.modal-actions{display:flex;justify-content:flex-end;gap:12px;margin-top:20px}
.btn-cancel{padding:10px 20px;border:1px solid #ddd;border-radius:40px;background:white}
.btn-save{padding:10px 24px;background:var(--dark);color:var(--gold);border:1px solid var(--gold);border-radius:40px;font-weight:600;cursor:pointer}

.toast{position:fixed;bottom:24px;right:24px;background:var(--dark);color:white;padding:12px 20px;border-radius:40px;display:flex;gap:10px;z-index:999;transform:translateY(100px);transition:0.3s}
.toast.show{transform:translateY(0)}
</style>
</head>
<body>
<div class="container">
  <div class="admin-header">
    <div class="logo"><i class="fa-solid fa-book-open-reader"></i><h1>LibraSpace <span style="font-size:12px">Admin Panel</span></h1></div>
    <a href="user.html" class="btn-user-link"><i class="fa-solid fa-arrow-left"></i> Kembali ke Katalog User</a>
  </div>

  <div class="stats-row">
    <div class="stat-box"><div class="stat-ico gold"><i class="fa-solid fa-books"></i></div><div><div class="stat-num" id="totalBooks">0</div><div class="stat-lbl">Total Buku</div></div></div>
    <div class="stat-box"><div class="stat-ico green"><i class="fa-solid fa-check-circle"></i></div><div><div class="stat-num" id="availBooks">0</div><div class="stat-lbl">Tersedia</div></div></div>
    <div class="stat-box"><div class="stat-ico red"><i class="fa-solid fa-hand-holding"></i></div><div><div class="stat-num" id="borrowedBooks">0</div><div class="stat-lbl">Dipinjam</div></div></div>
    <div class="stat-box"><div class="stat-ico navy"><i class="fa-solid fa-layer-group"></i></div><div><div class="stat-num" id="totalCats">0</div><div class="stat-lbl">Kategori</div></div></div>
  </div>

  <div class="toolbar">
    <div class="tb-search"><i class="fa-solid fa-magnifying-glass"></i><input type="text" id="searchAdmin" placeholder="Cari judul, pengarang, ISBN..." oninput="filterAndRender()"></div>
    <select class="tb-sel" id="filterCat" onchange="filterAndRender()"><option value="">Semua Kategori</option></select>
    <select class="tb-sel" id="filterStatus" onchange="filterAndRender()"><option value="">Semua Status</option><option value="Tersedia">Tersedia</option><option value="Dipinjam">Dipinjam</option><option value="Terbatas">Terbatas</option></select>
    <button class="btn-add" onclick="openBookModal()"><i class="fa-solid fa-plus"></i> Tambah Buku</button>
  </div>

  <div class="table-wrap">
    <table class="data-table"><thead><tr><th>Cover</th><th>Judul</th><th>Pengarang</th><th>Kategori</th><th>Tahun</th><th>Stok</th><th>Status</th><th>Aksi</th></tr></thead><tbody id="adminTableBody"></tbody></table>
    <div id="emptyTable" class="empty-state" style="display:none"><i class="fa-solid fa-folder-open"></i><p>Tidak ada buku ditemukan</p></div>
    <div class="pagination" id="pagination"></div>
  </div>
</div>

<div id="bookModal" class="modal-overlay"><div class="modal"><div class="modal-header"><h2 id="modalTitle">Tambah Buku</h2><button class="btn-cancel" onclick="closeModal()"><i class="fa-solid fa-xmark"></i></button></div>
<div class="form-grid"><div class="field span2"><label>Cover Buku</label><div class="cover-zone" id="coverZone" onclick="document.getElementById('coverFile').click()" ondragover="event.preventDefault();this.classList.add('drag')" ondragleave="this.classList.remove('drag')" ondrop="dropCover(event)"><i class="fa-solid fa-cloud-arrow-up"></i><p>Klik atau seret gambar</p><img id="coverPreview" class="cover-preview"></div><input type="file" id="coverFile" accept="image/*" style="display:none" onchange="handleCoverFile(event)"></div>
<div class="field"><label>Judul *</label><input type="text" id="bookTitle"></div><div class="field"><label>Pengarang *</label><input type="text" id="bookAuthor"></div>
<div class="field"><label>Kategori</label><select id="bookCat"><option value="Fiksi">Fiksi</option><option value="Non-Fiksi">Non-Fiksi</option><option value="Sains">Sains</option><option value="Teknologi">Teknologi</option><option value="Sejarah">Sejarah</option><option value="Bisnis">Bisnis</option><option value="Sastra">Sastra</option><option value="Psikologi">Psikologi</option><option value="Filsafat">Filsafat</option></select></div>
<div class="field"><label>Tahun</label><input type="number" id="bookYear"></div><div class="field"><label>Penerbit</label><input type="text" id="bookPublisher"></div><div class="field"><label>ISBN</label><input type="text" id="bookIsbn"></div>
<div class="field"><label>Stok</label><input type="number" id="bookStock" value="1" min="0"></div><div class="field"><label>Status</label><select id="bookStatus"><option value="Tersedia">Tersedia</option><option value="Dipinjam">Dipinjam</option><option value="Terbatas">Terbatas</option></select></div>
<div class="field span2"><label>Deskripsi</label><textarea id="bookDesc" rows="3"></textarea></div></div>
<div class="modal-actions"><button class="btn-cancel" onclick="closeModal()">Batal</button><button class="btn-save" onclick="saveBook()">Simpan</button></div></div></div>

<div class="toast" id="toast"><i class="fa-regular fa-circle-check"></i> <span id="toastMsg"></span></div>

<script>
// ---------- DATA DEFAULT ----------
const defaultBooks = [
  {id:1,title:'Bumi Manusia',author:'Pramoedya Ananta Toer',cat:'Sastra',year:1980,pub:'Hasta Mitra',isbn:'978-979-428-500-2',stock:3,status:'Tersedia',cover:null,desc:'Novel pertama Tetralogi Pulau Buru.'},
  {id:2,title:'Laskar Pelangi',author:'Andrea Hirata',cat:'Fiksi',year:2005,pub:'Bentang Pustaka',isbn:'979-3062-79-7',stock:5,status:'Tersedia',cover:null,desc:'Kisah inspiratif 10 anak Belitung.'},
  {id:3,title:'Atomic Habits',author:'James Clear',cat:'Psikologi',year:2018,pub:'Avery',isbn:'978-0-7352-1120-7',stock:2,status:'Terbatas',cover:null,desc:'Perubahan kecil dampak besar.'},
  {id:4,title:'Sapiens',author:'Yuval Noah Harari',cat:'Sejarah',year:2011,pub:'Harvill Secker',isbn:'978-0-06-231610-4',stock:1,status:'Tersedia',cover:null,desc:'Riwayat umat manusia.'},
  {id:5,title:'The Pragmatic Programmer',author:'Andrew Hunt',cat:'Teknologi',year:2019,pub:'Addison-Wesley',isbn:'978-0135957059',stock:4,status:'Tersedia',cover:null,desc:'Tips programming.'},
  {id:6,title:'Rich Dad Poor Dad',author:'Robert Kiyosaki',cat:'Bisnis',year:1997,pub:'Warner',isbn:'978-0446677455',stock:0,status:'Dipinjam',cover:null,desc:'Investasi dan finansial.'},
  {id:7,title:'Filosofi Teras',author:'Henry Manampiring',cat:'Filsafat',year:2019,pub:'Kompas',isbn:'978-602-412-811-5',stock:4,status:'Tersedia',cover:null,desc:'Stoa untuk kehidupan modern.'}
];

let books = [];
let filteredBooks = [];
let currentPage = 1, rowsPerPage = 6;
let editId = null;
let currentCover = null;

function loadData() {
  const stored = localStorage.getItem('perpustakaan_buku');
  if(stored) books = JSON.parse(stored);
  else books = JSON.parse(JSON.stringify(defaultBooks));
  if(books.length===0) books = JSON.parse(JSON.stringify(defaultBooks));
  updateStatsAndFilters();
  filterAndRender();
}
function saveToLocal() { localStorage.setItem('perpustakaan_buku', JSON.stringify(books)); }

function updateStatsAndFilters() {
  document.getElementById('totalBooks').innerText = books.length;
  document.getElementById('availBooks').innerText = books.filter(b=>b.status==='Tersedia').length;
  document.getElementById('borrowedBooks').innerText = books.filter(b=>b.status==='Dipinjam').length;
  let cats = [...new Set(books.map(b=>b.cat))].sort();
  let selCat = document.getElementById('filterCat');
  let curVal = selCat.value;
  selCat.innerHTML = '<option value="">Semua Kategori</option>' + cats.map(c=>`<option value="${c}" ${c===curVal?'selected':''}>${c}</option>`).join('');
}
function filterAndRender() {
  let q = document.getElementById('searchAdmin').value.toLowerCase();
  let cat = document.getElementById('filterCat').value;
  let st = document.getElementById('filterStatus').value;
  filteredBooks = books.filter(b =>
    (!q || b.title.toLowerCase().includes(q) || b.author.toLowerCase().includes(q) || (b.isbn||'').toLowerCase().includes(q)) &&
    (!cat || b.cat===cat) && (!st || b.status===st)
  );
  currentPage = 1;
  renderTable();
}
function renderTable() {
  let tbody = document.getElementById('adminTableBody');
  let emptyDiv = document.getElementById('emptyTable');
  let start = (currentPage-1)*rowsPerPage;
  let pageData = filteredBooks.slice(start, start+rowsPerPage);
  if(pageData.length===0) { tbody.innerHTML=''; emptyDiv.style.display='block'; document.getElementById('pagination').innerHTML=''; return; }
  emptyDiv.style.display='none';
  tbody.innerHTML = pageData.map(b=>`<tr>
    <td>${b.cover?`<img src="${b.cover}" class="tbl-cover">`:'<div style="width:44px;height:60px;background:#e8e0d0;border-radius:6px;display:flex;align-items:center;justify-content:center"><i class="fa-regular fa-image"></i></div>'}</td>
    <td><strong>${escapeHtml(b.title)}</strong><br><span style="font-size:11px;color:#777">${b.isbn||''}</span></td>
    <td>${escapeHtml(b.author)}</td>
    <td><span class="cat-badge">${escapeHtml(b.cat)}</span></td>
    <td>${b.year||'-'}</td>
    <td>${b.stock}</td>
    <td><span class="status-badge ${b.status==='Tersedia'?'st-av':b.status==='Dipinjam'?'st-bw':'st-lt'}">${b.status}</span></td>
    <td><button class="btn-act btn-edit" onclick="editBook(${b.id})"><i class="fa-regular fa-pen-to-square"></i></button>
        <button class="btn-act btn-del" onclick="deleteBook(${b.id})"><i class="fa-regular fa-trash-can"></i></button></td>
  </table>`).join('');
  let totalPages = Math.ceil(filteredBooks.length/rowsPerPage);
  let pagDiv = document.getElementById('pagination');
  if(totalPages<=1) { pagDiv.innerHTML=''; return; }
  let html = `<div class="pg-info">${filteredBooks.length} buku</div>`;
  for(let i=1;i<=totalPages;i++) html+=`<button class="pg-btn ${i===currentPage?'active':''}" onclick="goPage(${i})">${i}</button>`;
  pagDiv.innerHTML = html;
}
function goPage(p){ currentPage=p; renderTable(); }

// CRUD
function openBookModal(id=null){
  editId=id;
  if(id){
    let b=books.find(x=>x.id===id);
    if(!b) return;
    document.getElementById('modalTitle').innerText='Edit Buku';
    document.getElementById('bookTitle').value=b.title;
    document.getElementById('bookAuthor').value=b.author;
    document.getElementById('bookCat').value=b.cat;
    document.getElementById('bookYear').value=b.year||'';
    document.getElementById('bookPublisher').value=b.pub||'';
    document.getElementById('bookIsbn').value=b.isbn||'';
    document.getElementById('bookStock').value=b.stock;
    document.getElementById('bookStatus').value=b.status;
    document.getElementById('bookDesc').value=b.desc||'';
    currentCover=b.cover;
    if(b.cover){ document.getElementById('coverPreview').src=b.cover; document.getElementById('coverPreview').style.display='block'; }
    else resetCover();
  } else {
    document.getElementById('modalTitle').innerText='Tambah Buku Baru';
    document.getElementById('bookTitle').value=''; document.getElementById('bookAuthor').value='';
    document.getElementById('bookCat').value='Fiksi'; document.getElementById('bookYear').value='';
    document.getElementById('bookPublisher').value=''; document.getElementById('bookIsbn').value='';
    document.getElementById('bookStock').value=1; document.getElementById('bookStatus').value='Tersedia';
    document.getElementById('bookDesc').value=''; currentCover=null; resetCover();
  }
  document.getElementById('bookModal').classList.add('show');
}
function resetCover(){ let p=document.getElementById('coverPreview'); p.style.display='none'; p.src=''; }
function handleCoverFile(e){ let f=e.target.files[0]; if(f) readCover(f); }
function dropCover(e){ e.preventDefault(); let f=e.dataTransfer.files[0]; if(f && f.type.startsWith('image/')) readCover(f); }
function readCover(file){ let r=new FileReader(); r.onload=ev=>{ currentCover=ev.target.result; let prev=document.getElementById('coverPreview'); prev.src=currentCover; prev.style.display='block'; }; r.readAsDataURL(file); }
function saveBook(){
  let title=document.getElementById('bookTitle').value.trim();
  let author=document.getElementById('bookAuthor').value.trim();
  if(!title||!author){ showToast('Judul & pengarang wajib diisi','error'); return; }
  let data={
    title, author,
    cat: document.getElementById('bookCat').value,
    year: parseInt(document.getElementById('bookYear').value)||null,
    pub: document.getElementById('bookPublisher').value.trim(),
    isbn: document.getElementById('bookIsbn').value.trim(),
    stock: parseInt(document.getElementById('bookStock').value)||0,
    status: document.getElementById('bookStatus').value,
    desc: document.getElementById('bookDesc').value.trim(),
    cover: currentCover
  };
  if(editId){
    let idx=books.findIndex(b=>b.id===editId);
    books[idx]={...books[idx],...data};
    showToast('Buku diperbarui');
  } else {
    let newId=Math.max(...books.map(b=>b.id),0)+1;
    books.push({id:newId,...data});
    showToast('Buku ditambahkan');
  }
  saveToLocal();
  closeModal();
  updateStatsAndFilters();
  filterAndRender();
}
function deleteBook(id){
  if(confirm('Hapus buku ini permanen?')){
    books=books.filter(b=>b.id!==id);
    saveToLocal();
    updateStatsAndFilters();
    filterAndRender();
    showToast('Buku dihapus');
  }
}
function closeModal(){ document.getElementById('bookModal').classList.remove('show'); editId=null; currentCover=null; }
function showToast(msg,type='success'){
  let t=document.getElementById('toast'); t.classList.add('show'); document.getElementById('toastMsg').innerText=msg;
  setTimeout(()=>t.classList.remove('show'),2500);
}
function escapeHtml(s){ return s?String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;'):''; }
document.querySelectorAll('.modal-overlay').forEach(o=>o.addEventListener('click',function(e){if(e.target===this) closeModal();}));
loadData();
</script>
</body>
</html>