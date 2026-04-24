@extends('layouts.app')

@section('title', 'Detail Peminjaman')

@section('content')
<style>
    .table-modern {
        background: #181818;
        color: #e5e7eb;
        border-radius: 12px;
        overflow: hidden;
    }

    .table-modern thead {
        background: #1f1f1f;
    }

    .table-modern th {
        background: #111111 !important;
        font-weight: 600;
        font-size: 13px;
        border-bottom: 1px solid #2a2a2a;
    }
</style>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="mb-1">Detail Peminjaman Buku</h3>
        <p class="text-muted mb-0">Informasi lengkap peminjaman buku</p>
    </div>

    <a href="{{ route('peminjam.peminjaman.index') }}" class="btn btn-secondary">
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
@endphp

<div class="row g-4">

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

    <div class="col-lg-8">
        <div class="card">
            <div class="card-body">

                <h6 class="fw-semibold mb-3">Informasi Peminjaman</h6>

                <div class="row gy-3">

                    <div class="col-md-6">
                        <label class="form-label small text-muted">Kode</label>
                        <div>{{ $peminjaman->kode_peminjaman }}</div>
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

            </div>
        </div>
    </div>

    <div class="col-12">
        <div class="card">
            <div class="card-body">

                <h6 class="fw-semibold mb-3">Daftar Buku Dipinjam</h6>

                <div class="table-responsive">
                    <table class="table table-modern align-middle">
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
                                <td class="text-muted">
                                    {{ $item->buku->kategoris->nama_kategori ?? '-' }}
                                </td>
                                <td>{{ $item->qty }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>

    <div class="col-12">
        <div class="card">
            <div class="card-body">

                <h6 class="fw-semibold mb-3">Data Pengembalian & Denda</h6>

                @if($peminjaman->pengembalian)

                <div class="row gy-3 mb-3">

                    <div class="col-md-4">
                        <label class="form-label small text-muted">Tanggal Dikembalikan</label>
                        <div>{{ \Carbon\Carbon::parse($peminjaman->pengembalian->tgl_dikembalikan)->format('d M Y') }}
                        </div>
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
                                <th class="text-center">Kondisi Baik</th>
                                <th class="text-center">Kondisi Rusak</th>
                                <th class="text-center">Hilang</th>
                                <th width="150">Denda</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($peminjaman->pengembalian->items as $item)
                            <tr>
                                <td class="fw-medium">
                                    {{ $item->buku->judul ?? '-' }}
                                    <div class="small text-muted">
                                        Total: {{ $item->qty_baik + $item->qty_rusak + $item->qty_hilang }}
                                    </div>
                                </td>

                                <td class="text-center">
                                    <span class="badge bg-success bg-opacity-10 text-success">
                                        {{ $item->qty_baik }}
                                    </span>
                                </td>

                                <td class="text-center">
                                    @if($item->qty_rusak > 0)
                                    <span class="badge bg-warning bg-opacity-10 text-warning">
                                        {{ $item->qty_rusak }}
                                    </span>
                                    @else
                                    <span class="text-muted">0</span>
                                    @endif
                                </td>

                                <td class="text-center">
                                    @if($item->qty_hilang > 0)
                                    <span class="badge bg-danger bg-opacity-10 text-danger">
                                        {{ $item->qty_hilang }}
                                    </span>
                                    @else
                                    <span class="text-muted">0</span>
                                    @endif
                                </td>

                                <td>
                                    Rp {{ number_format($item->denda,0,',','.') }}
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-4 p-3 border-top bg-light bg-opacity-10 rounded">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <div class="fw-semibold text-muted small">TOTAL DENDA YANG HARUS DIBAYAR:</div>
                            <h3 class="text-danger fw-bold mb-0">
                                Rp {{ number_format($peminjaman->total_denda, 0, ',', '.') }}
                            </h3>
                        </div>
                        <div class="col-md-6 text-md-end mt-3 mt-md-0">
                            <div class="mb-1 small text-muted">Status Pembayaran:</div>
                            <span class="badge bg-{{ 
                                $peminjaman->status_denda == 'lunas' ? 'success' : 
                                ($peminjaman->status_denda == 'belum' ? 'danger' : 'secondary') 
                            }} px-3 py-2">
                                {{ strtoupper($peminjaman->status_denda) }}
                            </span>
                        </div>
                    </div>
                </div>

                @else
                <div class="text-center text-muted py-4">
                    <i class="fas fa-info-circle mb-2 d-block"></i>
                    Belum ada data pengembalian. Data denda akan muncul setelah buku dikembalikan.
                </div>
                @endif

            </div>
        </div>
    </div>

    <div class="col-12">
        <div class="card">
            <div class="card-body">

                <h6 class="fw-semibold mb-3">Data Siswa</h6>

                <div class="row gy-3">

                    <div class="col-md-4">
                        <label class="form-label small text-muted">NISN</label>
                        <div>{{ $dataSiswa->nisn ?? '-' }}</div>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label small text-muted">Nama</label>
                        <div>{{ $dataSiswa->nama ?? '-' }}</div>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label small text-muted">Kelas</label>
                        <div>{{ $dataSiswa->kelas ?? '-' }}</div>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label small text-muted">Jurusan</label>
                        <div>{{ $dataSiswa->jurusan ?? '-' }}</div>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label small text-muted">Angkatan</label>
                        <div>{{ $dataSiswa->tahun_angkatan ?? '-' }}</div>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label small text-muted">Tahun Ajaran</label>
                        <div>{{ $dataSiswa->tahun_ajaran ?? '-' }}</div>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label small text-muted">Status</label>
                        <div>
                            <span class="badge bg-info bg-opacity-10 text-info">
                                {{ $dataSiswa->status ?? '-' }}
                            </span>
                        </div>
                    </div>

                </div>

                <hr class="my-4">

                <h6 class="fw-semibold mb-3">Kontak</h6>

                <div class="row gy-3">

                    <div class="col-md-4">
                        <label class="form-label small text-muted">No. HP</label>
                        <div>{{ $profil->no_hp ?? '-' }}</div>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label small text-muted">No. HP Orang Tua</label>
                        <div>{{ $profil->no_hp_ortu ?? '-' }}</div>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label small text-muted">Alamat</label>
                        <div>{{ $profil->alamat ?? '-' }}</div>
                    </div>

                </div>

            </div>
        </div>
    </div>

    @if($peminjaman->status === 'menunggu')
    <div class="col-12 text-end">
        <form id="formBatal" action="{{ route('peminjam.peminjaman.batal', $peminjaman->id) }}" method="POST">
            @csrf
            @method('PATCH')

            <button type="button" id="btnBatal" class="btn btn-danger">
                Batalkan Pengajuan
            </button>
        </form>
    </div>
    @endif

</div>
@endsection

@push('scripts')
<script>
document.getElementById('btnBatal')?.addEventListener('click', function() {
    Swal.fire({
        title: 'Yakin?',
        text: "Pengajuan akan dibatalkan!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        confirmButtonText: 'Ya, batalkan!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('formBatal').submit();
        }
    });
});
</script>
@endpush