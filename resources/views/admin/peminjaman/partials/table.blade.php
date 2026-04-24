<style>
/* ================= DARK TABLE CONSISTENT ================= */

:root {
    --bg: #0b0f19;
    --card: #111111;
    --soft: #0f172a;
    --border: rgba(255,255,255,0.08);
    --text-main: #e5e7eb;
    --text-muted: #9ca3af;
}

/* CONTAINER */
.table-responsive {
    background: var(--card);
    border-radius: 14px;
    overflow-x: auto; /* Memungkinkan scroll horizontal jika layar sangat kecil */
    overflow-y: visible;
    border: 1px solid var(--border);
}

/* TABLE */
table.table {
    background: var(--card) !important;
    color: var(--text-main) !important;
    margin: 0;
    width: 100%;
    table-layout: fixed; /* KUNCI: Memaksa tabel muat satu layar */
    min-width: 850px; /* Batas minimum agar data tidak bertumpukan di mobile */
}

/* HEADER */
table thead {
    background: var(--soft) !important;
}

table thead th {
    background: var(--soft) !important;
    color: var(--text-main) !important;
    border-bottom: 1px solid var(--border) !important;
    font-size: 13px;
    padding: 15px 12px;
    font-weight: 600;
}

/* BODY */
table tbody tr {
    background: var(--card) !important;
    border-bottom: 1px solid var(--border);
}

/* HOVER (NO BLUE) */
table tbody tr:hover {
    background: rgba(255,255,255,0.04) !important;
}

/* CELL */
table td {
    background: var(--card) !important;
    border-color: var(--border) !important;
    color: var(--text-main) !important;
    padding: 12px;
    
    /* PENTING: Membuat teks melipat ke bawah */
    white-space: normal !important;
    word-wrap: break-word;
    overflow-wrap: break-word;
    vertical-align: middle;
}

/* TEXT */
.text-muted {
    color: var(--text-muted) !important;
}

/* BADGE BASE */
.badge {
    padding: 6px 12px;
    font-size: 11px;
    border-radius: 999px;
    font-weight: 500;
    display: inline-block;
}

/* ================= STATUS BADGE CUSTOM ================= */
.badge-warning {
    background: rgba(253, 230, 138, 0.1) !important;
    color: #fde68a !important;
    border: 1px solid rgba(253, 230, 138, 0.2);
}

.badge-success {
    background: rgba(134, 239, 172, 0.1) !important;
    color: #86efac !important;
    border: 1px solid rgba(134, 239, 172, 0.2);
}

.badge-danger {
    background: rgba(252, 165, 165, 0.1) !important;
    color: #fca5a5 !important;
    border: 1px solid rgba(252, 165, 165, 0.2);
}

.badge-secondary {
    background: rgba(156, 163, 175, 0.1) !important;
    color: #9ca3af !important;
    border: 1px solid rgba(156, 163, 175, 0.2);
}

.badge-info {
    background: rgba(125, 211, 252, 0.1) !important;
    color: #7dd3fc !important;
    border: 1px solid rgba(125, 211, 252, 0.2);
}

.badge-dark {
    background: rgba(75, 85, 99, 0.2) !important;
    color: #d1d5db !important;
    border: 1px solid rgba(75, 85, 99, 0.3);
}

/* BUTTON AKSI */
.btn-light {
    background: #1f2937 !important;
    border: 1px solid var(--border) !important;
    color: var(--text-main) !important;
    transition: 0.2s;
}

.btn-light:hover {
    background: #374151 !important;
    color: #ffffff !important;
}

/* PAGINATION & SELECT */
.form-select {
    background: var(--soft) !important;
    border: 1px solid var(--border) !important;
    color: var(--text-main) !important;
}

/* REMOVE BOOTSTRAP STRIPE */
.table-striped > tbody > tr:nth-of-type(odd) {
    background: var(--card) !important;
}
</style>

<div class="table-responsive">
    <table class="table table-modern align-middle mb-0">
        <thead>
            <tr>
                {{-- Mengatur lebar kolom agar seimbang --}}
                <th width="50">No</th>
                <th width="140">Kode</th>
                <th>Siswa</th> {{-- Nama siswa fleksibel --}}
                <th width="130">Tgl Pinjam</th>
                <th width="130">Tgl Kembali</th>
                <th width="130">Status</th>
                <th width="80" class="text-center">Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($peminjamans as $index => $p)

            @php
            $colors = [
                'menunggu' => 'warning',
                'disetujui' => 'success',
                'ditolak' => 'danger',
                'dibatalkan' => 'secondary',
                'dikembalikan' => 'info',
                'kadaluarsa' => 'dark'
            ];
            @endphp

            <tr>
                <td class="text-muted">
                    {{ ($peminjamans->currentPage() - 1) * $peminjamans->perPage() + $index + 1 }}
                </td>

                <td class="fw-semibold text-white-50 small">{{ $p->kode_peminjaman }}</td>

                <td>
                    <div class="fw-medium text-white">{{ $p->user->profilSiswa->dataSiswa->nama ?? $p->user->nama ?? '-' }}</div>
                </td>

                <td class="text-muted small">
                    {{ $p->tgl_pinjam->format('d M Y') }}
                </td>

                <td class="text-muted small">
                    {{ $p->tgl_kembali->format('d M Y') }}
                </td>

                <td>
                    <span class="badge badge-{{ $colors[$p->status] ?? 'secondary' }}">
                        {{ ucfirst($p->status) }}
                    </span>
                </td>

                <td class="text-center">
                    <a href="{{ route('admin.peminjaman.show',$p->id) }}" class="btn btn-sm btn-light" title="Detail">
                        <i class="bi bi-eye"></i>
                    </a>
                </td>
            </tr>

            @empty
            <tr>
                <td colspan="7" class="text-center text-muted py-5">
                    Tidak ada data peminjaman buku
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="d-flex flex-wrap justify-content-between align-items-center p-3 border-top" style="background: var(--card); border-bottom-left-radius: 14px; border-bottom-right-radius: 14px;">

    <div class="d-flex align-items-center gap-2 mb-2 mb-md-0">
        <span class="small text-muted">Show</span>
        <select id="per_page" class="form-select form-select-sm w-auto">
            @foreach([5,10,25,50,100] as $size)
            <option value="{{ $size }}" @selected($peminjamans->perPage() == $size)>
                {{ $size }}
            </option>
            @endforeach
        </select>
    </div>

    <div>
        {{ $peminjamans->links('vendor.pagination.custom') }}
    </div>

</div>

@push('scripts')
<script>
    $('#per_page').on('change', function() {
        window.location.href = "{{ url()->current() }}?per_page=" + $(this).val();
    });
</script>
@endpush