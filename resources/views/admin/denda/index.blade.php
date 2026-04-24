@extends('layouts.app')

@section('title', 'Monitoring Denda Buku')

@section('content')

<style>
:root {
    --card: #111111;
    --input: #0f0f0f;
    --border: rgba(255,255,255,0.08);
    --text-main: #e5e7eb;
    --text-muted: #9ca3af;
}

/* CARD */
.card {
    background: var(--card) !important;
    border: 1px solid var(--border) !important;
    border-radius: 14px;
    color: var(--text-main);
}

/* LABEL */
.form-label {
    color: var(--text-muted);
    font-size: 12px;
}

/* ================= PERBAIKAN INPUT (INI YANG DIPERBAIKI) ================= */

/* INPUT TEXT */
.form-control {
    background: var(--input) !important;
    border: 1px solid var(--border) !important;
    color: var(--text-main) !important;
}

/* AGAR TEXT YANG DIKETIK TERLIHAT */
.form-control:focus,
.form-control:active {
    background: var(--input) !important;
    color: #ffffff !important;
    border-color: rgba(255,255,255,0.15) !important;
    box-shadow: none !important;
}

/* PLACEHOLDER BIAR TERLIHAT */
.form-control::placeholder {
    color: #6b7280 !important;
    opacity: 1;
}

/* SELECT */
.form-select {
    background: var(--input) !important;
    border: 1px solid var(--border) !important;
    color: var(--text-main) !important;
}

/* SELECT FOCUS */
.form-select:focus {
    border-color: rgba(255,255,255,0.15) !important;
    box-shadow: none !important;
}

/* AUTOFILL FIX (BIAR TIDAK PUTIH SENDIRI) */
input:-webkit-autofill,
input:-webkit-autofill:focus {
    -webkit-box-shadow: 0 0 0px 1000px var(--input) inset !important;
    -webkit-text-fill-color: var(--text-main) !important;
}

/* ALERT */
.alert {
    background: #111111 !important;
    border: 1px solid var(--border) !important;
    color: var(--text-main);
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

/* TEXT */
.text-muted {
    color: var(--text-muted) !important;
}
</style>

<div class="page-header mb-4">
    <h3 class="mb-1">Monitoring Denda Buku</h3>
    <p class="mb-0">Kelola dan pantau pembayaran denda peminjaman buku</p>
</div>

<div class="card mb-3">
    <div class="card-body d-flex flex-wrap justify-content-between align-items-end gap-3">

        <form onsubmit="return false;" class="d-flex flex-wrap gap-3 align-items-end">

            <div>
                <label class="form-label small">Cari</label>
                <input type="text" id="search" class="form-control" placeholder="NISN / Nama / Judul Buku / Kode">
            </div>

            <div>
                <label class="form-label small">Status</label>
                <select id="status_denda" class="form-select">
                    <option value="">Semua</option>
                    <option value="belum">Belum Dibayar</option>
                    <option value="lunas">Lunas</option>
                    <option value="tidak_ada">Tidak Ada</option>
                </select>
            </div>

            <div>
                <label class="form-label small">Urutan</label>
                <select id="direction" class="form-select">
                    <option value="desc">Terbaru</option>
                    <option value="asc">Terlama</option>
                </select>
            </div>

        </form>

    </div>
</div>

@if (session('success'))
<div class="alert alert-success mb-3">
    {{ session('success') }}
</div>
@endif

@if (session('error'))
<div class="alert alert-danger mb-3">
    {{ session('error') }}
</div>
@endif

<div class="card">
    <div class="card-body p-0">
        <div id="dendaTable">
            @include('admin.denda.partials.table')
        </div>
    </div>
</div>

@push('scripts')
<script>
let debounceTimer = null;

function getPerPage() {
    return document.getElementById('per_page')?.value ?? 10;
}

function fetchDenda(page = 1) {
    const params = {
        search: document.getElementById('search').value,
        status_denda: document.getElementById('status_denda').value,
        direction: document.getElementById('direction').value,
        per_page: getPerPage(),
        page: page
    };

    const query = new URLSearchParams(params).toString();

    fetch(`{{ route('admin.denda.index') }}?${query}`, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(res => res.text())
        .then(html => {
            document.getElementById('dendaTable').innerHTML = html;
            bindPagination();
        });
}

function bindPagination() {
    document.querySelectorAll('#dendaTable .pagination a').forEach(link => {
        link.onclick = function(e) {
            e.preventDefault();
            const page = new URL(this.href).searchParams.get('page');
            fetchDenda(page);
        };
    });

    document.getElementById('per_page')?.addEventListener('change', () => fetchDenda(1));
}

document.addEventListener('input', e => {
    if (['search', 'status_denda', 'direction'].includes(e.target.id)) {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(() => fetchDenda(1), 400);
    }
});

document.addEventListener('DOMContentLoaded', bindPagination);
</script>
@endpush
@endsection