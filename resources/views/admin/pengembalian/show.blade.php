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
    color: var(--text-main) !important;
}

.table thead th {
    background: #1a1a1a !important;
    color: var(--text-muted) !important;
    border-bottom: 1px solid var(--border) !important;
    text-transform: uppercase;
    font-size: 11px;
    letter-spacing: 0.5px;
}

.table td {
    border-color: var(--border) !important;
    color: var(--text-main) !important;
}

/* TEXT */
.text-muted {
    color: var(--text-muted) !important;
}

/* ================= PERBAIKAN WARNA TERANG ================= */

/* ALERT WARNING */
.alert-warning {
    background: rgba(245,158,11,0.08) !important;
    border: 1px solid rgba(245,158,11,0.2) !important;
    color: #fbbf24 !important;
}

/* ALERT INFO */
.alert-info {
    background: rgba(59,130,246,0.08) !important;
    border: 1px solid rgba(59,130,246,0.2) !important;
    color: #93c5fd !important;
}

/* BADGE SUCCESS (DIKEMBALIKAN/DISETUJUI) */
.badge.bg-success.bg-opacity-10 {
    background: rgba(16, 185, 129, 0.1) !important;
    color: #34d399 !important;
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
    background: linear-gradient(135deg, #2563eb, #3b82f6) !important;
    border: none !important;
    color: #fff !important;
    font-weight: 500;
    transition: all 0.25s ease;
}

.btn-primary:hover {
    transform: translateY(-1px);
    box-shadow: 0 6px 18px rgba(59,130,246,0.25);
    background: linear-gradient(135deg, #1d4ed8, #2563eb) !important;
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

.form-control::placeholder {
    color: #4b5563 !important;
}

/* STICKY BUTTON */
.sticky-action-bar {
    position: sticky;
    bottom: 0;
    background: rgba(17,17,17,0.95);
    border-top: 1px solid var(--border);
    padding: 15px;
    backdrop-filter: blur(6px);
    z-index: 100;
    margin-top: 20px;
}

hr {
    border-color: var(--border) !important;
    opacity: 1;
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

    <div class="col-lg-4">
        <div class="card text-center">
            <div class="card-body py-4">
                <img src="{{ $profil && $profil->foto ? asset('storage/'.$profil->foto) : asset('storage/profil/default.png') }}"
                    class="rounded-circle mb-3 border border-secondary" width="110" height="110" style="object-fit:cover;">

                <h5 class="fw-semibold mb-1">{{ $user->nama }}</h5>

                <span class="badge bg-warning mb-2">
                    Siswa / Anggota
                </span>

                <p class="text-muted small mb-0">{{ $user->email }}</p>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card h-100">
            <div class="card-body">
                <h6 class="fw-semibold mb-3">Informasi Peminjaman</h6>

                <div class="row gy-3">
                    <div class="col-md-6">
                        <label class="form-label small text-muted">Kode Peminjaman</label>
                        <div class="fw-medium text-info">{{ $peminjaman->kode_peminjaman }}</div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small text-muted">Status</label>
                        <div>
                            <span class="badge bg-{{ $colors[$peminjaman->status] ?? 'secondary' }} bg-opacity-10 text-{{ $colors[$peminjaman->status] ?? 'secondary' }}">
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
                                <td><span class="badge bg-secondary">{{ $item->qty }}</span></td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    @if(!$peminjaman->pengembalian)
    <div class="col-12">
        <form id="formPengembalian" method="POST" action="{{ route('admin.pengembalian.store',$peminjaman->id) }}">
            @csrf
            <div class="card">
                <div class="card-body">
                    <div class="alert alert-info">
                        Isi kondisi buku dengan benar:
                        <ul class="mb-0">
                            <li>Total (Baik + Rusak + Hilang) harus sama dengan jumlah</li>
                            <li>Jika ada rusak/hilang → wajib isi denda</li>
                        </ul>
                    </div>

                    <h6 class="fw-semibold mb-3">Input Kondisi Pengembalian</h6>
                    <div class="table-responsive">
                        <table class="table table-modern align-middle">
                            <thead>
                                <tr>
                                    <th>Judul Buku</th>
                                    <th width="100">Qty</th>
                                    <th width="180">Kondisi (Jumlah)</th>
                                    <th width="200">Denda</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($peminjaman->items as $item)
                                <tr class="row-item">
                                    <td class="fw-medium">{{ $item->buku->judul }}</td>
                                    <td class="qty-max fw-bold">{{ $item->qty }}</td>
                                    <td>
                                        <div class="d-flex flex-column gap-1">
                                            <input type="number" name="qty_baik[{{ $item->id }}]" class="form-control qty-input" placeholder="Baik" min="0" max="{{ $item->qty }}">
                                            <input type="number" name="qty_rusak[{{ $item->id }}]" class="form-control qty-input qty-rusak" placeholder="Rusak" min="0" max="{{ $item->qty }}">
                                            <input type="number" name="qty_hilang[{{ $item->id }}]" class="form-control qty-input qty-hilang" placeholder="Hilang" min="0" max="{{ $item->qty }}">
                                        </div>
                                        <small class="text-danger error-msg d-none"></small>
                                    </td>
                                    <td>
                                        <input type="text" name="denda_rusak[{{ $item->id }}]" class="form-control denda-rusak mb-2" placeholder="Denda rusak">
                                        <input type="text" name="denda_hilang[{{ $item->id }}]" class="form-control denda-hilang" placeholder="Denda hilang">
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </form>
    </div>
    @endif

    @if($peminjaman->pengembalian)
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h6 class="fw-semibold mb-3">Data Pengembalian</h6>
                <div class="row gy-3 mb-3">
                    <div class="col-md-4">
                        <label class="form-label small text-muted">Tanggal Dikembalikan</label>
                        <div>{{ \Carbon\Carbon::parse($peminjaman->pengembalian->tgl_dikembalikan)->format('d M Y') }}</div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small text-muted">Hari Telat</label>
                        <div>{{ $peminjaman->pengembalian->hari_telat }} hari</div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small text-muted">Denda Telat</label>
                        <div>Rp {{ number_format($peminjaman->pengembalian->denda_telat,0,',','.') }}</div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-modern align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Judul Buku</th>
                                <th width="80">Qty</th>
                                <th width="120">Kondisi</th>
                                <th width="150">Denda</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($peminjaman->pengembalian->items as $item)
                            <tr>
                                <td>{{ $item->buku->judul }}</td>
                                <td>{{ $item->qty }}</td>
                                <td>
                                    @php
                                    $color = $item->kondisi == 'baik' ? 'success' : ($item->kondisi == 'rusak' ? 'warning' : 'danger');
                                    @endphp
                                    <span class="badge bg-{{ $color }} bg-opacity-10 text-{{ $color }}">
                                        {{ ucfirst($item->kondisi) }}
                                    </span>
                                </td>
                                <td>Rp {{ number_format($item->denda,0,',','.') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-4 p-3 rounded bg-dark border border-danger">
                    <span class="text-muted">Total Denda:</span>
                    <h4 class="text-danger fw-bold mb-0">Rp {{ number_format($peminjaman->total_denda,0,',','.') }}</h4>
                </div>
            </div>
        </div>
    </div>
    @endif

    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h6 class="fw-semibold mb-3">Data Siswa</h6>
                <div class="row gy-3">
                    <div class="col-md-4"><label class="small text-muted d-block">NISN</label>{{ $dataSiswa->nisn ?? '-' }}</div>
                    <div class="col-md-4"><label class="small text-muted d-block">Nama</label>{{ $dataSiswa->nama ?? '-' }}</div>
                    <div class="col-md-4"><label class="small text-muted d-block">Kelas</label>{{ $dataSiswa->kelas ?? '-' }}</div>
                    <div class="col-md-4"><label class="small text-muted d-block">Jurusan</label>{{ $dataSiswa->jurusan ?? '-' }}</div>
                    <div class="col-md-4"><label class="small text-muted d-block">Angkatan</label>{{ $dataSiswa->tahun_angkatan ?? '-' }}</div>
                    <div class="col-md-4"><label class="small text-muted d-block">Tahun Ajaran</label>{{ $dataSiswa->tahun_ajaran ?? '-' }}</div>
                </div>
                <hr class="my-4">
                <h6 class="fw-semibold mb-3">Kontak</h6>
                <div class="row gy-3">
                    <div class="col-md-4"><label class="small text-muted d-block">No. HP</label>{{ $profil->no_hp ?? '-' }}</div>
                    <div class="col-md-4"><label class="small text-muted d-block">No. HP Ortu</label>{{ $profil->no_hp_ortu ?? '-' }}</div>
                    <div class="col-md-4"><label class="small text-muted d-block">Alamat</label>{{ $profil->alamat ?? '-' }}</div>
                </div>
            </div>
        </div>
    </div>
</div>

@if(!$peminjaman->pengembalian)
<div class="sticky-action-bar">
    <div class="container-fluid d-flex justify-content-end gap-2">
        <button type="button" onclick="confirmSubmit()" class="btn btn-primary px-4">
            Konfirmasi Pengembalian
        </button>
    </div>
</div>
@endif

<script>
function formatRupiah(angka) {
    return angka.replace(/\D/g, '').replace(/\B(?=(\d{3})+(?!\d))/g, '.');
}

function parseRupiah(value) {
    return parseInt(value.replace(/\./g, '')) || 0;
}

document.querySelectorAll('.denda-rusak, .denda-hilang').forEach(input => {
    input.addEventListener('input', function() {
        this.value = formatRupiah(this.value);
    });
});

document.querySelectorAll('.row-item').forEach(row => {
    const inputs = row.querySelectorAll('.qty-input');
    inputs.forEach(input => {
        input.addEventListener('input', () => validateRow(row));
    });
});

function validateRow(row) {
    const qtyInputs = row.querySelectorAll('.qty-input');
    const maxQty = parseInt(row.querySelector('.qty-max').innerText);
    let total = 0;
    qtyInputs.forEach(i => total += parseInt(i.value || 0));

    const rusak = row.querySelector('.qty-rusak');
    const hilang = row.querySelector('.qty-hilang');
    const dendaRusak = row.querySelector('.denda-rusak');
    const dendaHilang = row.querySelector('.denda-hilang');
    const errorEl = row.querySelector('.error-msg');

    let error = '';
    if (total !== maxQty) {
        error = 'Total harus = ' + maxQty;
    } else if (rusak.value > 0 && parseRupiah(dendaRusak.value) <= 0) {
        error = 'Denda rusak wajib diisi';
    } else if (hilang.value > 0 && parseRupiah(dendaHilang.value) <= 0) {
        error = 'Denda hilang wajib diisi';
    }

    if (error) {
        row.style.background = "rgba(220, 38, 38, 0.05)";
        errorEl.classList.remove('d-none');
        errorEl.innerText = error;
        return false;
    } else {
        row.style.background = "transparent";
        errorEl.classList.add('d-none');
        return true;
    }
}

function confirmSubmit() {
    let valid = true;
    document.querySelectorAll('.row-item').forEach(row => {
        if (!validateRow(row)) valid = false;
    });

    if (!valid) {
        Swal.fire({
            icon: 'error',
            title: 'Oops...',
            text: 'Periksa kembali input jumlah dan denda!',
            background: '#111',
            color: '#fff',
            confirmButtonColor: '#2563eb'
        });
        return;
    }

    Swal.fire({
        title: 'Selesaikan Pengembalian?',
        text: "Data tidak bisa diubah setelah disimpan",
        icon: 'warning',
        showCancelButton: true,
        background: '#111',
        color: '#fff',
        confirmButtonText: 'Ya, simpan',
        cancelButtonText: 'Batal',
        confirmButtonColor: '#2563eb',
        cancelButtonColor: '#1f2937'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('formPengembalian').submit();
        }
    });
}
</script>

@endsection