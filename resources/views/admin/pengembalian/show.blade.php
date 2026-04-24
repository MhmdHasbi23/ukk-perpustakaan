@extends('layouts.app')

@section('title', 'Detail Pengembalian')

@section('content')

<style>
:root {
    --bg: #0b0f19;
    --card: #111111;
    --border: rgba(255,255,255,0.08);
    --text-main: #e5e7eb;
    --text-muted: #9ca3af;
}

/* GLOBAL TEXT */
body {
    color: var(--text-main);
}

/* CARD */
.card {
    background: var(--card) !important;
    border: 1px solid var(--border) !important;
    border-radius: 14px;
    color: var(--text-main);
}

/* TABLE */
.table-modern,
.table {
    background: #111111 !important;
    color: var(--text-main);
}

.table thead th {
    border-bottom: 1px solid var(--border);
}

.table td {
    border-color: var(--border);
}

/* TEXT */
.text-muted {
    color: var(--text-muted) !important;
}

/* ================= PERBAIKAN WARNA TERANG ================= */

/* ALERT WARNING (yang kuning terlalu terang) */
.alert-warning {
    background: rgba(245,158,11,0.08) !important;
    border: 1px solid rgba(245,158,11,0.2) !important;
    color: #fbbf24 !important;
}

/* ALERT INFO (yang biru muda terlalu terang) */
.alert-info {
    background: rgba(59,130,246,0.08) !important;
    border: 1px solid rgba(59,130,246,0.2) !important;
    color: #93c5fd !important;
}

/* BADGE WARNING */
.badge.bg-warning {
    background: rgba(245,158,11,0.12) !important;
    color: #fbbf24 !important;
}

/* BADGE INFO */
.badge.bg-info {
    background: rgba(59,130,246,0.12) !important;
    color: #93c5fd !important;
}

/* BUTTON */
.btn-secondary {
    background: #1f2937 !important;
    border: 1px solid var(--border) !important;
    color: var(--text-main) !important;
}

.btn-secondary:hover {
    background: #374151 !important;
}

/* BUTTON PRIMARY (KONFIRMASI) */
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

/* INPUT */
.form-control {
    background: #0f0f0f !important;
    border: 1px solid var(--border) !important;
    color: var(--text-main) !important;
}

.form-control:focus {
    border-color: rgba(255,255,255,0.15) !important;
    box-shadow: none !important;
}

/* STICKY BUTTON */
.sticky-action-bar {
    position: sticky;
    bottom: 0;
    background: rgba(17,17,17,0.95);
    border-top: 1px solid var(--border);
    padding: 10px;
    backdrop-filter: blur(6px);
}
</style>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="mb-1">Detail Pengembalian Buku</h3>
        <p class="text-muted mb-0">Informasi lengkap proses pengembalian buku</p>
    </div>

    <a href="{{ route('admin.pengembalian.index') }}" class="btn btn-secondary">
        Kembali
    </a>
</div>

@php
$user = $peminjaman->user;
$profil = $user->profilSiswa ?? null;
$dataSiswa = $profil->dataSiswa ?? null;

$colors = [
'disetujui' => 'success',
'dikembalikan' => 'info'
];
@endphp

<div class="row g-4">

    <!-- PROFIL -->
    <div class="col-lg-4">
        <div class="card text-center">
            <div class="card-body">

                <img src="{{ $profil && $profil->foto ? asset('storage/'.$profil->foto) : asset('storage/profil/default.png') }}"
                    class="rounded-circle mb-3" width="110" height="110" style="object-fit:cover;">

                <h5 class="fw-semibold mb-1">{{ $user->nama }}</h5>

                <span class="badge bg-warning bg-opacity-10 text-warning mb-2">
                    Siswa / Anggota
                </span>

                <p class="text-muted small mb-0">{{ $user->email }}</p>

            </div>
        </div>
    </div>

    <!-- INFORMASI PEMINJAMAN -->
    <div class="col-lg-8">
        <div class="card h-100">
            <div class="card-body">

                <h6 class="fw-semibold mb-3">Informasi Peminjaman</h6>

                <div class="row gy-3">

                    <div class="col-md-6">
                        <label class="form-label small text-muted">Kode Peminjaman</label>
                        <div class="fw-medium">{{ $peminjaman->kode_peminjaman }}</div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small text-muted">Status</label>
                        <div>
                            <span
                                class="badge bg-{{ $colors[$peminjaman->status] ?? 'secondary' }} bg-opacity-10 text-{{ $colors[$peminjaman->status] ?? 'secondary' }}">
                                {{ ucfirst($peminjaman->status) }}
                            </span>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small text-muted">Tanggal Pinjam</label>
                        <div>{{ $peminjaman->tgl_pinjam->format('d M Y') }}</div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small text-muted">Tanggal Kembali</label>
                        <div>{{ $peminjaman->tgl_kembali->format('d M Y') }}</div>
                    </div>

                </div>

                @if($hariTelat > 0)
                <div class="alert alert-warning mt-3 mb-0">
                    Terlambat <b>{{ $hariTelat }} hari</b> • Estimasi denda:
                    <b>Rp {{ number_format($estimasiDendaTelat,0,',','.') }}</b>
                </div>
                @endif

            </div>
        </div>
    </div>

    <!-- BUKU -->
    <div class="col-12">
        <div class="card">
            <div class="card-body">

                <h6 class="fw-semibold mb-3">Daftar Buku Dipinjam</h6>

                <div class="table-responsive">
                    <table class="table table-modern align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Judul Buku</th>
                                <th>Kategori</th>
                                <th width="120">Jumlah</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($peminjaman->items as $item)
                            <tr>
                                <td class="fw-medium">{{ $item->buku->judul }}</td>
                                <td class="text-muted">{{ $item->buku->kategoris->nama_kategori ?? '-' }}</td>
                                <td>{{ $item->qty }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>

    <!-- FORM PENGEMBALIAN -->
    @if(!$peminjaman->pengembalian)
    <div class="col-12">
        <form id="formPengembalian" method="POST" action="{{ route('admin.pengembalian.store',$peminjaman->id) }}">
            @csrf

            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="alert alert-info">
                            Isi kondisi buku dengan benar:
                            <ul class="mb-0">
                                <li>Total (Baik + Rusak + Hilang) harus sama dengan jumlah</li>
                                <li>Jika ada rusak/hilang → wajib isi denda</li>
                            </ul>
                        </div>

                        <h6 class="fw-semibold mb-3">Daftar Buku</h6>

                        <div class="table-responsive">
                            <table class="table table-modern align-middle">
                                <thead>
                                    <tr>
                                        <th>Judul Buku</th>
                                        <th width="100">Qty</th>
                                        <th width="180">Kondisi</th>
                                        <th width="200">Denda</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($peminjaman->items as $item)
                                    <tr class="row-item">
                                        <td class="fw-medium">{{ $item->buku->judul }}</td>
                                        <td class="qty-max">{{ $item->qty }}</td>

                                        <td>
                                            <div class="d-flex flex-column gap-1">
                                                <input type="number" name="qty_baik[{{ $item->id }}]"
                                                    class="form-control qty-input" placeholder="Baik" min="0"
                                                    max="{{ $item->qty }}">

                                                <input type="number" name="qty_rusak[{{ $item->id }}]"
                                                    class="form-control qty-input qty-rusak" placeholder="Rusak" min="0"
                                                    max="{{ $item->qty }}">

                                                <input type="number" name="qty_hilang[{{ $item->id }}]"
                                                    class="form-control qty-input qty-hilang" placeholder="Hilang"
                                                    min="0" max="{{ $item->qty }}">
                                            </div>

                                            <small class="text-danger error-msg d-none"></small>
                                        </td>

                                        <td>
                                            <input type="text" name="denda_rusak[{{ $item->id }}]"
                                                class="form-control denda-rusak mb-2" placeholder="Denda rusak">

                                            <input type="text" name="denda_hilang[{{ $item->id }}]"
                                                class="form-control denda-hilang" placeholder="Denda hilang">
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>
            </div>
        </form>
    </div>
    @endif

    <!-- (SISA CODE TIDAK DIUBAH SAMA SEKALI) -->

</div>

@if(!$peminjaman->pengembalian)
<div class="sticky-action-bar">
    <div class="container-fluid d-flex justify-content-end gap-2">

        <button type="button" onclick="confirmSubmit()" class="btn btn-primary btn-sm">
            Konfirmasi Pengembalian
        </button>

    </div>
</div>
@endif

@endsection