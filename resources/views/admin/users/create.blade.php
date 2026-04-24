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

.form-control:focus {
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

<h4 class="mb-3">Tambah Petugas</h4>
<p class="text-muted mb-4">Isi data pengguna dengan lengkap</p>

<form method="POST" action="{{ route('users.store') }}">
    @csrf

    <div class="mb-3">
        <label class="form-label">Nama Lengkap</label>
        <input name="nama" class="form-control @error('nama') is-invalid @enderror" value="{{ old('nama') }}">

        @error('nama')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Username</label>
        <input name="username" class="form-control @error('username') is-invalid @enderror"
            value="{{ old('username') }}">

        @error('username')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
            value="{{ old('email') }}">

        @error('email')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-4">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror">

        @error('password')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="d-flex gap-2">
        <button class="btn btn-primary">Simpan</button>
        <a href="{{ route('users.index') }}" class="btn btn-secondary">Batal</a>
    </div>
</form>

@endsection