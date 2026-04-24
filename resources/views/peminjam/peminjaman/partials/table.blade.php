<style>
    body {
        background: #111111 !important;
    }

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

    .table-modern td {
        border-bottom: 1px solid #2a2a2a;
        font-size: 14px;
    }

    .table-modern tbody tr:hover {
        background: #1a1a1a;
        transition: 0.2s;
    }

    .btn-light {
        background: #1f1f1f !important;
        color: #e5e7eb !important;
        border: 1px solid #2a2a2a !important;
    }

    .btn-light:hover {
        background: #2a2a2a !important;
    }

    .form-select {
        background: #1f1f1f;
        color: #e5e7eb;
        border: 1px solid #2a2a2a;
    }

    .form-select:focus {
        border-color: #444;
        box-shadow: none;
    }

    .pagination {
        margin: 0;
    }

    /* RESPONSIVE */
    @media (max-width: 768px) {
        .table-modern thead {
            display: none;
        }

        .table-modern tbody tr {
            display: block;
            background: #181818;
            margin-bottom: 12px;
            border-radius: 10px;
            padding: 10px;
        }

        .table-modern tbody td {
            display: flex;
            justify-content: space-between;
            padding: 6px 10px;
            border: none;
            font-size: 13px;
        }

        .table-modern tbody td::before {
            content: attr(data-label);
            font-weight: 600;
            color: #9ca3af;
        }
    }
</style>

<div class="table-responsive">
    <table class="table table-modern align-middle mb-0">
        <thead>
            <tr>
                <th width="60">No</th>
                <th>Judul Buku</th>
                <th>Kategori</th>
                <th>Tanggal Pinjam</th>
                <th>Tanggal Kembali</th>
                <th width="140">Status</th>
                <th width="100" class="text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @php
            $no = ($peminjamanItems->currentPage()-1) * $peminjamanItems->perPage() + 1;
            @endphp

            @forelse ($peminjamanItems as $item)
            <tr>
                <td class="text-muted" data-label="No">{{ $no++ }}</td>

                <td class="fw-semibold" data-label="Judul Buku">
                    {{ $item->buku->judul }}
                </td>

                <td class="text-muted" data-label="Kategori">
                    {{ $item->buku->kategoris->nama_kategori }}
                </td>

                <td data-label="Tanggal Pinjam">
                    {{ \Carbon\Carbon::parse($item->peminjaman->tgl_pinjam)->format('d M Y') }}
                </td>

                <td data-label="Tanggal Kembali">
                    {{ \Carbon\Carbon::parse($item->peminjaman->tgl_kembali)->format('d M Y') }}
                </td>

                <td data-label="Status">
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

                    <span
                        class="badge bg-{{ $colors[$item->peminjaman->status] ?? 'secondary' }} bg-opacity-10 text-{{ $colors[$item->peminjaman->status] ?? 'secondary' }}">
                        {{ ucfirst($item->peminjaman->status) }}
                    </span>
                </td>

                <td class="text-center" data-label="Aksi">
                    <a href="{{ route('peminjam.peminjaman.show', $item->peminjaman->id) }}"
                        class="btn btn-sm btn-light border">
                        <i class="bi bi-eye"></i>
                    </a>
                </td>
            </tr>

            @empty
            <tr>
                <td colspan="7" class="text-center text-muted py-4">
                    Tidak ada data peminjaman buku
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="d-flex flex-wrap justify-content-between align-items-center p-3 border-top"
    style="border-color:#2a2a2a !important; background:#181818; border-radius:0 0 12px 12px;">

    <div class="d-flex align-items-center gap-2">
        <span class="small text-muted">Data per halaman</span>
        <select id="per_page" class="form-select form-select-sm w-auto">
            @foreach([5,10,25,50,100] as $size)
            <option value="{{ $size }}" @selected($perPage==$size)>{{ $size }}</option>
            @endforeach
        </select>
    </div>

    <div>
        {{ $peminjamanItems->links('vendor.pagination.custom') }}
    </div>

</div>