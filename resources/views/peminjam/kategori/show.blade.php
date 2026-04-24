@extends('layouts.app')

@section('title', 'Daftar Buku')

@section('content')

<style>
:root {
    --card: #111111;
    --input: #0f0f0f;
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

/* INPUT FIX (INI YANG PERBAIKI TEKS HILANG) */
.form-control,
.form-select {
    background: var(--input) !important;
    border: 1px solid var(--border) !important;
    color: var(--text-main) !important;
}

/* PLACEHOLDER */
.form-control::placeholder {
    color: #6b7280 !important;
}

/* FOCUS */
.form-control:focus,
.form-select:focus {
    background: var(--input) !important;
    border-color: rgba(255,255,255,0.15) !important;
    box-shadow: none !important;
}

/* AUTOFILL FIX */
input:-webkit-autofill,
input:-webkit-autofill:focus {
    -webkit-box-shadow: 0 0 0px 1000px var(--input) inset !important;
    -webkit-text-fill-color: var(--text-main) !important;
}

/* BUTTON (BIAR TIDAK TERANG) */
.btn-secondary {
    background: #1f2937 !important;
    border: 1px solid var(--border) !important;
    color: var(--text-main) !important;
}

.btn-secondary:hover {
    background: #374151 !important;
    color: #ffffff !important;
}

/* LABEL */
.form-label {
    color: var(--text-muted);
    font-size: 12px;
}
</style>

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h3 class="mb-1">Daftar Buku</h3>
        <p class="mb-0 text-muted">{{ $kategori->nama_kategori }}</p>
    </div>

    <a href="{{ route('peminjam.kategori.index') }}" class="btn btn-secondary">
        Kembali
    </a>
</div>

<div class="card mb-3">
    <div class="card-body d-flex flex-wrap gap-3 align-items-end">

        <div>
            <label class="form-label small">Cari Buku</label>
            <input type="text" id="search" class="form-control" placeholder="Cari buku..."
                value="{{ request('search') }}">
        </div>

        <div>
            <label class="form-label small">Data per halaman</label>
            <select id="perPage" class="form-select">
                @foreach([4,8,12,16] as $size)
                <option value="{{ $size }}" @selected($perPage==$size)>{{ $size }}</option>
                @endforeach
            </select>
        </div>

    </div>
</div>

@if($bukus->isEmpty())
<div class="text-center text-muted py-5">
    Tidak ada buku pada kategori ini
</div>
@else
<div class="card">
    <div class="card-body">
        <div id="buku-container">
            @include('peminjam.kategori._buku_list')
        </div>
    </div>
</div>
@endif

<script>
let debounce;

function fetchBuku(url = null) {
    const search = document.getElementById('search').value;
    const perPage = document.getElementById('perPage').value;

    let endpoint;

    if (url) {
        const u = new URL(url);

        u.searchParams.set('search', search);
        u.searchParams.set('per_page', perPage);

        if (u.searchParams.get('per_page') != perPage) {
            u.searchParams.set('page', 1);
        }

        endpoint = u.toString();
    } else {
        endpoint = `{{ route('peminjam.kategori.show', $kategori) }}?search=${search}&per_page=${perPage}&page=1`;
    }

    fetch(endpoint, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(res => res.text())
        .then(html => {
            const container = document.getElementById('buku-container');
            container.style.opacity = 0.5;

            setTimeout(() => {
                container.innerHTML = html;
                container.style.opacity = 1;
            }, 150);
        });
}

document.getElementById('search').addEventListener('input', () => {
    clearTimeout(debounce);
    debounce = setTimeout(fetchBuku, 300);
});

document.getElementById('perPage').addEventListener('change', () => {
    fetchBuku();
});

document.addEventListener('click', function(e) {
    const link = e.target.closest('.pagination a');
    if (link) {
        e.preventDefault();
        fetchBuku(link.href);
    }
});
</script>
@endsection