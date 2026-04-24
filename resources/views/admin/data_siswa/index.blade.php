@extends('layouts.app')

@section('title','Data Siswa')

@section('content')

<style>
/* ================= GLOBAL DARK CONSISTENT ================= */

:root {
    --bg: #0b0f19;
    --card: #111111;
    --border: rgba(255,255,255,0.08);
    --text-main: #e5e7eb;
    --text-muted: #9ca3af;
    --primary: #3b82f6;
}

/* HEADER */
.page-header h3 {
    color: var(--text-main);
}

.page-header p {
    color: var(--text-muted);
}

/* CARD FIX TOTAL DARK */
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

/* INPUT & SELECT FIX TOTAL DARK */
.form-control,
.form-select {
    background: #111111 !important;
    border: 1px solid var(--border) !important;
    color: #f1f5f9 !important; /* 🔥 lebih terang */
}

.form-control::placeholder {
    color: #9ca3af;
}

/* ================= BUTTON IMPROVEMENT ================= */

/* PRIMARY (lebih elegan & modern) */
.btn-primary {
    background: linear-gradient(135deg, #2563eb, #3b82f6);
    border: none;
    color: #fff;
    font-weight: 500;
    transition: all 0.25s ease;
}

.btn-primary:hover {
    transform: translateY(-1px);
    box-shadow: 0 6px 18px rgba(59,130,246,0.25);
    background: linear-gradient(135deg, #1d4ed8, #2563eb);
}

/* SECONDARY (dark clean) */
.btn-secondary {
    background: #111111 !important;
    border: 1px solid var(--border) !important;
    color: var(--text-main);
    transition: all 0.25s ease;
}

.btn-secondary:hover {
    background: #1a1a1a !important;
    color: #fff !important;
    border-color: rgba(255,255,255,0.15);
}

/* ALERT FIX DARK TOTAL */
.alert {
    background: #111111 !important;
    border: 1px solid var(--border) !important;
    color: var(--text-main) !important;
}

.alert-success {
    background: rgba(34, 197, 94, 0.08) !important;
    border: 1px solid rgba(34, 197, 94, 0.25) !important;
}

.alert-danger {
    background: rgba(248, 113, 113, 0.08) !important;
    border: 1px solid rgba(248, 113, 113, 0.25) !important;
}

/* SMALL TEXT */
.small {
    color: var(--text-muted);
}

/* TABLE WRAPPER FIX */
#siswa-table {
    background: var(--card);
    border-radius: 14px;
    overflow: hidden;
    border: 1px solid var(--border);
}

/* ALERT LIGHT FIX */
.alert-light {
    background: #111111 !important;
    border: 1px solid var(--border) !important;
    color: var(--text-muted) !important;
}

/* FORM AREA SPACING */
input, select, textarea {
    outline: none !important;
}

/* HOVER CLEAN */
.card:hover {
    box-shadow: 0 10px 30px rgba(0,0,0,0.4);
}
</style>

<div class="page-header mb-4">
    <h3 class="mb-1">Data Siswa</h3>
    <p class="mb-0">Kelola dan sinkronisasi data siswa</p>
</div>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

@if ($errors->any())
<div class="alert alert-danger">
    <ul class="mb-0">
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

@if(session()->has('failures'))
<div class="alert alert-danger">
    <strong>Data gagal diimport:</strong>
    <ul class="mb-0 mt-2">
        @foreach(session('failures') as $failure)
        <li>Baris {{ $failure->row() }}: {{ implode(', ', $failure->errors()) }}</li>
        @endforeach
    </ul>
</div>
@endif

{{-- ================= IMPORT CARD ================= --}}
<div class="card mb-3">
    <div class="card-body">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h6 class="fw-semibold mb-0">Import Data</h6>

            <a href="{{ asset('template/data_siswa_template.xlsx') }}" class="btn btn-secondary">
                Download Template
            </a>
        </div>

        <div class="alert alert-light border small">
            Gunakan template yang tersedia. Data lama akan diperbarui berdasarkan NISN dan
            siswa yang tidak ada dalam file akan menjadi nonaktif.
        </div>

        <form action="{{ route('data_siswa.import') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="row g-2 align-items-end">
                <div class="col-md-5">
                    <label class="form-label small">File Excel</label>
                    <input type="file" name="file" class="form-control">
                </div>

                <div class="col-md-4">
                    <label class="form-label small">Tahun Ajaran</label>
                    <input type="text" name="tahun_ajaran" class="form-control" placeholder="Contoh: 2025/2026">
                </div>

                <div class="col-md-3 d-grid">
                    <button class="btn btn-primary">
                        Import Data
                    </button>
                </div>
            </div>

        </form>
    </div>
</div>

{{-- ================= FILTER CARD ================= --}}
<div class="card mb-3">
    <div class="card-body d-flex flex-wrap justify-content-between align-items-end gap-3">

        <div class="d-flex flex-wrap gap-2 align-items-end">

            <div>
                <label class="form-label small">Cari</label>
                <input id="search" type="text" class="form-control" placeholder="Nama / NISN / kelas">
            </div>

            <div>
                <label class="form-label small">Status</label>
                <select id="status" class="form-select">
                    <option value="">Semua</option>
                    <option value="aktif">Aktif</option>
                    <option value="nonaktif">Nonaktif</option>
                </select>
            </div>

            <div>
                <label class="form-label small">Urutan</label>
                <select id="order" class="form-select">
                    <option value="desc">Terbaru</option>
                    <option value="asc">Terlama</option>
                </select>
            </div>

        </div>

    </div>
</div>

{{-- ================= TABLE ================= --}}
<div class="card">
    <div class="card-body p-0">
        <div id="siswa-table">
            @include('admin.data_siswa.partials.table')
        </div>
    </div>
</div>

@push('scripts')
<script src="{{ asset('js/data-siswa.js') }}"></script>
@endpush

@endsection