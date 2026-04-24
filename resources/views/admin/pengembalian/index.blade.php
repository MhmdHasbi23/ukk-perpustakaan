@extends('layouts.app')

@section('title', 'Cek Pengembalian Buku')

@section('content')

<style>
:root {
    --bg: #0b0f19;
    --card: #111111;
    --input: #0f0f0f;
    --border: rgba(255,255,255,0.08);
    --text-main: #e5e7eb;
    --text-muted: #9ca3af;
}

/* HEADER */
.page-header h3 { color: var(--text-main); }
.page-header p { color: var(--text-muted); }

/* CARD */
.card {
    background: var(--card) !important;
    border: 1px solid var(--border) !important;
    border-radius: 16px;
    color: var(--text-main);
    box-shadow: 0 10px 30px rgba(0,0,0,0.5);
}

/* LABEL */
.form-label {
    color: var(--text-muted);
    font-size: 12px;
}

/* INPUT */
.form-control,
.form-select {
    background: var(--input) !important;
    border: 1px solid var(--border) !important;
    color: var(--text-main) !important;
    box-shadow: none !important;
}

.form-control:focus,
.form-select:focus {
    background: var(--input) !important;
    border-color: rgba(255,255,255,0.15) !important;
    box-shadow: 0 0 0 2px rgba(255,255,255,0.03);
}

/* PLACEHOLDER */
.form-control::placeholder {
    color: #6b7280;
}

/* AUTOFILL FIX */
input:-webkit-autofill,
input:-webkit-autofill:focus {
    -webkit-box-shadow: 0 0 0px 1000px var(--input) inset !important;
    -webkit-text-fill-color: var(--text-main) !important;
}

/* ALERT BASE */
.alert {
    background: #111111 !important;
    border: 1px solid var(--border) !important;
    color: var(--text-main);
    border-radius: 12px;
}

/* SUCCESS */
.alert-success {
    background: rgba(34,197,94,0.08) !important;
    border: 1px solid rgba(34,197,94,0.2) !important;
    color: #4ade80 !important;
}

/* ERROR */
.alert-danger {
    background: rgba(239,68,68,0.08) !important;
    border: 1px solid rgba(239,68,68,0.2) !important;
    color: #f87171 !important;
}

/* INFO */
.alert-info,
.bg-info,
.alert-light {
    background: rgba(59,130,246,0.06) !important;
    border: 1px solid rgba(59,130,246,0.15) !important;
    color: #93c5fd !important;
}

/* WARNING */
.alert-warning,
.bg-warning,
.bg-warning-subtle {
    background: rgba(245,158,11,0.08) !important;
    border: 1px solid rgba(245,158,11,0.2) !important;
    color: #fbbf24 !important;
}

/* BUTTON */
.btn-primary,
.btn-info,
.btn-warning {
    background: #1f2937 !important;
    border: 1px solid var(--border) !important;
    color: var(--text-main) !important;
}

.btn-primary:hover,
.btn-info:hover,
.btn-warning:hover {
    background: #374151 !important;
    color: #ffffff !important;
}

/* TABLE WRAPPER */
#pengembalianTable {
    background: var(--card);
    border-radius: 16px;
}

/* SMALL TEXT */
.small {
    color: var(--text-muted);
}

/* ================= RESPONSIVE ================= */

/* Tablet */
@media (max-width: 992px) {
    .page-header h3 {
        font-size: 20px;
    }

    .page-header p {
        font-size: 13px;
    }
}

/* Mobile */
@media (max-width: 768px) {

    .page-header {
        text-align: center;
    }

    .card {
        border-radius: 14px;
    }

    /* FORM JADI STACK */
    .row.g-3 > div {
        width: 100%;
    }

    .form-control,
    .form-select {
        font-size: 14px;
        padding: 10px;
    }

    /* spacing lebih enak */
    .card-body {
        padding: 16px !important;
    }

    /* table wrapper */
    #pengembalianTable {
        overflow-x: auto;
    }
}

/* Extra Mobile */
@media (max-width: 576px) {

    .page-header h3 {
        font-size: 18px;
    }

    .page-header p {
        font-size: 12px;
    }

    .form-label {
        font-size: 11px;
    }

    .btn {
        font-size: 12px;
        padding: 6px 10px;
    }
}
</style>

<div class="page-header mb-4">
    <h3 class="mb-1">Monitoring Pengembalian Buku</h3>
    <p class="mb-0">Kelola dan pantau proses pengembalian buku</p>
</div>

@if (session('success'))
<div class="alert alert-success mb-3">{{ session('success') }}</div>
@endif

@if (session('error'))
<div class="alert alert-danger mb-3">{{ session('error') }}</div>
@endif

<!-- FILTER -->
<div class="card mb-3">
    <div class="card-body">

        <form onsubmit="return false;">
            <div class="row g-3">

                <div class="col-md-4 col-12">
                    <label class="form-label small">Pencarian</label>
                    <input type="text" id="search" class="form-control" placeholder="NISN / Nama / Judul Buku / Kode">
                </div>

                <div class="col-md-3 col-6">
                    <label class="form-label small">Dari Tanggal</label>
                    <input type="date" id="date_from" class="form-control">
                </div>

                <div class="col-md-3 col-6">
                    <label class="form-label small">Sampai Tanggal</label>
                    <input type="date" id="date_to" class="form-control">
                </div>

                <div class="col-md-2 col-12">
                    <label class="form-label small">Urutan</label>
                    <select id="direction" class="form-select">
                        <option value="desc">Terbaru</option>
                        <option value="asc">Terlama</option>
                    </select>
                </div>

            </div>
        </form>

    </div>
</div>

<!-- TABLE -->
<div class="card">
    <div class="card-body p-0">
        <div id="pengembalianTable">
            @include('admin.pengembalian.partials.table', [
            'peminjamans' => $peminjamans,
            'perPage' => $perPage
            ])
        </div>
    </div>
</div>

@push('scripts')
<script>
let debounceTimer = null;

function getPerPage() {
    return document.getElementById('per_page')?.value ?? 10;
}

function fetchPengembalian(page = 1) {
    const params = {
        search: document.getElementById('search').value,
        date_from: document.getElementById('date_from').value,
        date_to: document.getElementById('date_to').value,
        direction: document.getElementById('direction').value,
        per_page: getPerPage(),
        page: page
    };

    const query = new URLSearchParams(params).toString();

    fetch(`{{ route('admin.pengembalian.index') }}?${query}`, {
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(res => res.text())
    .then(html => {
        document.getElementById('pengembalianTable').innerHTML = html;
        bindPagination();
    });
}

function bindPagination() {
    document.querySelectorAll('#pengembalianTable .pagination a').forEach(link => {
        link.onclick = function(e) {
            e.preventDefault();
            const page = new URL(this.href).searchParams.get('page');
            fetchPengembalian(page);
        };
    });

    document.getElementById('per_page')?.addEventListener('change', () => fetchPengembalian(1));
}

document.addEventListener('input', e => {
    if (['search', 'date_from', 'date_to', 'direction'].includes(e.target.id)) {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(() => fetchPengembalian(1), 400);
    }
});

document.addEventListener('DOMContentLoaded', bindPagination);
</script>
@endpush
@endsection