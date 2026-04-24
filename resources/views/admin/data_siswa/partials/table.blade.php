<style>
/* ================= PURE BLACK TABLE ================= */

:root {
    --card: #111111;
    --card-2: #0d0d0d;
    --border: rgba(255,255,255,0.08);
    --text-main: #e5e7eb;
    --text-muted: #9ca3af;
}

/* CONTAINER */
.table-responsive {
    background: var(--card) !important;
    border-radius: 14px;
    overflow-x: auto; /* Memungkinkan scroll horizontal jika layar sangat kecil */
    overflow-y: visible;
    border: 1px solid var(--border);
}

/* TABLE */
table.table,
.table-modern {
    background: var(--card) !important;
    color: var(--text-main) !important;
    border-collapse: collapse;
    width: 100%;
    table-layout: fixed; /* KUNCI: Memaksa tabel mengikuti lebar kolom */
    min-width: 900px; /* Batas minimum agar data tidak terlalu dempet di mobile */
}

/* HEADER (PURE BLACK) */
.table-modern thead th,
table thead th {
    background: #0d0d0d !important;
    color: var(--text-main) !important;
    border-bottom: 1px solid var(--border) !important;
    font-size: 13px;
    font-weight: 600;
    padding: 15px 12px;
}

/* BODY */
.table-modern tbody tr,
table tbody tr {
    background: var(--card) !important;
    border-bottom: 1px solid var(--border) !important;
    transition: 0.2s;
}

/* HOVER */
.table-modern tbody tr:hover,
table tbody tr:hover {
    background: #1a1a1a !important;
}

/* CELL */
.table-modern td,
table td {
    background: var(--card) !important;
    color: var(--text-main) !important;
    border-color: var(--border) !important;
    padding: 12px 12px;
    
    /* PENTING: Membuat teks turun ke bawah jika kolom sempit */
    white-space: normal !important;
    word-wrap: break-word;
    overflow-wrap: break-word;
    vertical-align: middle;
}

/* MUTED */
.text-muted {
    color: var(--text-muted) !important;
}

/* BADGE */
.badge {
    font-size: 11px;
    padding: 6px 10px;
    border-radius: 8px;
    font-weight: 500;
}

/* STATUS COLORS */
.bg-success {
    background: rgba(52, 211, 153, 0.1) !important;
    color: #34d399 !important;
    border: 1px solid rgba(52, 211, 153, 0.2);
}

.bg-secondary {
    background: rgba(156, 163, 175, 0.1) !important;
    color: #9ca3af !important;
    border: 1px solid rgba(156, 163, 175, 0.2);
}

/* PAGINATION & SELECT */
.form-select {
    background: #111111 !important;
    border: 1px solid var(--border) !important;
    color: var(--text-main) !important;
    cursor: pointer;
}

.form-select:focus {
    border-color: #3b82f6 !important;
    box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.2);
}
</style>

<div class="table-responsive">
    <table class="table table-modern align-middle mb-0">
        <thead>
            <tr>
                {{-- Mengatur lebar tiap kolom secara spesifik agar seimbang --}}
                <th width="50">No</th>
                <th width="120">NISN</th>
                <th>Nama</th> {{-- Nama fleksibel --}}
                <th width="100">Kelas</th>
                <th width="150">Jurusan</th>
                <th width="100">Angkatan</th>
                <th width="130">Tahun Ajaran</th>
                <th width="100" class="text-center">Status</th>
            </tr>
        </thead>

        <tbody>
            @foreach($data as $siswa)
            <tr>
                <td class="text-muted">
                    {{ ($data->currentPage() - 1) * $data->perPage() + $loop->iteration }}
                </td>

                <td>{{ $siswa->nisn }}</td>

                <td class="fw-semibold">{{ $siswa->nama }}</td>

                <td>{{ $siswa->kelas }}</td>
                <td class="small">{{ $siswa->jurusan }}</td>
                <td>{{ $siswa->tahun_angkatan }}</td>

                <td class="text-muted small">{{ $siswa->tahun_ajaran }}</td>

                <td class="text-center">
                    <span class="badge
                        {{ $siswa->status == 'aktif'
                            ? 'bg-success'
                            : 'bg-secondary' }}">
                        {{ ucfirst($siswa->status) }}
                    </span>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="d-flex flex-wrap justify-content-between align-items-center p-3 border-top" style="background: var(--card); border-bottom-left-radius: 14px; border-bottom-right-radius: 14px;">

    <div class="d-flex align-items-center gap-2 mb-2 mb-md-0">
        <span class="small text-muted">Data per halaman</span>
        <select id="per_page" name="per_page" class="form-select form-select-sm w-auto">
            @foreach([5,10,25,50,100] as $size)
            <option value="{{ $size }}" @selected($perPage==$size)>
                {{ $size }}
            </option>
            @endforeach
        </select>
    </div>

    <div>
        {{ $data->links('vendor.pagination.custom') }}
    </div>

</div>

@push('scripts')
<script>
    $('#per_page').on('change', function() {
        window.location.href = "{{ url()->current() }}?per_page=" + $(this).val();
    });
</script>
@endpush