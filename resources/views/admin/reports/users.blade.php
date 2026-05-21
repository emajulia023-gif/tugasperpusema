@extends('layouts.app')

@section('title', 'Kelola Pengguna - Perpustakaan Online')

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
<style>
    /* ========== SEMUA CSS SAMA (tidak diubah) ========== */
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        background: #f7f3eb;
        font-family: 'Georgia', serif;
        color: #2b241c;
    }

    .user-wrapper {
        padding: 40px;
    }

    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        margin-bottom: 30px;
        flex-wrap: wrap;
    }

    .page-title small {
        display: inline-block;
        background: rgba(12, 59, 111, 0.12);
        color: #0c3b6f;
        padding: 6px 14px;
        border-radius: 30px;
        font-size: 12px;
        margin-bottom: 12px;
        font-weight: 600;
    }

    .page-title h2 {
        font-size: 34px;
        font-weight: 700;
        margin-bottom: 8px;
        color: #1b1712;
    }

    .page-title p {
        color: #7a6c59;
        font-size: 14px;
        max-width: 650px;
        line-height: 1.7;
    }

    .back-btn {
        background: #181511;
        color: #f1ddb0;
        padding: 14px 24px;
        border-radius: 16px;
        text-decoration: none;
        font-size: 14px;
        font-weight: 600;
        transition: .3s;
        display: flex;
        align-items: center;
        gap: 10px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
    }

    .back-btn:hover {
        background: #2b241c;
        color: #fff;
        text-decoration: none;
        transform: translateY(-2px);
    }

    .glass-card {
        background: #ffffff;
        border: 1px solid #eadfce;
        border-radius: 24px;
        box-shadow: 0 18px 40px rgba(0,0,0,0.04);
        overflow: hidden;
        margin-bottom: 30px;
    }

    .card-top {
        padding: 28px 30px;
        border-bottom: 1px solid #f1e8db;
        background: linear-gradient(to right, #fffdf8, #fffaf1);
    }

    .card-top h4 {
        font-size: 22px;
        margin-bottom: 6px;
        color: #1d1812;
    }

    .card-top p {
        font-size: 13px;
        color: #8c7a63;
    }

    .card-body-custom {
        padding: 30px;
    }

    .filter-grid {
        display: flex;
        flex-wrap: wrap;
        gap: 20px;
        align-items: flex-end;
        margin-bottom: 25px;
    }

    .filter-group {
        flex: 1;
        min-width: 160px;
    }

    .filter-group label {
        display: block;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #786954;
        margin-bottom: 8px;
    }

    .filter-select, .filter-input {
        width: 100%;
        height: 48px;
        border: 1px solid #e5dac8;
        background: #fcfbf8;
        border-radius: 14px;
        padding: 0 16px;
        font-size: 14px;
        font-family: 'Georgia', serif;
        outline: none;
        transition: 0.2s;
    }

    .filter-select:focus, .filter-input:focus {
        border-color: #0c3b6f;
        box-shadow: 0 0 0 3px rgba(12,59,111,0.1);
    }

    .reset-btn {
        background: #f0ede8;
        border: none;
        height: 48px;
        padding: 0 24px;
        border-radius: 14px;
        font-weight: 600;
        color: #4a3f32;
        cursor: pointer;
        transition: 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .reset-btn:hover {
        background: #e4dfd6;
    }

    .selected-info {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        flex-wrap: wrap;
        gap: 15px;
    }

    .selected-badge {
        background: #eef2f9;
        color: #0c3b6f;
        padding: 8px 18px;
        border-radius: 40px;
        font-size: 14px;
        font-weight: 600;
    }

    .bulk-delete {
        background: #fff2f2;
        color: #c0392b;
        border: none;
        padding: 8px 20px;
        border-radius: 30px;
        font-weight: 600;
        font-size: 13px;
        cursor: pointer;
        transition: 0.2s;
    }

    .bulk-delete:hover {
        background: #ffe0e0;
    }

    /* Tombol Cetak Baru */
    .bulk-print {
        background: #0c3b6f;
        color: white;
        border: none;
        padding: 8px 20px;
        border-radius: 30px;
        font-weight: 600;
        font-size: 13px;
        cursor: pointer;
        transition: 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    .bulk-print:hover {
        background: #0a2e55;
    }

    .table-responsive {
        overflow-x: auto;
    }

    .user-table {
        width: 100%;
        border-collapse: collapse;
    }

    .user-table thead th {
        background: #fbf8f2;
        padding: 18px 16px;
        font-size: 13px;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #786954;
        border-bottom: 1px solid #eee3d4;
        text-align: left;
    }

    .user-table tbody td {
        padding: 18px 16px;
        border-bottom: 1px solid #f3ede4;
        font-size: 14px;
        vertical-align: middle;
    }

    .user-table tbody tr:hover {
        background: #fffdf9;
    }

    .user-name {
        font-weight: 700;
        color: #1d1812;
    }

    .user-email {
        color: #6f6251;
        font-size: 13px;
    }

    .role-badge {
        display: inline-block;
        background: #e2eaf5;
        color: #0c3b6f;
        padding: 6px 14px;
        border-radius: 40px;
        font-size: 12px;
        font-weight: 600;
    }

    .status-badge {
        display: inline-block;
        padding: 6px 14px;
        border-radius: 40px;
        font-size: 12px;
        font-weight: 600;
    }

    .status-active {
        background: #e0f7e8;
        color: #1e7b48;
    }

    .status-inactive {
        background: #fee9e7;
        color: #b33a2e;
    }

    .checkbox-col {
        width: 40px;
        text-align: center;
    }

    .checkbox-col input {
        width: 18px;
        height: 18px;
        cursor: pointer;
        accent-color: #0c3b6f;
    }

    .empty-state {
        text-align: center;
        padding: 60px 20px;
        color: #9a8d79;
    }

    @media (max-width: 768px) {
        .user-wrapper {
            padding: 20px;
        }
        .page-title h2 {
            font-size: 28px;
        }
        .filter-grid {
            flex-direction: column;
            align-items: stretch;
        }
        .reset-btn {
            justify-content: center;
        }
    }

    /* CSS untuk cetak (print) */
    @media print {
        body * {
            visibility: hidden;
        }
        .print-area, .print-area * {
            visibility: visible;
        }
        .print-area {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            margin: 0;
            padding: 1cm;
        }
        .no-print {
            display: none !important;
        }
        .print-table {
            width: 100%;
            border-collapse: collapse;
        }
        .print-table th, .print-table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
    }
</style>
@endpush

@section('content')
<div class="user-wrapper">
    <div class="page-header no-print">
        <div class="page-title">
            <small>
                <i class="fas fa-users"></i>
                MANAJEMEN PENGGUNA
            </small>
            <h2>
                <i class="fas fa-user" style="color: #0c3b6f;"></i>
                Kelola Pengguna
            </h2>
            <p>
                Kelola seluruh data pengguna (anggota) perpustakaan. Hanya menampilkan akun dengan role <strong>Pengguna</strong>.
            </p>
        </div>
        <a href="/admin/dashboard" class="back-btn">
            <i class="fas fa-arrow-left"></i>
            Kembali Dashboard
        </a>
    </div>

    <!-- FILTER CARD (tanpa filter role) -->
    <div class="glass-card no-print">
        <div class="card-top">
            <h4>Filter Data Pengguna</h4>
            <p>Filter berdasarkan status atau cari nama/email.</p>
        </div>
        <div class="card-body-custom">
            <form method="GET" action="" id="filterForm">
                <div class="filter-grid">
                    <div class="filter-group">
                        <label><i class="fas fa-circle"></i> STATUS</label>
                        <select name="status" class="filter-select" id="statusFilter">
                            <option value="">Semua Status</option>
                            <option value="aktif">Aktif</option>
                            <option value="nonaktif">Nonaktif</option>
                        </select>
                    </div>
                    <div class="filter-group">
                        <label><i class="fas fa-search"></i> CARI NAMA / EMAIL</label>
                        <input type="text" name="search" class="filter-input" id="searchInput" placeholder="Ketik nama atau email...">
                    </div>
                    <div class="filter-group">
                        <label>&nbsp;</label>
                        <button type="reset" class="reset-btn" id="resetBtn">
                            <i class="fas fa-undo-alt"></i> Reset
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- DAFTAR PENGGUNA CARD -->
    <div class="glass-card">
        <div class="card-body-custom">
            <div class="selected-info no-print">
                <div class="selected-badge" id="selectedCountDisplay">
                    <i class="fas fa-check-square"></i> 0 User dipilih
                </div>
                <div style="display: flex; gap: 10px;">
                    <button class="bulk-print" id="bulkPrintBtn">
                        <i class="fas fa-print"></i> Cetak
                    </button>
                    <button class="bulk-delete" id="bulkDeleteBtn" style="display: none;">
                        <i class="fas fa-trash-alt"></i> Hapus Terpilih
                    </button>
                </div>
            </div>

            <div class="table-responsive" id="printTableContainer">
                <table class="user-table" id="userTable">
                    <thead>
                        <tr>
                            <th class="checkbox-col no-print">
                                <input type="checkbox" id="selectAllCheckbox">
                            </th>
                            <th>Pengguna</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Terdaftar</th>
                        </tr>
                    </thead>
                    <tbody id="userTableBody">
                        <!-- Data hanya pengguna -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Data hanya untuk role = 'pengguna'
    const usersData = [
        { id: 1, name: "Ema Julia", email: "emajulia@gmail.com", status: "aktif", registered: "27 Mei 2026" },
        { id: 2, name: "someone", email: "someone@gmail.com", status: "aktif", registered: "2 Mei 2026" },
        { id: 3, name: "dia", email: "dia@gmail.com", status: "nonaktif", registered: "30 Mei 2026" },
        { id: 4, name: "Budi Santoso", email: "budi@example.com", status: "aktif", registered: "15 Jan 2026" },
        { id: 5, name: "Siti Nurhaliza", email: "siti@example.com", status: "aktif", registered: "3 Feb 2026" }
    ];

    let currentUsers = [...usersData];
    let currentFilteredUsers = []; // akan diisi saat render

    document.addEventListener('DOMContentLoaded', function() {
        renderTable();

        document.getElementById('statusFilter').addEventListener('change', renderTable);
        document.getElementById('searchInput').addEventListener('keyup', renderTable);
        document.getElementById('resetBtn').addEventListener('click', function(e) {
            e.preventDefault();
            document.getElementById('statusFilter').value = '';
            document.getElementById('searchInput').value = '';
            renderTable();
        });
        document.getElementById('bulkDeleteBtn').addEventListener('click', function() {
            const checkedBoxes = document.querySelectorAll('.user-checkbox:checked');
            const idsToDelete = Array.from(checkedBoxes).map(cb => parseInt(cb.dataset.id));
            if (idsToDelete.length === 0) return;
            if (confirm(`Hapus ${idsToDelete.length} pengguna yang dipilih?`)) {
                currentUsers = currentUsers.filter(u => !idsToDelete.includes(u.id));
                renderTable();
            }
        });

        // Cetak
        document.getElementById('bulkPrintBtn').addEventListener('click', function() {
            printSelectedUsers();
        });
    });

    function renderTable() {
        const statusFilter = document.getElementById('statusFilter').value;
        const searchTerm = document.getElementById('searchInput').value.toLowerCase();

        let filtered = currentUsers.filter(user => {
            if (statusFilter && user.status !== statusFilter) return false;
            if (searchTerm && !user.name.toLowerCase().includes(searchTerm) && !user.email.toLowerCase().includes(searchTerm)) return false;
            return true;
        });

        // simpan hasil filter untuk keperluan cetak (jika tidak ada checkbox dipilih)
        currentFilteredUsers = filtered;

        const tbody = document.getElementById('userTableBody');
        tbody.innerHTML = '';

        if (filtered.length === 0) {
            tbody.innerHTML = `<tr><td colspan="6" class="empty-state"><i class="fas fa-users-slash"></i> Tidak ada pengguna yang sesuai</td></tr>`;
            document.getElementById('selectedCountDisplay').innerHTML = `<i class="fas fa-check-square"></i> 0 User dipilih`;
            document.getElementById('bulkDeleteBtn').style.display = 'none';
            return;
        }

        filtered.forEach(user => {
            const row = tbody.insertRow();
            // checkbox
            const chkTd = row.insertCell(0);
            chkTd.className = 'checkbox-col no-print';
            const chk = document.createElement('input');
            chk.type = 'checkbox';
            chk.classList.add('user-checkbox');
            chk.dataset.id = user.id;
            chkTd.appendChild(chk);

            // name
            const nameTd = row.insertCell(1);
            nameTd.innerHTML = `<div class="user-name">${escapeHtml(user.name)}</div>`;
            // email
            const emailTd = row.insertCell(2);
            emailTd.innerHTML = `<div class="user-email">${escapeHtml(user.email)}</div>`;
            // role (selalu Pengguna)
            const roleTd = row.insertCell(3);
            roleTd.innerHTML = `<span class="role-badge">Pengguna</span>`;
            // status
            const statusTd = row.insertCell(4);
            const statusClass = user.status === 'aktif' ? 'status-active' : 'status-inactive';
            const statusText = user.status === 'aktif' ? 'Aktif' : 'Nonaktif';
            statusTd.innerHTML = `<span class="status-badge ${statusClass}">${statusText}</span>`;
            // registered
            const regTd = row.insertCell(5);
            regTd.innerText = user.registered;
        });

        updateSelectedCount();
        attachCheckboxEvents();
    }

    function updateSelectedCount() {
        const checkboxes = document.querySelectorAll('.user-checkbox');
        const checkedCount = Array.from(checkboxes).filter(cb => cb.checked).length;
        const displaySpan = document.getElementById('selectedCountDisplay');
        if (displaySpan) {
            displaySpan.innerHTML = `<i class="fas fa-check-square"></i> ${checkedCount} User dipilih`;
        }
        const bulkBtn = document.getElementById('bulkDeleteBtn');
        if (bulkBtn) {
            bulkBtn.style.display = checkedCount > 0 ? 'inline-flex' : 'none';
        }
    }

    function attachCheckboxEvents() {
        const checkboxes = document.querySelectorAll('.user-checkbox');
        checkboxes.forEach(cb => {
            cb.removeEventListener('change', updateSelectedCount);
            cb.addEventListener('change', updateSelectedCount);
        });
        const selectAll = document.getElementById('selectAllCheckbox');
        if (selectAll) {
            selectAll.checked = false;
            selectAll.onchange = function() {
                const allCheck = document.querySelectorAll('.user-checkbox');
                allCheck.forEach(cb => cb.checked = selectAll.checked);
                updateSelectedCount();
            };
        }
    }

    function escapeHtml(str) {
        return str.replace(/[&<>]/g, function(m) {
            if (m === '&') return '&amp;';
            if (m === '<') return '&lt;';
            if (m === '>') return '&gt;';
            return m;
        });
    }

    // Fungsi CETAK
    function printSelectedUsers() {
        // Ambil checkbox yang dipilih
        const checkedBoxes = document.querySelectorAll('.user-checkbox:checked');
        let usersToPrint = [];
        if (checkedBoxes.length > 0) {
            // Cetak user yang dipilih
            const selectedIds = Array.from(checkedBoxes).map(cb => parseInt(cb.dataset.id));
            usersToPrint = currentUsers.filter(u => selectedIds.includes(u.id));
        } else {
            // Cetak semua user yang tampil (hasil filter)
            usersToPrint = [...currentFilteredUsers];
        }

        if (usersToPrint.length === 0) {
            alert('Tidak ada data pengguna untuk dicetak.');
            return;
        }

        // Buat konten cetak
        let printContent = `
        <!DOCTYPE html>
        <html>
        <head>
            <title>Cetak Data Pengguna</title>
            <style>
                body {
                    font-family: 'Georgia', serif;
                    padding: 20px;
                    color: #2b241c;
                }
                h2 {
                    text-align: center;
                    margin-bottom: 5px;
                }
                .subtitle {
                    text-align: center;
                    color: #6c757d;
                    margin-bottom: 30px;
                }
                table {
                    width: 100%;
                    border-collapse: collapse;
                }
                th, td {
                    border: 1px solid #dee2e6;
                    padding: 10px;
                    text-align: left;
                }
                th {
                    background: #f2f2f2;
                }
                .footer {
                    margin-top: 30px;
                    text-align: right;
                    font-size: 12px;
                }
            </style>
        </head>
        <body>
            <h2>Laporan Data Pengguna</h2>
            <div class="subtitle">Perpustakaan Online - Dicetak pada: ${new Date().toLocaleString()}</div>
            <table>
                <thead>
                    <tr><th>No</th><th>Nama Pengguna</th><th>Email</th><th>Role</th><th>Status</th><th>Tanggal Terdaftar</th></tr>
                </thead>
                <tbody>
        `;

        usersToPrint.forEach((user, idx) => {
            printContent += `<tr>
                <td>${idx+1}</td>
                <td>${escapeHtml(user.name)}</td>
                <td>${escapeHtml(user.email)}</td>
                <td>Pengguna</td>
                <td>${user.status === 'aktif' ? 'Aktif' : 'Nonaktif'}</td>
                <td>${user.registered}</td>
            </tr>`;
        });

        printContent += `
                </tbody>
            </table>
            <div class="footer">Dicetak oleh: Administrator</div>
        </body>
        </html>
        `;

        // Buka jendela baru dan cetak
        const printWindow = window.open('', '_blank', 'width=1000,height=700');
        printWindow.document.write(printContent);
        printWindow.document.close();
        printWindow.print();
    }
</script>
@endpush