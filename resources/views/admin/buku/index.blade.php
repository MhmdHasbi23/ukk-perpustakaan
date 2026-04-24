@extends('layouts.app')

@section('title', 'Data Buku')

@section('content')

<style>
:root {
    --bg: #0b0f19;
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
    color: var(--text-main);
}

/* INPUT */
.form-control, .form-select {
    background: #1a1a1a !important;
    border: 1px solid var(--border) !important;
    color: #f3f4f6 !important; /* 🔥 lebih terang */
    box-shadow: none !important;
    transition: none !important;
}

/* PLACEHOLDER BIAR TERLIHAT */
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

/* 🔥 BUTTON TAMBAH BUKU (UPGRADE) */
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
    background: #1f2937;
    border: 1px solid var(--border);
}

/* TABLE WRAPPER */
#table-data {
    background: var(--card);
}
</style>

<div class="page-header mb-4">
    <h3 class="mb-1">Data Buku</h3>
    <p class="mb-0 text-muted">Kelola data buku perpustakaan secara terpusat</p>
</div>

<div class="card mb-3">
    <div class="card-body d-flex flex-wrap justify-content-between align-items-end gap-3">

        <form onsubmit="return false;" class="d-flex flex-wrap gap-2 align-items-end">

            <div>
                <label class="form-label small">Cari</label>
                <input type="text" id="search" class="form-control" placeholder="Judul / Kode Buku">
            </div>

            <div>
                <label class="form-label small">Kategori</label>
                <select id="kategori" class="form-select">
                    <option value="">Semua</option>
                    @foreach($kategoris as $kategori)
                    <option value="{{ $kategori->id }}">
                        {{ $kategori->nama_kategori }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="form-label small">Urutan</label>
                <select id="order" class="form-select">
                    <option value="desc">Terbaru</option>
                    <option value="asc">Terlama</option>
                </select>
            </div>

        </form>

        <a href="{{ route('buku.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i>
            Tambah Buku
        </a>

    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <div id="table-data">
            @include('admin.buku.partials.table')
        </div>
    </div>
</div>

@push('scripts')
<script>
function loadData(page = 1) {
    $.ajax({
        url: "{{ route('buku.index') }}",
        type: "GET",
        headers: { 'X-Requested-With': 'XMLHttpRequest' },
        data: {
            search: $('#search').val(),
            kategori: $('#kategori').val(),
            order: $('#order').val(),
            per_page: $('#per_page').val(),
            page: page
        },
        success: function(html) {
            $('#table-data').html(html);
        }
    });
}

let typing;
$(document).on('keyup', '#search', function() {
    clearTimeout(typing);
    typing = setTimeout(() => loadData(), 300);
});

$(document).on('change', '#kategori, #order, #per_page', function() {
    loadData();
});

$(document).on('click', '.pagination a', function(e) {
    e.preventDefault();
    const page = new URL(this.href).searchParams.get('page');
    loadData(page);
});

/* DELETE NOTIF */
$(document).on('submit', '.delete-form', function(e) {
    e.preventDefault();

    let form = this;

    Swal.fire({
        title: 'Hapus buku?',
        text: 'Data tidak dapat dikembalikan',
        icon: 'warning',
        background: '#111111',
        color: '#ffffff',
        showCancelButton: true,
        confirmButtonText: 'Hapus',
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#1f2937'
    }).then((result) => {
        if (result.isConfirmed) form.submit();
    });
});

/* SUCCESS NOTIF */
@if(session('success'))
Swal.fire({
    icon: 'success',
    title: 'Berhasil',
    text: '{{ session("success") }}',
    background: '#111111',
    color: '#ffffff',
    confirmButtonColor: '#22c55e',
    timer: 1800,
    showConfirmButton: false
});
@endif

</script>
@endpush
@endsection