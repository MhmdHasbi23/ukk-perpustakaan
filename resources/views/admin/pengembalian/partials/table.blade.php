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
    overflow: hidden;
}

/* TABLE */
table.table {
    background: var(--card) !important;
    color: var(--text-main) !important;
    margin: 0;
    min-width: 800px; /* penting untuk scroll mobile */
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
}

/* BODY */
table tbody tr {
    background: var(--card) !important;
    border-bottom: 1px solid var(--border);
}

/* HOVER */
table tbody tr:hover {
    background: rgba(255,255,255,0.04) !important;
}

/* CELL */
table td {
    background: var(--card) !important;
    border-color: var(--border) !important;
    color: var(--text-main) !important;
}

/* TEXT */
.text-muted {
    color: var(--text-muted) !important;
}

/* BADGE BASE */
.badge {
    padding: 6px 10px;
    font-size: 12px;
    border-radius: 999px;
}

/* ================= STATUS BADGE ================= */
.badge-warning {
    background: rgba(253, 230, 138, 0.15) !important;
    color: #fde68a !important;
}

.badge-success {
    background: rgba(134, 239, 172, 0.15) !important;
    color: #86efac !important;
}

.badge-danger {
    background: rgba(252, 165, 165, 0.15) !important;
    color: #fca5a5 !important;
}

.badge-secondary {
    background: rgba(156, 163, 175, 0.15) !important;
    color: #9ca3af !important;
}

.badge-info {
    background: rgba(125, 211, 252, 0.15) !important;
    color: #7dd3fc !important;
}

.badge-dark {
    background: rgba(75, 85, 99, 0.25) !important;
    color: #d1d5db !important;
}

/* BUTTON */
.btn-light {
    background: #1f2937 !important;
    border: 1px solid var(--border) !important;
    color: var(--text-main) !important;
}

.btn-light:hover {
    background: #374151 !important;
}

/* PAGINATION */
.border-top {
    border-color: var(--border) !important;
}

.form-select {
    background: var(--soft) !important;
    border: 1px solid var(--border) !important;
    color: var(--text-main) !important;
}

/* REMOVE STRIPE */
.table-striped > tbody > tr:nth-of-type(odd) {
    background: var(--card) !important;
}

/* ================= RESPONSIVE ================= */

/* Tablet */
@media (max-width: 992px) {
    table.table {
        font-size: 13px;
    }

    .badge {
        font-size: 11px;
        padding: 5px 8px;
    }
}

/* Mobile */
@media (max-width: 768px) {

    /* scroll halus */
    .table-responsive {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    table.table {
        min-width: 700px;
    }

    table td {
        font-size: 13px;
        white-space: nowrap;
    }

    .btn {
        padding: 4px 8px;
        font-size: 12px;
    }
}

/* Extra Mobile (STACK MODE OPTIONAL) */
@media (max-width: 576px) {

    table thead {
        display: none;
    }

    table.table,
    table tbody,
    table tr,
    table td {
        display: block;
        width: 100%;
    }

    table tr {
        margin-bottom: 14px;
        border: 1px solid var(--border);
        border-radius: 12px;
        padding: 10px;
    }

    table td {
        display: flex;
        justify-content: space-between;
        padding: 6px 0;
        border: none !important;
    }

    table td::before {
        content: attr(data-label);
        font-weight: 600;
        color: var(--text-muted);
    }
}
</style>

<div class="table-responsive">
    <table class="table table-modern align-middle mb-0">
        <thead>
            <tr>
                <th width="60">No</th>
                <th>Kode</th>
                <th>Peminjam</th>
                <th>Buku</th>
                <th>Tanggal Pinjam</th>
                <th>Jatuh Tempo</th>
                <th width="120">Status</th>
                <th width="100" class="text-center">Aksi</th>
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
                <td class="text-muted" data-label="No">
                    {{ ($peminjamans->currentPage()-1) * $peminjamans->perPage() + $index + 1 }}
                </td>

                <td class="fw-medium" data-label="Kode">{{ $p->kode_peminjaman }}</td>

                <td data-label="Peminjam">{{ $p->user->nama }}</td>

                <td class="text-muted small" data-label="Buku">
                    @foreach ($p->items as $item)
                    <div>{{ $item->buku->judul }} ({{ $item->qty }})</div>
                    @endforeach
                </td>

                <td data-label="Tanggal Pinjam">{{ \Carbon\Carbon::parse($p->tgl_pinjam)->format('d M Y') }}</td>

                <td data-label="Jatuh Tempo">{{ \Carbon\Carbon::parse($p->tgl_kembali)->format('d M Y') }}</td>

                <td data-label="Status">
                    <span class="badge badge-{{ $colors[$p->status] ?? 'success' }}">
                        {{ ucfirst($p->status ?? 'Disetujui') }}
                    </span>
                </td>

                <td class="text-center" data-label="Aksi">
                    <a href="{{ route('admin.pengembalian.show', $p->id) }}" class="btn btn-sm btn-light border">
                        <i class="bi bi-eye"></i>
                    </a>
                </td>
            </tr>

            @empty
            <tr>
                <td colspan="8" class="text-center text-muted py-4">
                    Tidak ada data pengembalian buku
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="d-flex flex-wrap justify-content-between align-items-center p-3 border-top">

    <div class="d-flex align-items-center gap-2">
        <span class="small text-muted">Data per halaman</span>
        <select id="per_page" class="form-select form-select-sm w-auto">
            @foreach([5,10,25,50,100] as $size)
            <option value="{{ $size }}" @selected($perPage==$size)>
                {{ $size }}
            </option>
            @endforeach
        </select>
    </div>

    <div>
        {{ $peminjamans->links('vendor.pagination.custom') }}
    </div>

</div>