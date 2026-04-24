<style>
/* ================= PURE BLACK TABLE FIX ================= */

:root {
    --card: #111111;
    --bg-dark: #0f0f0f;
    --border: rgba(255,255,255,0.08);
    --text-main: #e5e7eb;
    --text-muted: #9ca3af;
}

/* WRAPPER */
.table-responsive {
    background: var(--card) !important;
    border-radius: 14px;
    overflow-x: auto;
    overflow-y: visible;
}

/* TABLE GLOBAL */
table.table,
.table-modern {
    background: var(--card) !important;
    color: var(--text-main) !important;
    width: 100%;
    border-collapse: collapse;
    /* PENTING: Memaksa tabel mengikuti lebar kolom yang ditentukan */
    table-layout: fixed; 
}

/* HEADER */
.table-modern thead th,
table thead th {
    background: #111111 !important;
    color: var(--text-main) !important;
    border-bottom: 1px solid var(--border) !important;
    font-size: 13px;
    font-weight: 600;
    padding: 16px;
}

/* BODY */
.table-modern tbody tr,
table tbody tr {
    background: var(--card) !important;
    border-bottom: 1px solid var(--border) !important;
    transition: 0.2s;
}

/* CELL */
.table-modern td,
table td {
    background: var(--card) !important;
    color: var(--text-main) !important;
    border-color: var(--border) !important;
    padding: 14px 16px;
    
    /* PENTING: Agar teks keterangan pindah ke bawah */
    white-space: normal !important; 
    word-wrap: break-word;
    overflow-wrap: break-word;
    vertical-align: top;
}

/* TEXT & BADGE */
.text-muted {
    color: var(--text-muted) !important;
}

.badge {
    font-size: 12px;
    padding: 6px 10px;
}

/* BUTTON AKSI */
.btn-light {
    background: #1a1a1a !important;
    border: 1px solid var(--border) !important;
    color: var(--text-main) !important;
    transition: 0.2s;
}

/* PAGINATION */
.form-select {
    background: #0f0f0f !important;
    border: 1px solid var(--border) !important;
    color: var(--text-main) !important;
}

.pagination .page-link {
    background: #111111 !important;
    border: 1px solid var(--border) !important;
    color: var(--text-main) !important;
}

.pagination .active .page-link {
    background: #222 !important;
    border-color: var(--border) !important;
}

/* ALERT */
.alert-success {
    background: #0f1f17 !important;
    color: #d1fae5 !important;
    border: 1px solid #1f7a4d !important;
}
</style>

<div class="table-responsive">
    <table class="table table-modern align-middle mb-0">
        <thead>
            <tr>
                <th width="55">No</th>
                <th width="180">Nama Kategori</th>
                <th>Keterangan</th> 
                <th width="120" class="text-center">Jumlah Buku</th>
                <th width="130" class="text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($kategoris as $index => $kategori)
            <tr>
                <td class="text-muted">
                    {{ ($kategoris->currentPage() - 1) * $kategoris->perPage() + $index + 1 }}
                </td>

                <td class="fw-semibold">
                    {{ $kategori->nama_kategori }}
                </td>

                <td class="text-muted small">
                    {{-- Teks akan otomatis turun ke bawah jika terlalu panjang --}}
                    {{ $kategori->keterangan ?? '-' }}
                </td>

                <td class="text-center">
                    <span class="badge bg-primary bg-opacity-10 text-primary">
                        {{ $kategori->bukus_count }}
                    </span>
                </td>

                <td class="text-center">
                    <div class="d-flex justify-content-center gap-1">
                        <a href="{{ route('kategori.show',$kategori->id) }}" class="btn btn-sm btn-light border">
                            <i class="bi bi-eye"></i>
                        </a>
                        <a href="{{ route('kategori.edit', $kategori->id) }}" class="btn btn-sm btn-light border">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <button class="btn btn-sm btn-light border btn-delete"
                            data-url="{{ route('kategori.destroy', $kategori->id) }}">
                            <i class="bi bi-trash text-danger"></i>
                        </button>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center text-muted py-5">
                    Data kategori buku belum tersedia
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="d-flex flex-wrap justify-content-between align-items-center p-3 border-top" style="background: var(--card); border-bottom-left-radius: 14px; border-bottom-right-radius: 14px;">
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
        {{ $kategoris->links('vendor.pagination.custom') }}
    </div>
</div>

@push('scripts')
<script>
    $('#per_page').on('change', function() {
        window.location.href = "{{ route('kategori.index') }}?per_page=" + $(this).val();
    });
</script>
@endpush