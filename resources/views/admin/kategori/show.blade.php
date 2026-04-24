@extends('layouts.app')

@section('content')

<style>
:root {
    --card: #111111;
    --border: rgba(255,255,255,0.08);
    --text-main: #e5e7eb;
    --text-muted: #9ca3af;
}

/* HEADER */
h3 {
    color: var(--text-main);
}

.text-muted {
    color: var(--text-muted) !important;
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

/* VALUE TEXT */
.fw-semibold {
    color: var(--text-main);
}

/* BUTTON */
.btn-secondary {
    background: #1a1a1a !important;
    border: 1px solid var(--border) !important;
    color: var(--text-main);
}

.btn-secondary:hover {
    background: #222 !important;
    color: #fff;
}
</style>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="mb-1">Detail Kategori Buku</h3>
        <p class="text-muted mb-0">Informasi lengkap kategori buku</p>
    </div>

    <a href="{{ route('kategori.index') }}" class="btn btn-secondary">
        Kembali
    </a>
</div>

<div class="card">
    <div class="card-body">

        <div class="row gy-3">

            <div class="col-md-6">
                <label class="form-label small text-muted">Nama Kategori</label>
                <div class="fw-semibold">{{ $kategori->nama_kategori }}</div>
            </div>

            <div class="col-md-6">
                <label class="form-label small text-muted">Jumlah Buku</label>
                <div>{{ $kategori->bukus_count }}</div>
            </div>

            <div class="col-12">
                <label class="form-label small text-muted">Keterangan</label>
                <div>{{ $kategori->keterangan ?? '-' }}</div>
            </div>

        </div>

    </div>
</div>

@endsection