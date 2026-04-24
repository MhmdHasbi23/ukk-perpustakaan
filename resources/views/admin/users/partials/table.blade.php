<style>
/* ================= TABLE DARK PURE BLACK THEME ================= */
:root {
    --bg: #0b0f19;
    --card: #111111;
    --border: rgba(255, 255, 255, 0.08);
    --text-main: #e5e7eb;
    --text-muted: #9ca3af;
}

.alert {
    background: #111111 !important;
    border: 1px solid var(--border) !important;
    color: var(--text-main) !important;
    border-radius: 10px;
}

.alert-success {
    background: rgba(34, 197, 94, 0.08) !important;
    border: 1px solid rgba(34, 197, 94, 0.25) !important;
    color: #bbf7d0 !important;
}

.alert-danger {
    background: rgba(248, 113, 113, 0.08) !important;
    border: 1px solid rgba(248, 113, 113, 0.25) !important;
    color: #fecaca !important;
}

.table-modern {
    background: #111111 !important;
    color: var(--text-main) !important;
    border-radius: 14px;
    overflow: hidden;
    border: 1px solid var(--border);
}

.table-modern.table {
    background-color: #111111 !important;
    --bs-table-bg: #111111 !important;
    --bs-table-striped-bg: #111111 !important;
    --bs-table-hover-bg: #111111 !important;
}

.table-modern thead,
.table-modern thead tr,
.table-modern thead th {
    background-color: #111111 !important;
    color: var(--text-main) !important;
    border-bottom: 1px solid var(--border) !important;
    box-shadow: none !important;
}

.table-modern tbody tr {
    background: #111111 !important;
    transition: 0.2s;
    border-bottom: 1px solid var(--border);
}

.table-modern tbody tr:hover {
    background: rgba(255,255,255,0.02) !important;
}

.table-modern td {
    color: var(--text-main) !important;
    font-size: 14px;
    vertical-align: middle;
    background: #111111 !important;
}

.text-muted { color: var(--text-muted) !important; }

.card {
    background: #111111 !important;
    border: 1px solid var(--border);
    border-radius: 14px;
    color: var(--text-main);
}

.btn-light {
    background: #111111 !important;
    border: 1px solid var(--border) !important;
    color: var(--text-main) !important;
    transition: 0.2s;
}

.btn-light:hover {
    background: #1a1a1a !important;
    border-color: #2a2a2a !important;
    color: #ffffff !important;
}

.btn.disabled { opacity: 0.4; }

.badge { font-size: 12px; padding: 6px 10px; }

.form-select, .form-control {
    background: #111111 !important;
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
    border-color: #444 !important;
}
</style>

<div class="table-responsive">
    <table class="table table-modern align-middle mb-0">
        <thead>
            <tr>
                <th width="60">No</th>
                <th>Nama</th>
                <th>Username</th>
                <th>Email</th>
                <th width="120">Role</th>
                <th width="140" class="text-center">Aksi</th>
            </tr>
        </thead>

        <tbody>
            @foreach($users as $index => $user)
            <tr>
                <td class="text-muted">
                    {{ ($users->currentPage() - 1) * $users->perPage() + $index + 1 }}
                </td>

                <td class="fw-semibold">{{ $user->nama }}</td>
                <td>{{ $user->username }}</td>
                <td class="text-muted">{{ $user->email }}</td>

                <td>
                    @php
                    $colors = [
                        'admin' => 'primary',
                        'petugas' => 'success',
                        'peminjam' => 'warning'
                    ];
                    @endphp

                    <span class="badge bg-{{ $colors[$user->role] }} bg-opacity-10 text-{{ $colors[$user->role] }}">
                        {{ ucfirst($user->role) }}
                    </span>
                </td>

                <td class="text-center">
                    <div class="d-flex justify-content-center gap-1">

                        <a href="{{ route('users.show',$user) }}" class="btn btn-sm btn-light border">
                            <i class="bi bi-eye"></i>
                        </a>

                        <a href="{{ $user->role === 'admin' ? '#' : route('users.edit',$user) }}"
                            class="btn btn-sm btn-light border {{ $user->role === 'admin' ? 'disabled' : '' }}">
                            <i class="bi bi-pencil"></i>
                        </a>

                        {{-- Perbaikan: Form pembungkus button delete --}}
                        <form id="delete-form-{{ $user->id }}" action="{{ route('users.destroy',$user) }}"
                            method="POST" style="display:inline;">
                            @csrf @method('DELETE')

                            <button type="button" class="btn btn-sm btn-light border btn-delete"
                                data-id="{{ $user->id }}"
                                {{ $user->role === 'admin' ? 'disabled' : '' }}>
                                <i class="bi bi-trash text-danger"></i>
                            </button>
                        </form>

                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="d-flex flex-wrap justify-content-between align-items-center p-3 border-top">
    <div class="d-flex align-items-center gap-2">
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
        {{ $users->links('vendor.pagination.custom') }}
    </div>
</div>