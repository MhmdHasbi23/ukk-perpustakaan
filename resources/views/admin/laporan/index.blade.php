@extends('layouts.app')

@section('title','Laporan Peminjaman Buku')

@section('content')

<style>
/* ================= DARK THEME SYNC ================= */

:root {
    --bg: #0b0f19;
    --card: #111111;
    --text-main: #e5e7eb;
    --text-muted: #9ca3af;

    --primary: #3b82f6;
    --primary-glow: rgba(59,130,246,0.4);

    --success: #10b981;
    --success-glow: rgba(16,185,129,0.4);

    --danger: #ef4444;
    --danger-glow: rgba(239,68,68,0.4);
}

/* HEADER */
.page-header h3 {
    font-size: 22px;
    font-weight: 600;
    color: var(--text-main);
}
.page-header p {
    color: var(--text-muted);
    font-size: 13px;
}

/* CARD */
.card {
    background: linear-gradient(145deg, #111111, #0d0d0d) !important;
    border: 1px solid rgba(255,255,255,0.08);
    border-radius: 14px;
    color: var(--text-main);
    box-shadow: 0 10px 25px rgba(0,0,0,0.6);
    transition: .2s;
}
.card:hover {
    transform: translateY(-2px);
    box-shadow: 0 15px 35px rgba(0,0,0,0.75),
                0 0 10px rgba(96,165,250,0.08);
}

/* FORM */
.form-label {
    color: var(--text-muted);
    font-size: 12px;
}

.form-control,
.form-select {
    background: #0d0d0d !important;
    border: 1px solid rgba(255,255,255,0.08);
    color: var(--text-main);
}
.form-control:focus,
.form-select:focus {
    border-color: var(--primary);
    box-shadow: 0 0 0 2px rgba(59,130,246,0.2);
    color: #fff;
}

/* ================= BUTTON UPGRADE ================= */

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

/* PRIMARY */
.btn-primary {
    background: linear-gradient(135deg, #3b82f6, #2563eb);
    border: none;
    color: #fff;
    box-shadow: 0 0 0 rgba(0,0,0,0);
    transition: .2s;
}
.btn-primary:hover {
    transform: translateY(-1px);
}

/* SUCCESS */
.btn-success {
    background: linear-gradient(135deg, #10b981, #059669);
    border: none;
    color: #fff;
    transition: .2s;
}
.btn-success:hover {
    transform: translateY(-1px);
}

/* DANGER */
.btn-danger {
    background: linear-gradient(135deg, #ef4444, #dc2626);
    border: none;
    color: #fff;
    transition: .2s;
}
.btn-danger:hover {
    transform: translateY(-1px);
}

/* LIGHT (RESET) */
.btn-light {
    background: #1a1a1a;
    border: 1px solid rgba(255,255,255,0.1);
    color: var(--text-main);
    transition: .2s;
}
.btn-light:hover {
    background: #222;
    border-color: rgba(255,255,255,0.2);
}

/* SUMMARY */
.summary-box {
    text-align: center;
}
.summary-box small {
    color: var(--text-muted);
}
.summary-box h5 {
    color: #fff;
    font-weight: 700;
}

/* TABLE */
.table-modern {
    color: var(--text-main);
}
.table-modern thead {
    background: #0d0d0d;
}
.table-modern th {
    border-bottom: 1px solid rgba(255,255,255,0.08);
    font-size: 13px;
    color: var(--text-muted);
}
.table-modern td {
    border-bottom: 1px solid rgba(255,255,255,0.05);
    font-size: 14px;
}
.table-modern tr:hover {
    background: rgba(255,255,255,0.03);
}

/* BADGE */
.badge {
    font-size: 11px;
    padding: 6px 10px;
    border-radius: 8px;
}

/* PAGINATION */
.border-top {
    border-color: rgba(255,255,255,0.08) !important;
}

select.form-select-sm {
    background: #0d0d0d;
    color: var(--text-main);
}

</style>

<div class="page-header mb-4">
    <h3 class="mb-1">Laporan Peminjaman Buku</h3>
    <p class="mb-0">Filter dan export riwayat peminjaman buku</p>
</div>

<div class="card mb-3">
    <div class="card-body">

        <form method="GET" class="row g-3">

            <div class="col-md-3">
                <label class="form-label small">Tanggal Berdasarkan</label>
                <select name="date_type" class="form-select">
                    <option value="tgl_pinjam" @selected(request('date_type')=='tgl_pinjam' )>Tanggal Pinjam</option>
                    <option value="tgl_kembali" @selected(request('date_type')=='tgl_kembali' )>Tanggal Kembali</option>
                    <option value="approved_at" @selected(request('date_type')=='approved_at' )>Tanggal Disetujui</option>
                    <option value="tgl_dikembalikan" @selected(request('date_type')=='tgl_dikembalikan' )>Tanggal Pengembalian</option>
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label small">Dari Tanggal</label>
                <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
            </div>

            <div class="col-md-3">
                <label class="form-label small">Sampai Tanggal</label>
                <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
            </div>

            <div class="col-md-3">
                <label class="form-label small">Status</label>
                <select name="status" class="form-select">
                    <option value="">Semua</option>
                    @foreach(['disetujui','dikembalikan','menunggu','ditolak','dibatalkan','kadaluarsa'] as $s)
                    <option value="{{ $s }}" @selected(request('status')==$s)>
                        {{ ucfirst($s) }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label small">Status Denda</label>
                <select name="status_denda" class="form-select">
                    <option value="">Semua</option>
                    <option value="tidak_ada" @selected(request('status_denda')=='tidak_ada' )>Tidak Ada</option>
                    <option value="belum" @selected(request('status_denda')=='belum' )>Belum Lunas</option>
                    <option value="lunas" @selected(request('status_denda')=='lunas' )>Lunas</option>
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label small">Buku</label>
                <select name="buku_id" class="form-select">
                    <option value="">Semua</option>
                    @foreach($bukus as $buku)
                    <option value="{{ $buku->id }}" @selected(request('buku_id')==$buku->id)>
                        {{ $buku->judul }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="col-12 d-flex justify-content-between align-items-end mt-2">
                <div class="d-flex gap-2">
                    <button class="btn btn-primary btn-sm">Terapkan Filter</button>
                    <a href="{{ route('admin.laporan.index') }}" class="btn btn-light btn-sm">Reset</a>
                </div>

                <div class="d-flex gap-2">
                    <a href="{{ route('admin.laporan.pdf', request()->all()) }}" class="btn btn-danger btn-sm">
                        Export PDF
                    </a>
                    <a href="{{ route('admin.laporan.excel', request()->all()) }}" class="btn btn-success btn-sm">
                        Export Excel
                    </a>
                </div>
            </div>

        </form>

    </div>
</div>
<div class="card mb-3">
    <div class="card-body">

        <div class="row">
            <div class="col-md-4 summary-box mb-3">
                <small>Total Transaksi</small>
                <h5>{{ $totalTransaksi }}</h5>
            </div>

            <div class="col-md-4 summary-box mb-3">
                <small>Total Denda</small>
                <h5>Rp {{ number_format($totalDenda,0,',','.') }}</h5>
            </div>

            <div class="col-md-4 summary-box mb-3">
                <small>Peminjaman Telat</small>
                <h5>{{ $totalTelat }}</h5>
            </div>
        </div>

    </div>
</div>

<div class="card">
    <div class="card-body p-0">

        <div class="table-responsive">
            <table class="table table-modern align-middle mb-0">
                <thead>
                    <tr>
                        <th width="60">No</th>
                        <th>Kode</th>
                        <th>Siswa</th>
                        <th>Judul Buku</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Denda</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data as $index => $row)
                    <tr>
                        <td class="text-muted">
                            {{ ($data->currentPage()-1)*$data->perPage()+$index+1 }}
                        </td>

                        <td class="fw-semibold">{{ $row->kode_peminjaman }}</td>

                        <td>{{ $row->user->nama }}</td>

                        <td>
                            @foreach($row->items as $item)
                            <div class="small">
                                {{ $item->buku->judul }} ({{ $item->qty }})
                            </div>
                            @endforeach
                        </td>

                        <td class="text-muted small">
                            {{ $row->tgl_pinjam->format('d M Y') }}<br>
                            s/d {{ $row->tgl_kembali->format('d M Y') }}
                        </td>

                        <td>
                            @php
                            $colors = [
                            'disetujui' => 'success',
                            'dikembalikan' => 'primary',
                            'menunggu' => 'warning',
                            'ditolak' => 'danger',
                            'dibatalkan' => 'secondary',
                            'kadaluarsa' => 'dark'
                            ];
                            @endphp

                            <span class="badge bg-{{ $colors[$row->status] ?? 'secondary' }} bg-opacity-10 text-{{ $colors[$row->status] ?? 'secondary' }}">
                                {{ ucfirst($row->status) }}
                            </span>
                        </td>

                        <td>
                            <div>
                                Rp {{ number_format($row->total_denda,0,',','.') }}
                            </div>
                            <small class="text-muted">
                                {{ strtoupper($row->status_denda) }}
                            </small>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">
                            Tidak ada data ditemukan
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-flex flex-wrap justify-content-between align-items-center p-3 border-top">

            <div class="d-flex align-items-center gap-2">
                <span class="small text-muted">Data per halaman</span>
                <select onchange="location = this.value" class="form-select form-select-sm w-auto">
                    @foreach([5,10,25,50,100] as $size)
                    <option value="{{ request()->fullUrlWithQuery(['per_page'=>$size]) }}"
                        @selected(request('per_page',10)==$size)>
                        {{ $size }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div>
                {{ $data->links('vendor.pagination.custom') }}
            </div>

        </div>

    </div>
</div>

@endsection