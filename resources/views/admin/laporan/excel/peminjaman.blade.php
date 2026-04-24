<style>
/* ================= FORCE DARK MODE ================= */

* {
    color: #e5e7eb !important;
}

/* BODY WAJIB DARK */
body {
    background: #0b0f19 !important;
    font-family: Arial, sans-serif;
    font-size: 12px;
    margin: 0;
    padding: 20px;
}

/* TABLE */
table {
    width: 100%;
    border-collapse: collapse;
    background: #111111 !important;
}

/* HEADER TITLE */
thead tr:first-child th {
    background: #111111 !important;
    color: #ffffff !important;
    padding: 12px;
    font-size: 14px;
    border: 1px solid #2a2a2a;
}

/* HEADER KOLOM */
thead tr:nth-child(2) th {
    background: #0d0d0d !important;
    color: #9ca3af !important;
    padding: 10px;
    border: 1px solid #2a2a2a;
    text-align: left;
}

/* BODY */
tbody td {
    background: #111111 !important;
    border: 1px solid #1f1f1f;
    padding: 10px;
    vertical-align: top;
}

/* ZEBRA */
tbody tr:nth-child(even) td {
    background: #0d0d0d !important;
}

/* HOVER (untuk preview web) */
tbody tr:hover td {
    background: #1a1a1a !important;
}

/* TEXT */
small {
    color: #9ca3af !important;
}

/* STATUS (BIAR KAYAK DASHBOARD) */
.status {
    padding: 4px 8px;
    border-radius: 6px;
    font-size: 11px;
    font-weight: 600;
    display: inline-block;
}

/* WARNA STATUS */
.status-disetujui { color: #34d399 !important; }
.status-dikembalikan { color: #60a5fa !important; }
.status-menunggu { color: #fbbf24 !important; }
.status-ditolak { color: #f87171 !important; }
.status-dibatalkan { color: #9ca3af !important; }
.status-kadaluarsa { color: #6b7280 !important; }

/* EMPTY */
.empty {
    text-align: center;
    color: #9ca3af !important;
    padding: 15px;
}

/* FORCE HAPUS PUTIH DARI ELEMENT LAIN */
html, body, table, thead, tbody, tr, td, th {
    background-color: transparent;
}

/* LALU TIMPA ULANG */
table, thead, tbody, tr, td, th {
    background-color: #111111 !important;
}
</style>

<table>
    <thead>
        <tr>
            <th colspan="7" style="font-weight:bold; text-align:center;">
                DATA PEMINJAMAN
            </th>
        </tr>

        <tr>
            <th>No</th>
            <th>Kode</th>
            <th>Peminjam</th>
            <th>Buku</th>
            <th>Tanggal</th>
            <th>Status</th>
            <th>Denda</th>
        </tr>
    </thead>

    <tbody>
        @forelse($data as $i => $row)
        <tr>
            <td>{{ $i+1 }}</td>
            <td>{{ $row->kode_peminjaman }}</td>
            <td>{{ $row->user->nama }}</td>

            <td>
                @foreach($row->items as $item)
                {{ $item->buku->judul }} ({{ $item->qty }})<br>
                @endforeach
            </td>

            <td>
                {{ optional($row->tgl_pinjam)->format('d-m-Y') }} -
                {{ optional($row->tgl_kembali)->format('d-m-Y') }}
            </td>

            <td>
                <span class="status status-{{ $row->status }}">
                    {{ ucfirst($row->status) }}
                </span>
            </td>

            <td>
                {{ number_format($row->total_denda,0,',','.') }}<br>
                <small>{{ strtoupper($row->status_denda) }}</small>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="7" class="empty">Tidak ada data</td>
        </tr>
        @endforelse
    </tbody>
</table>