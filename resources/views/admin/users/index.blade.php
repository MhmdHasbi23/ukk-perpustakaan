@extends('layouts.app')

@section('title','Manajemen User')

@section('content')

<style>
/* ================= USER MANAGEMENT DARK THEME ================= */

:root {
    --bg-card: #111111;
    --border: rgba(255,255,255,0.08);
    --text-main: #e5e7eb;
    --text-muted: #9ca3af;
    --primary: #3b82f6;
}

/* HEADER */
.page-header h3 {
    color: var(--text-main);
    font-weight: 600;
}

.page-header p {
    color: var(--text-muted);
    font-size: 13px;
}

/* CARD */
.card {
    background: var(--bg-card);
    border: 1px solid var(--border);
    border-radius: 14px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.5);
}

/* LABEL */
.form-label {
    color: var(--text-muted);
    font-size: 12px;
}

/* INPUT */
.form-control,
.form-select {
    background: #0b0b0b;
    border: 1px solid var(--border);
    color: var(--text-main);
    border-radius: 10px;
}

.form-control:focus,
.form-select:focus {
    border-color: var(--primary);
    box-shadow: 0 0 0 2px rgba(59,130,246,0.15);
    background: #0b0b0b;
    color: var(--text-main);
}

/* BUTTON */
.btn-primary {
    background: #3b82f6;
    border: none;
    border-radius: 10px;
}

.btn-primary:hover {
    background: #2563eb;
}

/* TABLE WRAPPER */
#user-table {
    color: var(--text-main);
}

/* ALERT */
.alert {
    border-radius: 10px;
}

/* SWEETALERT DARK FIX */
.swal2-popup {
    background: #111111 !important;
    color: var(--text-main) !important;
}

.swal2-title,
.swal2-html-container {
    color: var(--text-main) !important;
}
</style>

<!-- ================= HEADER ================= -->
<div class="page-header mb-4">
    <h3 class="mb-1">Manajemen User</h3>
    <p class="mb-0">Kelola data pengguna sistem secara terpusat</p>
</div>

<!-- ================= FILTER CARD ================= -->
<div class="card mb-3">
    <div class="card-body d-flex flex-wrap justify-content-between align-items-end gap-3">

        <form onsubmit="return false;" class="d-flex flex-wrap gap-2 align-items-end">

            <div>
                <label class="form-label small">Cari</label>
                <input type="text" id="search" name="search" class="form-control"
                    placeholder="Nama / username / email"
                    value="{{ request('search') }}">
            </div>

            <div>
                <label class="form-label small">Role</label>
                <select id="filterRole" name="role" class="form-select">
                    <option value="">Semua</option>
                    <option value="admin">Admin</option>
                    <option value="petugas">Petugas</option>
                    <option value="peminjam">Peminjam</option>
                </select>
            </div>

            <div>
                <label class="form-label small">Urutan</label>
                <select id="direction" name="direction" class="form-select">
                    <option value="desc">Terbaru</option>
                    <option value="asc">Terlama</option>
                </select>
            </div>

        </form>

        <a href="{{ route('users.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i>
            Tambah User
        </a>

    </div>
</div>

<!-- ================= ALERT ================= -->
@if(session('success'))
<div class="alert alert-success mb-3">
    {{ session('success') }}
</div>
@endif

<!-- ================= TABLE ================= -->
<div class="card">
    <div class="card-body p-0">
        <div id="user-table">
            @include('admin.users.partials.table')
        </div>
    </div>
</div>

<!-- ================= SCRIPT ================= -->
@push('scripts')
<script src="{{ asset('js/admin-users.js') }}"></script>

<script>
document.querySelectorAll('.btn-delete').forEach(btn => {
    btn.addEventListener('click', function() {
        let id = this.dataset.id;

        Swal.fire({
            title: 'Yakin?',
            text: "Data tidak akan hilang permanen!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3b82f6',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Hapus'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-form-' + id).submit();
            }
        });
    });
});
</script>
@endpush

@endsection