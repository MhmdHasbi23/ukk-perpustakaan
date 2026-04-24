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
.page-header h3 { color: var(--text-main); }
.page-header p { color: var(--text-muted); }

/* CARD */
.card {
    background: var(--card) !important;
    border: 1px solid var(--border) !important;
    border-radius: 14px;
    color: var(--text-main);
}

/* INPUT */
.form-control, .form-select {
    background: #1a1a1a !important;
    border: 1px solid var(--border) !important;
    color: #f3f4f6 !important; /* 🔥 lebih jelas */
    box-shadow: none !important;
}

/* PLACEHOLDER */
.form-control::placeholder {
    color: #9ca3af !important;
}

/* FIX STATE */
.form-control:focus,
.form-control:active,
.form-control:valid,
.form-select:focus,
.form-select:active,
.form-select:valid {
    background: #1a1a1a !important;
    border-color: var(--border) !important;
    box-shadow: none !important;
    outline: none !important;
}

/* AUTOFILL FIX */
input:-webkit-autofill,
input:-webkit-autofill:hover,
input:-webkit-autofill:focus {
    -webkit-box-shadow: 0 0 0px 1000px #1a1a1a inset !important;
    -webkit-text-fill-color: #f3f4f6 !important;
}

/* 🔥 BUTTON PRIMARY (UPGRADE) */
.btn-primary {
    background: linear-gradient(135deg, #2563eb, #3b82f6);
    border: none;
    color: #fff;
    font-weight: 500;
    transition: all 0.25s ease;
}

/* HOVER */
.btn-primary:hover {
    transform: translateY(-1px);
    box-shadow: 0 6px 18px rgba(59,130,246,0.25);
    background: linear-gradient(135deg, #1d4ed8, #2563eb);
}

/* SECONDARY */
.btn-secondary {
    background: #1a1a1a !important;
    border: 1px solid var(--border);
}

/* ALERT */
.alert {
    background: #0f0f0f !important;
    border: 1px solid var(--border);
    color: var(--text-main);
}
</style>

<div class="page-header mb-4">
    <h3 class="mb-1">Manajemen Kategori Buku</h3>
    <p class="mb-0">Kelola data kategori buku secara terpusat</p>
</div>

<div class="card mb-3">
    <div class="card-body d-flex flex-wrap justify-content-between align-items-end gap-3">

        <form onsubmit="return false;" class="d-flex flex-wrap gap-2 align-items-end">

            <div>
                <label class="form-label small">Cari</label>
                <input type="text" id="search" class="form-control" placeholder="Nama atau keterangan">
            </div>

            <div>
                <label class="form-label small">Urutan</label>
                <select id="direction" class="form-select">
                    <option value="desc">Terbaru</option>
                    <option value="asc">Terlama</option>
                </select>
            </div>

        </form>

        <a href="{{ route('kategori.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i>
            Tambah Kategori Buku
        </a>

    </div>
</div>

@if(session('success'))
<div class="alert alert-success mb-3">
    {{ session('success') }}
</div>
@endif

@if(session('error'))
<div class="alert alert-danger mb-3">
    {{ session('error') }}
</div>
@endif

<div class="card">
    <div class="card-body p-0">
        <div id="kategoriTable">
            @include('admin.kategori.partials.table')
        </div>
    </div>
</div>

@push('scripts')
<script>
let debounceTimer = null;

function fetchKategori(page = 1) {
    const params = {
        search: document.getElementById('search')?.value ?? '',
        direction: document.getElementById('direction')?.value ?? 'desc',
        per_page: document.getElementById('per_page')?.value ?? 10,
        page: page
    };

    const query = new URLSearchParams(params).toString();

    fetch(`{{ route('kategori.index') }}?${query}`, {
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(res => res.text())
    .then(html => {
        document.getElementById('kategoriTable').innerHTML = html;
        bindKategoriEvents();
    });
}

function bindKategoriEvents() {
    document.querySelectorAll('#kategoriTable .pagination a').forEach(link => {
        link.onclick = function(e) {
            e.preventDefault();
            const page = new URL(this.href).searchParams.get('page');
            fetchKategori(page);
        };
    });

    const perPage = document.getElementById('per_page');
    if (perPage) {
        perPage.onchange = () => fetchKategori(1);
    }
}

document.getElementById('search')?.addEventListener('keyup', () => {
    clearTimeout(debounceTimer);
    debounceTimer = setTimeout(() => fetchKategori(1), 400);
});

document.getElementById('direction')?.addEventListener('change', () => fetchKategori(1));

document.addEventListener('DOMContentLoaded', () => {
    bindKategoriEvents();
});

document.addEventListener('click', function(e) {
    if (e.target.closest('.btn-delete')) {
        const btn = e.target.closest('.btn-delete');
        const url = btn.dataset.url;

        Swal.fire({
            title: 'Yakin?',
            text: 'Data tidak dapat dikembalikan',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Hapus',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = url;

                form.innerHTML = `
                    @csrf
                    @method('DELETE')
                `;

                document.body.appendChild(form);
                form.submit();
            }
        });
    }
});
</script>
@endpush
@endsection