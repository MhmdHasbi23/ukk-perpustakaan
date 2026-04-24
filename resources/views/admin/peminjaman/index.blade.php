@extends('layouts.app')

@section('title', 'Monitoring Pinjam Buku')

@section('content')

<style>
/* ================= DARK CONSISTENT NO BLUE ================= */

:root {
    --card: #111111;
    --input: #1a1a1a; /* 🔥 FULL HITAM */
    --border: rgba(255,255,255,0.08);
    --text-main: #e5e7eb;
    --text-muted: #9ca3af;
}

/* GLOBAL */
body, label, input, select {
    color: var(--text-main) !important;
}

* {
    outline: none !important;
}

/* HEADER */
.page-header h3 {
    color: var(--text-main);
}

.page-header p {
    color: var(--text-muted);
}

/* CARD */
.card {
    background: var(--card) !important;
    border: 1px solid var(--border) !important;
    border-radius: 14px;
}

/* ================= INPUT FULL DARK ================= */
.form-control,
.form-select {
    background: var(--input) !important;
    border: 1px solid var(--border) !important;
    color: var(--text-main) !important;
    box-shadow: none !important;
}

/* REMOVE ALL BLUE EFFECT */
.form-control:focus,
.form-control:active,
.form-control:valid,
.form-select:focus,
.form-select:active,
.form-select:valid {
    background: var(--input) !important;
    border-color: var(--border) !important;
    box-shadow: none !important;
    color: var(--text-main) !important;
}

/* 🔥 FIX AUTOFILL (PENYEBAB UTAMA WARNA BIRU) */
input:-webkit-autofill,
input:-webkit-autofill:hover,
input:-webkit-autofill:focus,
textarea:-webkit-autofill,
select:-webkit-autofill {
    -webkit-box-shadow: 0 0 0px 1000px var(--input) inset !important;
    -webkit-text-fill-color: var(--text-main) !important;
    border: 1px solid var(--border) !important;
    transition: background-color 9999s ease-in-out 0s;
}

/* 🔥 FIX INPUT DATE BIAR GELAP */
input[type="date"] {
    color-scheme: dark;
}

/* PLACEHOLDER */
.form-control::placeholder {
    color: var(--text-muted);
}

/* ================= NAV TABS ================= */

.nav-tabs {
    border-bottom: 1px solid var(--border);
}

.nav-tabs .nav-link {
    background: transparent !important;
    color: var(--text-muted) !important;
    border: none !important;
    border-bottom: 2px solid transparent !important;
}

/* ACTIVE */
.nav-tabs .nav-link.active {
    color: var(--text-main) !important;
    background: transparent !important;
    border-bottom: 2px solid #374151 !important;
}

/* HOVER */
.nav-tabs .nav-link:hover {
    color: #ffffff !important;
    border-bottom: 2px solid #374151 !important;
}

/* REMOVE BLUE */
.nav-tabs .nav-link:focus {
    box-shadow: none !important;
}

/* ================= BUTTON ================= */
.btn {
    background: #1f2937 !important;
    border: 1px solid var(--border) !important;
    color: var(--text-main) !important;
}

.btn:hover,
.btn:focus,
.btn:active {
    background: #374151 !important;
    color: #ffffff !important;
    box-shadow: none !important;
}

/* TEXT MUTED */
.text-muted {
    color: var(--text-muted) !important;
}
</style>

<div class="page-header mb-4">
    <h3 class="mb-1">Monitoring Peminjaman Buku</h3>
    <p class="mb-0">Pantau seluruh aktivitas peminjaman buku oleh siswa</p>
</div>

<ul class="nav nav-tabs mb-3" id="peminjamanTabs">
    <li class="nav-item">
        <button class="nav-link {{ $tab === 'aktif' ? 'active' : '' }}" data-tab="aktif">Aktif</button>
    </li>
    <li class="nav-item">
        <button class="nav-link {{ $tab === 'nonaktif' ? 'active' : '' }}" data-tab="nonaktif">Nonaktif</button>
    </li>
</ul>

<div class="card mb-3">
    <div class="card-body">

        <div class="d-flex flex-wrap gap-3 align-items-end">

            <div>
                <label class="form-label small">Cari</label>
                <input type="text" id="search" class="form-control" placeholder="NISN / Nama Siswa / Kode">
            </div>

            <div>
                <label class="form-label small">Status</label>
                <select id="status" class="form-select"></select>
            </div>

            <div>
                <label class="form-label small">Dari Tanggal</label>
                <input type="date" id="date_from" class="form-control">
            </div>

            <div>
                <label class="form-label small">Sampai</label>
                <input type="date" id="date_to" class="form-control">
            </div>

            <div>
                <label class="form-label small">Urutan</label>
                <select id="direction" class="form-select">
                    <option value="desc">Terbaru</option>
                    <option value="asc">Terlama</option>
                </select>
            </div>

        </div>

    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <div id="peminjamanTable">
            @include('admin.peminjaman.partials.table')
        </div>
    </div>
</div>

@push('scripts')
<script>
let debounceTimer = null;
let currentTab = '{{ $tab }}';

const statusOptions = {
    aktif: [
        { value: '', text: 'Semua Status' },
        { value: 'menunggu', text: 'Menunggu' },
        { value: 'disetujui', text: 'Disetujui' }
    ],
    nonaktif: [
        { value: '', text: 'Semua Status' },
        { value: 'dibatalkan', text: 'Dibatalkan' },
        { value: 'ditolak', text: 'Ditolak' },
        { value: 'kadaluarsa', text: 'Kadaluarsa' },
        { value: 'dikembalikan', text: 'Dikembalikan' }
    ]
};

function updateStatusOptions() {
    const select = document.getElementById('status');
    select.innerHTML = '';
    statusOptions[currentTab].forEach(opt => {
        const option = document.createElement('option');
        option.value = opt.value;
        option.textContent = opt.text;
        select.appendChild(option);
    });
}

function getPerPage() {
    return document.getElementById('per_page')?.value ??
        document.querySelector('#peminjamanTable #per_page')?.value ??
        10;
}

function fetchPeminjaman(page = 1) {
    const params = {
        tab: currentTab,
        search: document.getElementById('search').value,
        status: document.getElementById('status').value,
        date_from: document.getElementById('date_from').value,
        date_to: document.getElementById('date_to').value,
        direction: document.getElementById('direction').value,
        per_page: getPerPage(),
        page: page
    };

    const url = `{{ route('admin.peminjaman.index') }}?${new URLSearchParams(params)}`;

    fetch(url, {
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(res => res.text())
    .then(html => {
        document.getElementById('peminjamanTable').innerHTML = html;
        bindPagination();
    });
}

function bindPagination() {
    document.querySelectorAll('#peminjamanTable .pagination a').forEach(link => {
        link.onclick = function(e) {
            e.preventDefault();
            const page = new URL(this.href).searchParams.get('page') || 1;
            fetchPeminjaman(page);
        };
    });

    document.querySelector('#peminjamanTable #per_page')?.addEventListener('change', () => fetchPeminjaman(1));
}

document.addEventListener('input', e => {
    if (['search', 'status', 'date_from', 'date_to', 'direction'].includes(e.target.id)) {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(() => fetchPeminjaman(1), 400);
    }
});

document.getElementById('peminjamanTabs').addEventListener('click', e => {
    if (e.target.classList.contains('nav-link')) {
        document.querySelectorAll('#peminjamanTabs .nav-link').forEach(t => t.classList.remove('active'));
        e.target.classList.add('active');
        currentTab = e.target.dataset.tab;
        updateStatusOptions();
        fetchPeminjaman(1);
    }
});

document.addEventListener('DOMContentLoaded', () => {
    updateStatusOptions();
    bindPagination();
});

document.getElementById('per_page')?.addEventListener('change', () => fetchPeminjaman(1));
</script>
@endpush
@endsection