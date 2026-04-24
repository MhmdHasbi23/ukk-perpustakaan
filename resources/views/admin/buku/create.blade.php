@extends('layouts.app')

@section('title', 'Tambah Buku')

@section('content')

<style>
:root {
    --card: #111111;
    --border: rgba(255, 255, 255, 0.08);
    --text: #e5e7eb;
    --muted: #9ca3af;
}

/* CARD */
.card {
    background: var(--card) !important;
    border: 1px solid var(--border) !important;
    color: var(--text);
    border-radius: 14px;
}

/* HEADER */
.page-header h3 {
    color: var(--text);
}

.page-header p {
    color: var(--muted) !important;
}

/* INPUT & SELECT (NO BLUE) */
.form-control,
.form-select {
    background: #1a1a1a !important;
    border: 1px solid var(--border) !important;
    color: var(--text) !important;
    box-shadow: none !important;
}

/* REMOVE ALL STATE CHANGES */
.form-control:focus,
.form-control:active,
.form-control:valid,
.form-select:focus,
.form-select:active,
.form-select:valid {
    background: #1a1a1a !important;
    border-color: var(--border) !important;
    box-shadow: none !important;
    color: var(--text) !important;
}

/* AUTOFILL FIX */
input:-webkit-autofill,
input:-webkit-autofill:focus,
input:-webkit-autofill:hover,
textarea:-webkit-autofill,
select:-webkit-autofill {
    -webkit-box-shadow: 0 0 0px 1000px #1a1a1a inset !important;
    -webkit-text-fill-color: var(--text) !important;
    border: 1px solid var(--border) !important;
    transition: background-color 9999s ease-in-out 0s;
}

/* PLACEHOLDER */
.form-control::placeholder {
    color: var(--muted);
}

/* LABEL */
.form-label {
    color: var(--muted);
}

/* 🔥 BUTTON PRIMARY (SIMPAN) */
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

/* 🔥 BUTTON SECONDARY (BATAL) */
.btn-secondary {
    background: #1a1a1a !important;
    border: 1px solid var(--border) !important;
    color: var(--text) !important;
    transition: all 0.2s ease;
}

/* HOVER */
.btn-secondary:hover {
    background: #2a2a2a !important;
    color: #ffffff !important;
    transform: translateY(-1px);
}

/* DISABLED LOOK */
.btn:disabled {
    opacity: 0.6;
}

/* INVALID */
.is-invalid {
    border-color: #dc3545 !important;
}

.invalid-feedback {
    color: #dc3545;
}
</style>

<div class="page-header mb-4">
    <h3 class="mb-1">Tambah Buku</h3>
    <p class="mb-0 text-muted">Tambahkan data buku baru</p>
</div>

<div class="card">
    <div class="card-body">

        <form id="formBuku" action="{{ route('buku.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label">Kategori</label>
                    <select name="id_kategori" class="form-select @error('id_kategori') is-invalid @enderror">
                        <option value="">Pilih kategori</option>
                        @foreach ($kategoris as $kategori)
                        <option value="{{ $kategori->id }}" @selected(old('id_kategori')==$kategori->id)>
                            {{ $kategori->nama_kategori }}
                        </option>
                        @endforeach
                    </select>
                    @error('id_kategori') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Judul Buku</label>
                    <input type="text" name="judul" value="{{ old('judul') }}" placeholder="Contoh: Belajar Laravel"
                        class="form-control @error('judul') is-invalid @enderror">
                    @error('judul') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Penulis</label>
                    <input type="text" name="penulis" value="{{ old('penulis') }}" placeholder="Nama penulis"
                        class="form-control @error('penulis') is-invalid @enderror">
                    @error('penulis') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Penerbit</label>
                    <input type="text" name="penerbit" value="{{ old('penerbit') }}" placeholder="Nama penerbit"
                        class="form-control @error('penerbit') is-invalid @enderror">
                    @error('penerbit') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Tahun Terbit</label>
                    <input type="number" name="tahun_terbit" value="{{ old('tahun_terbit') }}"
                        placeholder="Contoh: 2024" class="form-control @error('tahun_terbit') is-invalid @enderror">
                    @error('tahun_terbit') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Stok</label>
                    <input type="number" name="stok" min="0" value="{{ old('stok') }}"
                        class="form-control @error('stok') is-invalid @enderror">
                    @error('stok') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Denda per Hari (Rp)</label>
                    <input type="number" name="denda_per_hari" min="0" value="{{ old('denda_per_hari') }}"
                        class="form-control @error('denda_per_hari') is-invalid @enderror">
                    @error('denda_per_hari') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-12">
                    <label class="form-label">Gambar Sampul</label>
                    <input type="file" id="gambar" name="gambar"
                        class="form-control @error('gambar') is-invalid @enderror">
                    @error('gambar') <div class="invalid-feedback">{{ $message }}</div> @enderror

                    <img id="preview" class="mt-3 rounded d-none" width="120">
                </div>

            </div>

            <div class="d-flex justify-content-end gap-2 mt-4">
                <a href="{{ route('buku.index') }}" class="btn btn-secondary">Batal</a>
                <button id="btnSubmit" class="btn btn-primary">Simpan</button>
            </div>

        </form>

    </div>
</div>

@push('scripts')
<script>
$('#gambar').change(function() {
    const file = this.files[0];
    if (file) {
        $('#preview').attr('src', URL.createObjectURL(file)).removeClass('d-none');
    }
});

$('#formBuku').submit(function() {
    $('#btnSubmit').prop('disabled', true).html('Menyimpan...');
});
</script>
@endpush
@endsection