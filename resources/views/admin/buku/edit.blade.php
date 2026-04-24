@extends('layouts.app')

@section('title', 'Edit Buku')

@section('content')

<style>
/* ================= DARK CONSISTENT NO BLUE ================= */

:root {
    --card: #111111;
    --input: #1a1a1a; /* 🔥 full hitam */
    --border: rgba(255,255,255,0.08);
    --text-main: #e5e7eb;
    --text-muted: #9ca3af;
}

/* CARD */
.card {
    background: var(--card) !important;
    border: 1px solid var(--border) !important;
    color: var(--text-main) !important;
    border-radius: 14px;
}

/* TEXT */
.page-header h3 {
    color: var(--text-main);
}

.page-header p,
.text-muted {
    color: var(--text-muted) !important;
}

/* INPUT */
.form-control,
.form-select {
    background: var(--input) !important;
    color: var(--text-main) !important;
    border: 1px solid var(--border) !important;
    box-shadow: none !important;
    transition: none !important;
}

/* 🔥 REMOVE SEMUA STATE (INI YANG BIKIN BIRU) */
.form-control:focus,
.form-control:active,
.form-control:valid,
.form-select:focus,
.form-select:active,
.form-select:valid {
    background: var(--input) !important;
    color: var(--text-main) !important;
    border-color: var(--border) !important;
    box-shadow: none !important;
    outline: none !important;
}

/* 🔥 AUTOFILL FIX (INI PENYEBAB UTAMA WARNA BIRU) */
input:-webkit-autofill,
input:-webkit-autofill:hover,
input:-webkit-autofill:focus,
textarea:-webkit-autofill,
select:-webkit-autofill {
    -webkit-box-shadow: 0 0 0px 1000px #1a1a1a inset !important;
    -webkit-text-fill-color: var(--text-main) !important;
    border: 1px solid var(--border) !important;
    transition: background-color 9999s ease-in-out 0s;
}

/* BUTTON (CLEAN & ELEGANT) */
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

.btn-secondary {
    background: #1a1a1a !important;
    border: 1px solid var(--border) !important;
    color: var(--text-main) !important;
    transition: 0.25s;
}

.btn-secondary:hover {
    background: #2a2a2a !important;
    color: #fff !important;
}

/* REMOVE BLUE CLICK */
.btn-primary:focus,
.btn-secondary:focus,
.btn-primary:active,
.btn-secondary:active {
    box-shadow: none !important;
    outline: none !important;
}

/* IMAGE */
img {
    border: 1px solid var(--border);
}

/* INVALID */
.invalid-feedback {
    color: #f87171;
}
</style>

<div class="page-header mb-4">
    <h3 class="mb-1">Edit Buku</h3>
    <p class="mb-0 text-muted">Perbarui data buku</p>
</div>

<div class="card">
    <div class="card-body">

        <form id="formBuku" action="{{ route('buku.update',$buku->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label">Kategori</label>
                    <select name="id_kategori" class="form-select">
                        @foreach ($kategoris as $kategori)
                        <option value="{{ $kategori->id }}" @selected($buku->id_kategori==$kategori->id)>
                            {{ $kategori->nama_kategori }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Judul Buku</label>
                    <input type="text" name="judul" value="{{ old('judul', $buku->judul) }}"
                        class="form-control @error('judul') is-invalid @enderror">
                    @error('judul') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Penulis</label>
                    <input type="text" name="penulis" value="{{ old('penulis', $buku->penulis) }}"
                        class="form-control @error('penulis') is-invalid @enderror">
                    @error('penulis') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Penerbit</label>
                    <input type="text" name="penerbit" value="{{ old('penerbit', $buku->penerbit) }}"
                        class="form-control @error('penerbit') is-invalid @enderror">
                    @error('penerbit') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Tahun Terbit</label>
                    <input type="number" name="tahun_terbit" value="{{ old('tahun_terbit', $buku->tahun_terbit) }}"
                        class="form-control @error('tahun_terbit') is-invalid @enderror">
                    @error('tahun_terbit') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Stok</label>
                    <input type="number" name="stok" min="0" value="{{ old('stok',$buku->stok) }}" class="form-control">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Denda per Hari</label>
                    <input type="number" name="denda_per_hari" min="0"
                        value="{{ old('denda_per_hari',$buku->denda_per_hari) }}" class="form-control">
                </div>

                <div class="col-12">
                    <label class="form-label">Gambar Sampul (Kosongkan jika tidak diubah)</label>
                    <input type="file" name="gambar" class="form-control">

                    <div class="mt-3">
                        <img src="{{ asset('storage/'.$buku->gambar) }}" width="120" class="rounded">
                    </div>
                </div>

            </div>

            <div class="d-flex justify-content-end gap-2 mt-4">
                <a href="{{ route('buku.index') }}" class="btn btn-secondary">Batal</a>
                <button id="btnSubmit" class="btn btn-primary">Simpan Perubahan</button>
            </div>

        </form>

    </div>
</div>

@push('scripts')
<script>
$('#formBuku').submit(function() {
    $('#btnSubmit').prop('disabled', true).html('Menyimpan...');
});
</script>
@endpush
@endsection