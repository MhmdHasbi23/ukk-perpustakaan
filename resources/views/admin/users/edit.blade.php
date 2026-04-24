@extends('layouts.app')

@section('content')

<style>
/* ================= DARK FORM THEME ================= */

.card {
    background: #111111 !important;
    border: 1px solid rgba(255,255,255,0.08);
    border-radius: 14px;
    color: #e5e7eb;
}

.form-label {
    color: #9ca3af;
    font-size: 13px;
}

.form-control,
.form-select {
    background: #0f0f0f !important;
    border: 1px solid rgba(255,255,255,0.08) !important;
    color: #e5e7eb !important;
    border-radius: 10px;
}

.form-control:focus,
.form-select:focus {
    border-color: rgba(59,130,246,0.5) !important;
    box-shadow: none !important;
}

.btn-primary {
    background: #3b82f6;
    border: none;
}

.btn-primary:hover {
    background: #2563eb;
}

.btn-secondary {
    background: #1f2937;
    border: 1px solid rgba(255,255,255,0.08);
}

.text-muted {
    color: #9ca3af !important;
}
</style>

<h4 class="mb-3">Edit Role User</h4>
<p class="text-muted mb-4">Ubah hak akses pengguna</p>

<div class="card">
    <div class="card-body">

        <form method="POST" action="{{ route('users.update',$user) }}">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Nama</label>
                <input class="form-control" value="{{ $user->nama }}" disabled>
            </div>

            <div class="mb-3">
                <label class="form-label">Username</label>
                <input class="form-control" value="{{ $user->username }}" disabled>
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input class="form-control" value="{{ $user->email }}" disabled>
            </div>

            <div class="mb-4">
                <label class="form-label">Role</label>
                <select name="role" class="form-select">
                    @foreach(['petugas','peminjam'] as $role)
                    <option value="{{ $role }}" @selected($user->role === $role)>
                        {{ ucfirst($role) }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="d-flex gap-2">
                <button class="btn btn-primary">Simpan Perubahan</button>
                <a href="{{ route('users.index') }}" class="btn btn-secondary">Batal</a>
            </div>

        </form>

    </div>
</div>

@endsection