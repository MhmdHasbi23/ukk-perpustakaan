@extends('layouts.app')

@section('title', 'Detail Peminjaman Buku')

@section('content')

<style>
/* ================= GLOBAL DARK ================= */
:root {
    --bg: #0b0f19;
    --card: #111111;
    --soft: #0f172a;
    --border: rgba(255,255,255,0.08);
    --text-main: #e5e7eb;
    --text-muted: #9ca3af;
}

/* PAGE */
body {
    background: var(--bg);
    color: var(--text-main);
}

/* HEADER */
.page-header h3 {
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
}

/* TABLE */
.table {
    background: var(--card) !important;
    color: var(--text-main);
}

.table thead {
    background: var(--soft) !important;
}

.table th {
    background: var(--soft) !important;
    color: var(--text-main);
    border-bottom: 1px solid var(--border);
}

.table td {
    background: var(--card) !important;
    border-color: var(--border);
}

/* NAV TABS (ANTI BIRU) */
.nav-tabs {
    border-bottom: 1px solid var(--border);
}

.nav-tabs .nav-link {
    background: transparent !important;
    border: none !important;
    color: var(--text-muted) !important;
}

.nav-tabs .nav-link.active {
    background: var(--soft) !important;
    color: #fff !important;
    border-radius: 8px;
}

/* BADGE (NO BLUE) */
.badge {
    background: rgba(255,255,255,0.06) !important;
    color: #e5e7eb !important;
}

/* BUTTON (NO BLUE) */
.btn-primary,
.btn-secondary,
.btn-success,
.btn-danger {
    background: #1f2937 !important;
    border: 1px solid var(--border) !important;
    color: #e5e7eb !important;
}

.btn-success {
    background: #065f46 !important;
    color: #d1fae5 !important;
}

.btn-danger {
    background: #7f1d1d !important;
    color: #fee2e2 !important;
}

/* ACTION BAR FIX (INI YANG TADI MASIH PUTIH) */
.position-fixed {
    background: #111111 !important;
    border-top: 1px solid var(--border) !important;
}

/* TEXT PRIMARY REMOVE BLUE */
.text-primary {
    color: #e5e7eb !important;
}

/* SHADOW FIX */
.shadow {
    box-shadow: none !important;
}
</style>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="mb-1">Detail Peminjaman Buku</h3>
        <p class="text-muted mb-0">Informasi lengkap peminjaman buku</p>
    </div>

    <a href="{{ route('admin.peminjaman.index') }}" class="btn btn-secondary">
        Kembali
    </a>
</div>

@php
$user = $peminjaman->user;
$profil = $user->profilSiswa ?? null;
$dataSiswa = $profil->dataSiswa ?? null;

$colors = [
    'menunggu' => 'warning',
    'disetujui' => 'success',
    'ditolak' => 'danger',
    'dibatalkan' => 'secondary',
    'dikembalikan' => 'info',
    'kadaluarsa' => 'dark'
];

$isMenunggu = $peminjaman->status === 'menunggu';
$isExpired = method_exists($peminjaman, 'isExpired') ? $peminjaman->isExpired() : false;
$stokCukup = $peminjaman->items->every(fn($i) => $i->buku->stok >= $i->qty);
@endphp

<div class="row g-4 mb-5">

    <!-- PROFIL -->
    <div class="col-lg-4">
        <div class="card text-center">
            <div class="card-body">
                <img src="{{ $profil && $profil->foto ? asset('storage/'.$profil->foto) : asset('storage/profil/default.png') }}"
                    class="rounded-circle mb-3" width="110" height="110" style="object-fit:cover;">

                <h5 class="fw-semibold mb-1">{{ $user->nama }}</h5>
                <span class="badge mb-2">
                    Siswa / Anggota
                </span>
                <p class="text-muted small mb-0">{{ $user->email }}</p>
            </div>
        </div>
    </div>

    <!-- INFORMASI -->
    <div class="col-lg-8">
        <div class="card h-100">
            <div class="card-body">
                <h6 class="fw-semibold mb-3">Informasi Peminjaman</h6>
                <div class="row gy-3">
                    <div class="col-md-6">
                        <label class="form-label small">Kode</label>
                        <div class="fw-medium">{{ $peminjaman->kode_peminjaman }}</div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small">Status</label>
                        <div>
                            <span class="badge">
                                {{ ucfirst($peminjaman->status) }}
                            </span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small">Tanggal Pinjam</label>
                        <div>{{ $peminjaman->tgl_pinjam->format('d M Y') }}</div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small">Tanggal Kembali</label>
                        <div>{{ $peminjaman->tgl_kembali->format('d M Y') }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- TABEL -->
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h6 class="fw-semibold mb-3">Daftar Buku Dipinjam</h6>
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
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
                                <td>{{ $item->buku->judul }}</td>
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

</div>

<!-- ACTION BAR -->
<div class="position-fixed bottom-0 start-0 end-0 p-3">
    <div class="container d-flex justify-content-between align-items-center">
        <div class="text-muted small">
            @if(!$isMenunggu)
                Status: <span class="fw-semibold">{{ ucfirst($peminjaman->status) }}</span>
            @elseif($isExpired)
                <span class="text-danger fw-semibold">Pengajuan sudah kadaluarsa</span>
            @endif
        </div>

        <div class="d-flex gap-2">
            @if($isMenunggu && !$isExpired)
                @if(!$stokCukup)
                    <button class="btn btn-secondary btn-sm" disabled>Stok Tidak Cukup</button>
                @else
                    <form method="POST" action="{{ route('admin.peminjaman.approve', $peminjaman->id) }}">
                        @csrf
                        <button type="submit" class="btn btn-success btn-sm confirm-action">
                            Setujui
                        </button>
                    </form>
                @endif

                <form method="POST" action="{{ route('admin.peminjaman.reject', $peminjaman->id) }}">
                    @csrf
                    <button type="submit" class="btn btn-danger btn-sm confirm-action">
                        Tolak
                    </button>
                </form>
            @endif
        </div>
    </div>
</div>

@push('scripts')
<script>
$('.confirm-action').click(function(e) {
    e.preventDefault();
    const form = $(this).closest('form');

    Swal.fire({
        title: "Yakin?",
        text: "Tindakan tidak bisa dibatalkan",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya'
    }).then((result) => {
        if (result.isConfirmed) {
            form.submit();
        }
    });
});
</script>
@endpush

@endsection