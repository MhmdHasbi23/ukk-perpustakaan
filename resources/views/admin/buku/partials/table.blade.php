<style>
/* ================= PURE DARK (NO BLUE AT ALL) ================= */

:root {
    --bg: #0b0f19;
    --card: #111111;
    --header: #161616;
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
    border: 1px solid var(--border);
}

/* TABLE */
.table-modern {
    background: var(--card) !important;
    color: var(--text-main) !important;
    margin: 0;
    width: 100%;
    table-layout: fixed; /* KUNCI: Memaksa tabel muat satu layar */
    min-width: 1000px; /* Batas aman agar data tidak bertumpukan di mobile */
}

/* HEADER */
.table-modern thead th {
    background: var(--header) !important;
    color: var(--text-main) !important;
    border-bottom: 1px solid var(--border) !important;
    font-size: 13px;
    font-weight: 600;
    padding: 15px 12px;
}

/* BODY */
.table-modern tbody tr {
    background: var(--card) !important;
    border-bottom: 1px solid var(--border);
    transition: 0.2s;
}

.table-modern tbody tr:hover {
    background: rgba(255,255,255,0.04) !important;
}

/* CELL */
.table-modern td {
    background: var(--card) !important;
    color: var(--text-main) !important;
    border-color: var(--border) !important;
    padding: 12px;
    white-space: normal !important; /* Memaksa teks melipat ke bawah */
    word-wrap: break-word;
    overflow-wrap: break-word;
    vertical-align: middle;
}

/* TEXT & BADGE */
.text-muted { color: var(--text-muted) !important; }
.badge.bg-light {
    background: #1f2937 !important;
    color: #e5e7eb !important;
    border: 1px solid var(--border);
}

/* BUTTON */
.btn-light {
    background: #1f2937 !important;
    border: 1px solid var(--border) !important;
    color: #e5e7eb !important;
}

/* ALERT */
.alert-success {
    background: #0f1f17 !important;
    color: #d1fae5 !important;
    border: 1px solid #1f7a4d !important;
}

.alert-danger {
    background: #1a0f0f !important;
    color: #fecaca !important;
    border: 1px solid #7f1d1d !important;
}

/* FORCE REMOVE BOOTSTRAP COLORS */
.table, table, thead, tbody, tr, td, th {
    background-color: transparent !important;
}
</style>

@if(session('error'))
<div class="alert alert-danger mb-3">
    {{ session('error') }}
</div>
@endif

@if(session('success'))
<div class="alert alert-success mb-3">
    {{ session('success') }}
</div>
@endif

<div class="table-responsive">
    <table class="table table-modern align-middle mb-0">
        <thead>
            <tr>
                <th width="50">No</th>
                <th width="70">Cover</th>
                <th width="220">Judul Buku</th>
                <th width="180">Penulis / Penerbit</th>
                <th width="150">Kategori</th>
                <th width="70" class="text-center">Stok</th>
                <th width="130">Denda / Hari</th>
                <th width="130" class="text-center">Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($bukus as $index => $buku)
            <tr>
                <td class="text-muted">
                    {{ ($bukus->currentPage() - 1) * $bukus->perPage() + $index + 1 }}
                </td>

                <td>
                    @if($buku->gambar)
                        <img src="{{ asset('storage/'.$buku->gambar) }}" class="rounded shadow-sm" width="45" height="60"
                            style="object-fit: cover; border: 1px solid var(--border);">
                    @else
                        <div class="rounded bg-dark d-flex align-items-center justify-content-center" width="45" height="60" style="border: 1px solid var(--border); font-size: 10px; color: var(--text-muted);">No Img</div>
                    @endif
                </td>

                <td class="fw-semibold">
                    <div style="color: #ffffff;">{{ $buku->judul }}</div>
                    <small class="text-muted d-block">{{ $buku->kode_buku }}</small>
                </td>

                <td class="text-muted small">
                    <div class="text-white-50 fw-medium">{{ $buku->penulis }}</div>
                    <div class="small opacity-75">{{ $buku->penerbit }} ({{ $buku->tahun_terbit }})</div>
                </td>

                <td class="text-muted">
                    {{-- FIX: Sebelumnya salah variabel $log, sekarang sudah $buku --}}
                    {{ $buku->kategoris->nama_kategori ?? '-' }}
                </td>

                <td class="text-center">
                    <span class="badge bg-light">
                        {{ $buku->stok }}
                    </span>
                </td>

                <td class="fw-medium text-white-50">
                    Rp {{ number_format($buku->denda_per_hari, 0, ',', '.') }}
                </td>

                <td class="text-center">
                    <div class="d-flex justify-content-center gap-1">
                        <a href="{{ route('buku.show',$buku->id) }}" class="btn btn-sm btn-light border" title="Detail">
                            <i class="bi bi-eye"></i>
                        </a>

                        <a href="{{ route('buku.edit',$buku->id) }}" class="btn btn-sm btn-light border" title="Edit">
                            <i class="bi bi-pencil"></i>
                        </a>

                        <form action="{{ route('buku.destroy',$buku->id) }}" method="POST" class="delete-form d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-light border" title="Hapus">
                                <i class="bi bi-trash text-danger"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="text-center text-muted py-5">
                    Data buku belum tersedia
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
            <option value="{{ $size }}" @selected($perPage==$size)>
                {{ $size }}
            </option>
            @endforeach
        </select>
    </div>

    <div>
        {{ $bukus->links('vendor.pagination.custom') }}
    </div>
</div>

@push('scripts')
<script>
    $('#per_page').on('change', function() {
        window.location.href = "{{ url()->current() }}?per_page=" + $(this).val();
    });
</script>
@endpush