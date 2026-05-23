@extends('layouts.app')

@section('title', 'Laporan Buku - Perpustakaan Online')

@section('content')

@php
    $total    = $books->count();
    $tersedia = $books->filter(fn($b) => $b->stock >= 5)->count();
    $terbatas = $books->filter(fn($b) => $b->stock > 0 && $b->stock < 5)->count();
    $habis    = $books->where('stock', 0)->count();
    $maxStock = $books->max('stock') ?: 1;

    $spineColors = ['#1D9E75','#378ADD','#BA7517','#E24B4A','#7F77DD','#D4537E'];

    $catColors = [
        'Filsafat'          => ['bg' => '#EEEDFE', 'text' => '#3C3489'],
        'Pengembangan Diri' => ['bg' => '#E6F1FB', 'text' => '#0C447C'],
        'Sejarah'           => ['bg' => '#F1EFE8', 'text' => '#444441'],
        'Fiksi'             => ['bg' => '#FBEAF0', 'text' => '#72243E'],
        'Sastra'            => ['bg' => '#E1F5EE', 'text' => '#085041'],
        'Keuangan'          => ['bg' => '#EAF3DE', 'text' => '#27500A'],
        'Romansa'           => ['bg' => '#FBEAF0', 'text' => '#4B1528'],
        'Memoar'            => ['bg' => '#FAEEDA', 'text' => '#412402'],
    ];

    $coverColors = [
        ['bg' => '#EAF3DE', 'text' => '#27500A'],
        ['bg' => '#E6F1FB', 'text' => '#0C447C'],
        ['bg' => '#FAEEDA', 'text' => '#633806'],
        ['bg' => '#FCEBEB', 'text' => '#791F1F'],
        ['bg' => '#EEEDFE', 'text' => '#3C3489'],
        ['bg' => '#E1F5EE', 'text' => '#085041'],
    ];
@endphp

<style>
@import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600&family=Outfit:wght@300;400;500;600&display=swap');

* { box-sizing: border-box; }

.lb-root { font-family: 'Outfit', sans-serif; padding: 1.5rem 1rem; }

/* ── Hero ── */
.lb-hero {
    background: #07243E;
    border-radius: 20px;
    padding: 2.25rem 2rem 0;
    margin-bottom: 1.5rem;
    overflow: hidden;
    position: relative;
}
.lb-hero-stripe {
    position: absolute; inset: 0; pointer-events: none;
    background: repeating-linear-gradient(
        -55deg, transparent, transparent 28px,
        rgba(255,255,255,0.025) 28px, rgba(255,255,255,0.025) 29px
    );
}
.lb-hero-inner { position: relative; }
.lb-hero-nav {
    display: flex; justify-content: space-between;
    align-items: center; margin-bottom: 2rem;
}
.lb-tag {
    display: inline-flex; align-items: center; gap: 6px;
    background: rgba(255,255,255,0.08);
    border: 0.5px solid rgba(255,255,255,0.15);
    border-radius: 99px; padding: 5px 12px;
    font-size: 11px; font-weight: 500;
    letter-spacing: 0.06em; color: rgba(255,255,255,0.6);
}
.lb-tag-dot { width: 6px; height: 6px; border-radius: 50%; background: #4ADE80; display: inline-block; }
.lb-back {
    display: inline-flex; align-items: center; gap: 5px;
    background: rgba(255,255,255,0.08);
    border: 0.5px solid rgba(255,255,255,0.15);
    border-radius: 8px; padding: 7px 14px;
    font-size: 12px; font-weight: 500; color: rgba(255,255,255,0.75);
    text-decoration: none; transition: background 0.2s;
}
.lb-back:hover { background: rgba(255,255,255,0.14); }
.lb-heading {
    font-family: 'Playfair Display', serif;
    font-size: 38px; font-weight: 600;
    color: #fff; line-height: 1.15;
    margin-bottom: 6px; letter-spacing: -0.01em;
}
.lb-heading em { color: #5BC4A2; font-style: italic; }
.lb-desc {
    font-size: 13px; color: rgba(255,255,255,0.45);
    font-weight: 300; margin-bottom: 2rem;
}
.lb-stats {
    display: grid; grid-template-columns: repeat(4, 1fr);
    border-top: 0.5px solid rgba(255,255,255,0.08);
    margin: 0 -2rem;
}
.lb-stat {
    padding: 1.25rem 1.5rem;
    border-right: 0.5px solid rgba(255,255,255,0.08);
    position: relative;
}
.lb-stat:last-child { border-right: none; }
.lb-stat-accent {
    position: absolute; top: 0; left: 0; right: 0;
    height: 2px; border-radius: 0;
}
.lb-stat-label {
    font-size: 10px; letter-spacing: 0.1em; text-transform: uppercase;
    color: rgba(255,255,255,0.3); font-weight: 500; margin-bottom: 8px;
}
.lb-stat-val {
    font-family: 'Playfair Display', serif;
    font-size: 32px; font-weight: 500;
    line-height: 1; margin-bottom: 4px;
}
.lb-stat-sub { font-size: 11px; color: rgba(255,255,255,0.25); font-weight: 300; }

/* ── Panel / Card ── */
.lb-panel {
    background: #fff;
    border: 0.5px solid #e8e8e8;
    border-radius: 16px; overflow: hidden;
    margin-bottom: 1rem;
}
.lb-panel-head {
    display: flex; align-items: center; justify-content: space-between;
    padding: 1rem 1.5rem;
    border-bottom: 0.5px solid #f0f0f0;
    flex-wrap: wrap; gap: 10px;
}
.lb-panel-title {
    font-size: 14px; font-weight: 600; color: #1a1a1a;
    display: flex; align-items: center; gap: 10px;
}
.lb-title-icon {
    width: 28px; height: 28px; border-radius: 7px;
    background: #07243E; display: flex;
    align-items: center; justify-content: center; flex-shrink: 0;
}

/* ── Filters ── */
.lb-filters { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
.lb-chip {
    font-size: 11px; font-weight: 500;
    padding: 4px 12px; border-radius: 99px; cursor: pointer;
    border: 0.5px solid #e0e0e0; color: #666; background: transparent;
    transition: all 0.15s; white-space: nowrap;
}
.lb-chip:hover { background: #f5f5f5; }
.lb-chip.active { background: #07243E; color: #fff; border-color: #07243E; }

/* ── Table ── */
.lb-table { width: 100%; border-collapse: collapse; table-layout: fixed; }
.lb-table thead tr { background: #fafafa; }
.lb-table th {
    padding: 10px 1.25rem;
    font-size: 10px; font-weight: 600;
    letter-spacing: 0.1em; text-transform: uppercase;
    color: #aaa; text-align: left;
    border-bottom: 0.5px solid #f0f0f0;
}
.lb-table th.text-right { text-align: right; }
.lb-table td {
    border-bottom: 0.5px solid #f5f5f5;
    vertical-align: middle; padding: 0;
}
.lb-table tr:last-child td { border-bottom: none; }
.lb-table tbody tr:hover { background: #fafafa; }
.lb-td-inner { padding: 13px 1.25rem; display: flex; align-items: center; }

.lb-spine {
    width: 5px; flex-shrink: 0; align-self: stretch;
    border-radius: 2px 0 0 2px; margin-right: 12px;
    min-height: 46px;
}
.lb-cover {
    width: 34px; height: 46px; border-radius: 3px;
    display: flex; align-items: center; justify-content: center;
    font-size: 11px; font-weight: 600; flex-shrink: 0;
    margin-right: 12px; letter-spacing: -0.02em;
}
.lb-book-title { font-size: 13px; font-weight: 500; color: #1a1a1a; line-height: 1.3; }
.lb-book-author { font-size: 11px; color: #aaa; margin-top: 2px; font-weight: 300; }

.lb-cat {
    display: inline-block; font-size: 11px; font-weight: 500;
    padding: 3px 10px; border-radius: 5px;
}

.lb-stock-wrap { display: flex; align-items: center; justify-content: flex-end; gap: 10px; }
.lb-stock-track { width: 52px; height: 3px; border-radius: 99px; background: #eee; overflow: hidden; }
.lb-stock-fill  { height: 100%; border-radius: 99px; }
.lb-stock-num   { font-size: 14px; font-weight: 600; min-width: 20px; text-align: right; }

.lb-badge {
    display: inline-flex; align-items: center; gap: 5px;
    font-size: 11px; font-weight: 500; padding: 4px 10px; border-radius: 6px;
}
.lb-pip { width: 5px; height: 5px; border-radius: 50%; display: inline-block; flex-shrink: 0; }
.lb-badge-ok  { background: #EAF3DE; color: #27500A; }
.lb-badge-ok  .lb-pip { background: #3B6D11; }
.lb-badge-lo  { background: #FAEEDA; color: #633806; }
.lb-badge-lo  .lb-pip { background: #854F0B; }
.lb-badge-out { background: #FCEBEB; color: #791F1F; }
.lb-badge-out .lb-pip { background: #A32D2D; }

/* ── Footer ── */
.lb-foot {
    display: flex; align-items: center; justify-content: space-between;
    padding: 0.875rem 1.5rem;
    border-top: 0.5px solid #f0f0f0; flex-wrap: wrap; gap: 8px;
}
.lb-foot-info { font-size: 12px; color: #aaa; }
.lb-pager { display: flex; align-items: center; gap: 6px; }
.lb-pager-btn {
    font-size: 12px; font-weight: 500; padding: 5px 14px;
    border-radius: 7px; cursor: pointer; transition: all 0.12s;
    text-decoration: none;
}
.lb-prev { border: 0.5px solid #e0e0e0; color: #666; background: transparent; }
.lb-prev:hover { background: #f5f5f5; }
.lb-next { background: #07243E; color: #fff; border: none; }
.lb-next:hover { background: #0d3454; }
.lb-pager-num { font-size: 12px; color: #aaa; padding: 0 4px; }

/* ── Trend Chart ── */
.lb-trend-wrap { padding: 1rem 1.5rem 1.25rem; }
.lb-trend-label { font-size: 11px; color: #888; margin-bottom: 10px; font-weight: 500; }
.lb-bars { display: flex; align-items: flex-end; gap: 6px; height: 64px; }
.lb-bar  { flex: 1; border-radius: 4px 4px 0 0; min-height: 4px; }
.lb-months { display: flex; gap: 6px; margin-top: 5px; }
.lb-month { flex: 1; text-align: center; font-size: 10px; color: #bbb; }

@media (max-width: 600px) {
    .lb-stats { grid-template-columns: repeat(2, 1fr); }
    .lb-heading { font-size: 28px; }
    .lb-hero { padding: 1.75rem 1.25rem 0; }
    .lb-stats { margin: 0 -1.25rem; }
}
</style>

<div class="lb-root">

    {{-- ── Hero ── --}}
    <div class="lb-hero">
        <div class="lb-hero-stripe"></div>
        <div class="lb-hero-inner">

            <div class="lb-hero-nav">
                <div class="lb-tag">
                    <span class="lb-tag-dot"></span>
                    Perpustakaan Online
                </div>
                <a href="{{ route('petugas.dashboard') }}" class="lb-back">← Kembali</a>
            </div>

            <div class="lb-heading">Laporan <em>Koleksi</em><br>Buku</div>
            <div class="lb-desc">Ringkasan kondisi &amp; ketersediaan koleksi perpustakaan</div>

            <div class="lb-stats">
                @foreach([
                    ['Total Koleksi', $total,    '#fff',     'judul tersimpan'],
                    ['Tersedia',      $tersedia, '#5DCAA5',  'stok mencukupi'],
                    ['Stok Terbatas', $terbatas, '#EF9F27',  'di bawah 5 unit'],
                    ['Habis',         $habis,    '#E24B4A',  'perlu pengadaan'],
                ] as [$label, $val, $color, $sub])
                <div class="lb-stat">
                    <div class="lb-stat-accent" style="background:{{ $color }};"></div>
                    <div class="lb-stat-label">{{ $label }}</div>
                    <div class="lb-stat-val" style="color:{{ $color }};">{{ $val }}</div>
                    <div class="lb-stat-sub">{{ $sub }}</div>
                </div>
                @endforeach
            </div>

        </div>
    </div>

    {{-- ── Table Panel ── --}}
    <div class="lb-panel">
        <div class="lb-panel-head">
            <div class="lb-panel-title">
                <div class="lb-title-icon">
                    <svg width="14" height="14" viewBox="0 0 16 16" fill="none">
                        <rect x="2" y="1" width="8" height="11" rx="1" stroke="white" stroke-width="1.2"/>
                        <rect x="5" y="3" width="8" height="11" rx="1" stroke="white" stroke-width="1.2" fill="#07243E"/>
                        <path d="M7 6h4M7 8.5h3" stroke="white" stroke-width="1.1" stroke-linecap="round"/>
                    </svg>
                </div>
                Daftar Koleksi
            </div>
            <div class="lb-filters">
                <span class="lb-chip active" data-filter="all">Semua</span>
                <span class="lb-chip" data-filter="tersedia">Tersedia</span>
                <span class="lb-chip" data-filter="terbatas">Terbatas</span>
                <span class="lb-chip" data-filter="habis">Habis</span>
            </div>
        </div>

        <div style="overflow-x:auto;">
            <table class="lb-table" id="lb-table">
                <thead>
                    <tr>
                        <th style="width:40%;">Judul Buku</th>
                        <th style="width:17%;">Kategori</th>
                        <th style="width:18%;" class="text-right">Stok</th>
                        <th style="width:25%;">Status</th>
                    </tr>
                </thead>
                <tbody id="lb-tbody">
                    @forelse($books as $i => $book)
                        @php
                            $stock     = $book->stock;
                            $pct       = min(100, round($stock / $maxStock * 100));
                            $spineCol  = $spineColors[$i % count($spineColors)];
                            $coverCol  = $coverColors[$i % count($coverColors)];
                            $catName   = $book->category->name ?? '-';
                            $cc        = $catColors[$catName] ?? ['bg' => '#F1EFE8', 'text' => '#444441'];
                            $initials  = collect(explode(' ', $book->title))->take(2)->map(fn($w) => strtoupper($w[0]))->implode('');

                            if ($stock === 0) {
                                $badgeCls = 'lb-badge-out'; $badgeLabel = 'Habis';
                                $barColor = '#E24B4A'; $numColor = '#A32D2D';
                            } elseif ($stock < 5) {
                                $badgeCls = 'lb-badge-lo'; $badgeLabel = 'Terbatas';
                                $barColor = '#EF9F27'; $numColor = '#854F0B';
                            } else {
                                $badgeCls = 'lb-badge-ok'; $badgeLabel = 'Tersedia';
                                $barColor = '#1D9E75'; $numColor = '#1D9E75';
                            }
                        @endphp
                        <tr data-stock="{{ $stock }}"
                            data-status="{{ $stock === 0 ? 'habis' : ($stock < 5 ? 'terbatas' : 'tersedia') }}">
                            <td>
                                <div class="lb-td-inner" style="padding-left:0;">
                                    <div class="lb-spine" style="background:{{ $spineCol }};"></div>
                                    <div class="lb-cover"
                                         style="background:{{ $coverCol['bg'] }};color:{{ $coverCol['text'] }};">
                                        {{ $initials }}
                                    </div>
                                    <div>
                                        <div class="lb-book-title">{{ $book->title }}</div>
                                        @if($book->author ?? false)
                                        <div class="lb-book-author">{{ $book->author }}</div>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="lb-td-inner">
                                    <span class="lb-cat"
                                          style="background:{{ $cc['bg'] }};color:{{ $cc['text'] }};">
                                        {{ $catName }}
                                    </span>
                                </div>
                            </td>
                            <td>
                                <div class="lb-td-inner" style="justify-content:flex-end;">
                                    <div class="lb-stock-wrap">
                                        <div class="lb-stock-track">
                                            <div class="lb-stock-fill"
                                                 style="width:{{ $pct }}%;background:{{ $barColor }};"></div>
                                        </div>
                                        <span class="lb-stock-num" style="color:{{ $numColor }};">
                                            {{ $stock }}
                                        </span>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="lb-td-inner">
                                    <span class="lb-badge {{ $badgeCls }}">
                                        <span class="lb-pip"></span>
                                        {{ $badgeLabel }}
                                    </span>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr id="lb-empty">
                            <td colspan="4"
                                style="text-align:center;padding:3rem;color:#bbb;font-size:14px;">
                                Belum ada data buku.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="lb-foot">
            <span class="lb-foot-info" id="lb-count">
                Menampilkan {{ $books->count() }} buku
            </span>
            <div class="lb-pager">
                <span class="lb-pager-btn lb-prev" id="lb-prev">← Sebelumnya</span>
                <span class="lb-pager-num" id="lb-pgnum">1</span>
                <span class="lb-pager-btn lb-next" id="lb-next">Berikutnya →</span>
            </div>
        </div>
    </div>

    {{-- ── Trend Panel ── --}}
    <div class="lb-panel">
        <div class="lb-panel-head">
            <div class="lb-panel-title">
                <div class="lb-title-icon">
                    <svg width="14" height="14" viewBox="0 0 16 16" fill="none">
                        <path d="M2 13V7l4-4 4 4v6" stroke="white" stroke-width="1.2" stroke-linejoin="round"/>
                        <rect x="6" y="9" width="3" height="4" rx="0.5" stroke="white" stroke-width="1.1"/>
                        <path d="M14 13V5" stroke="white" stroke-width="1.2" stroke-linecap="round"/>
                    </svg>
                </div>
                Tren Peminjaman (6 Bulan Terakhir)
            </div>
        </div>
        <div class="lb-trend-wrap">
            <div class="lb-trend-label">Jumlah peminjaman per bulan</div>
            <div class="lb-bars">
                @php
                    $trendData   = [38, 52, 61, 45, 70, 58];
                    $trendMonths = ['Nov','Des','Jan','Feb','Mar','Apr'];
                    $trendMax    = max($trendData);
                    $trendColors = ['#B5D4F4','#85B7EB','#378ADD','#185FA5','#0C447C','#07243E'];
                @endphp
                @foreach($trendData as $j => $val)
                    @php $h = round($val / $trendMax * 100); @endphp
                    <div class="lb-bar"
                         style="height:{{ $h }}%;background:{{ $trendColors[$j] }};"
                         title="{{ $trendMonths[$j] }}: {{ $val }} peminjaman">
                    </div>
                @endforeach
            </div>
            <div class="lb-months">
                @foreach($trendMonths as $m)
                    <div class="lb-month">{{ $m }}</div>
                @endforeach
            </div>
        </div>
    </div>

</div>

<script>
(function () {
    const PS = 8;
    let page = 0, filter = 'all';

    const allRows = Array.from(document.querySelectorAll('#lb-tbody tr[data-status]'));
    const countEl = document.getElementById('lb-count');
    const pgEl    = document.getElementById('lb-pgnum');
    const prevBtn = document.getElementById('lb-prev');
    const nextBtn = document.getElementById('lb-next');

    function visibleRows() {
        return filter === 'all'
            ? allRows
            : allRows.filter(r => r.dataset.status === filter);
    }

    function render() {
        const rows  = visibleRows();
        const total = rows.length;
        const pages = Math.max(1, Math.ceil(total / PS));
        page = Math.min(page, pages - 1);

        allRows.forEach(r => r.style.display = 'none');
        rows.slice(page * PS, page * PS + PS).forEach(r => r.style.display = '');

        countEl.textContent = `Menampilkan ${Math.min(PS, total - page * PS)} dari ${total} buku`;
        pgEl.textContent    = `${page + 1} / ${pages}`;
        prevBtn.style.opacity = page === 0 ? '0.4' : '1';
        nextBtn.style.opacity = page >= pages - 1 ? '0.4' : '1';
    }

    document.querySelectorAll('.lb-chip').forEach(chip => {
        chip.addEventListener('click', function () {
            document.querySelectorAll('.lb-chip').forEach(c => c.classList.remove('active'));
            this.classList.add('active');
            filter = this.dataset.filter;
            page = 0;
            render();
        });
    });

    prevBtn.addEventListener('click', () => { if (page > 0) { page--; render(); } });
    nextBtn.addEventListener('click', () => {
        const pages = Math.max(1, Math.ceil(visibleRows().length / PS));
        if (page < pages - 1) { page++; render(); }
    });

    render();
})();
</script>

@endsection