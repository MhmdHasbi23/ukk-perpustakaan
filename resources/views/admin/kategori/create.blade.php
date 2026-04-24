@extends('layouts.app')

@section('title', 'Tambah Kategori Buku')

@section('content')

<style>
.card {
    background: #111111 !important;
    border: 1px solid rgba(255,255,255,0.08);
    color: #e5e7eb;
    border-radius: 12px;
}

.form-label {
    color: #e2e8f0; /* Warna lebih terang agar terlihat jelas */
    font-size: 13px;
    font-weight: 500;
    margin-bottom: 8px;
}

.form-control {
    background: #0f0f0f !important;
    border: 1px solid rgba(255,255,255,0.12) !important;
    color: #e5e7eb !important;
    border-radius: 8px;
}

/* 🛡️ FIX: Mencegah perubahan warna saat Autofill Browser */
.form-control:-webkit-autofill,
.form-control:-webkit-autofill:hover, 
.form-control:-webkit-autofill:focus {
    -webkit-text-fill-color: #e5e7eb !important;
    -webkit-box-shadow: 0 0 0px 1000px #0f0f0f inset !important;
    transition: background-color 5000s ease-in-out 0s;
}

.form-control:focus {
    border-color: #3b82f6 !important;
    box-shadow: 0 0 0 3px rgba(59,130,246,0.2) !important;
    background: #0f0f0f !important;
}

/* 🔥 BUTTON PRIMARY (SIMPAN) */
.btn-primary {
    background: linear-gradient(135deg, #2563eb, #3b82f6);
    border: none;
    color: #fff;
    font-weight: 500;
    padding: 10px 20px;
    transition: all 0.25s ease;
}

/* HOVER */
.btn-primary:hover {
    transform: translateY(-1px);
    box-shadow: 0 6px 18px rgba(59,130,246,0.25);
    background: linear-gradient(135deg, #1d4ed8, #2563eb);
    color: #fff;
}

/* 🔥 BUTTON SECONDARY (BATAL) */
.btn-secondary {
    background: #1a1a1a !important;
    border: 1px solid rgba(255,255,255,0.1) !important;
    color: #e5e7eb !important;
    padding: 10px 20px;
    transition: all 0.2s ease;
}

/* HOVER */
.btn-secondary:hover {
    background: #222 !important;
    color: #ffffff !important;
    transform: translateY(-1px);
}

.alert-danger {
    background-color: rgba(220, 38, 38, 0.1);
    border: 1px solid rgba(220, 38, 38, 0.2);
    color: #fca5a5;
}
</style>

<div class="page-header mb-4">
    <h3 class="mb-1" style="color: #ffffff;">Tambah Kategori Buku</h3>
    <p class="mb-0" style="color: #9ca3af;">Tambahkan kategori buku baru ke dalam sistem</p>
</div>

@if ($errors->any())
<div class="alert alert-danger mb-3">
    <ul class="mb-0">
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="card shadow-sm">
    <div class="card-body p-4">

        <form id="formKategori" method="POST" action="{{ route('kategori.store') }}">
            @csrf

            <div class="mb-3">
                <label class="form-label">Nama Kategori</label>
                <input type="text" name="nama_kategori"
                    class="form-control @error('nama_kategori') is-invalid @enderror"
                    value="{{ old('nama_kategori') }}" placeholder="Masukkan nama kategori">
            </div>

            <div class="mb-4">
                <label class="form-label">Keterangan</label>
                <textarea name="keterangan" class="form-control" rows="3" placeholder="Tambahkan keterangan (opsional)">{{ old('keterangan') }}</textarea>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" id="btnSubmit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('kategori.index') }}" class="btn btn-secondary">Batal</a>
            </div>

        </form>

    </div>
</div>

@push('scripts')
<script>
$('#formKategori').submit(function() {
    $('#btnSubmit').prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span>Menyimpan...');
});
</script>
@endpush
@endsection