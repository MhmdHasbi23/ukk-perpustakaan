@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')

<style>
:root {
    --bg: #0b0f19;
    --card: #111111;
    --text-main: #e5e7eb;
    --text-muted: #9ca3af;
    --primary: #3b82f6;
    --border: rgba(255,255,255,0.08);
}

/* HEADER */
.page-header h3 {
    color: var(--text-main);
}

.page-header p {
    color: var(--text-muted);
}

/* ALERT DARK */
.alert {
    background: #111111;
    border: 1px solid var(--border);
    color: var(--text-main);
}

/* CARD */
.card {
    background: #111111;
    border: 1px solid rgba(255,255,255,0.10);
    border-radius: 14px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.6);
    color: var(--text-main);
}

/* LABEL */
.form-label {
    color: var(--text-muted);
    font-size: 13px;
}

/* INPUT */
.form-control {
    background: #0b0b0b !important;
    border: 1px solid rgba(255,255,255,0.10) !important;
    color: var(--text-main) !important;
    border-radius: 10px;
}

/* REMOVE BLUE EFFECT */
.form-control:focus {
    border-color: var(--border) !important;
    box-shadow: none !important;
    background: #0b0b0b !important;
}

/* TEXTAREA */
textarea.form-control {
    background: #0b0b0b !important;
}

/* ================= BUTTON (UPDATED - KONSISTEN DARK ELEGANT) ================= */
.btn-primary {
    background: linear-gradient(135deg, #2563eb, #3b82f6);
    border: none;
    color: #ffffff;
    font-weight: 500;
    border-radius: 10px;
    padding: 8px 16px;
    transition: all 0.25s ease;
}

/* HOVER */
.btn-primary:hover {
    transform: translateY(-1px);
    box-shadow: 0 6px 18px rgba(59,130,246,0.25);
    background: linear-gradient(135deg, #1d4ed8, #2563eb);
    color: #fff;
}

/* ACTIVE / FOCUS (NO BLUE) */
.btn-primary:focus,
.btn-primary:active {
    box-shadow: none !important;
    outline: none !important;
}

/* BADGE */
.badge {
    font-size: 12px;
    padding: 6px 10px;
}

/* FOTO */
.foto-profile {
    border-radius: 50%;
    border: 2px solid rgba(59,130,246,0.4);
}

/* READONLY INPUT */
input[readonly] {
    background: #0f0f0f !important;
    color: #9ca3af !important;
}

/* H6 TITLE */
h6 {
    color: var(--text-main);
}
</style>

<div class="page-header mb-4">
    <h3 class="mb-1">Profil Saya</h3>
    <p class="mb-0">Kelola informasi akun dan keamanan</p>
</div>

@if (session('success'))
<div class="alert alert-success mb-3">
    {{ session('success') }}
</div>
@endif

@if ($errors->any())
<div class="alert alert-danger mb-3">
    <ul class="mb-0">
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="row g-4">

    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-body">

                <h6 class="fw-semibold mb-3">Informasi Akun</h6>

                <form action="{{ route('profile.update') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror"
                            value="{{ old('nama', $user->nama) }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" name="username" class="form-control @error('username') is-invalid @enderror"
                            value="{{ old('username', $user->username) }}">
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                            value="{{ old('email', $user->email) }}">
                    </div>

                    <button class="btn btn-primary">Simpan Perubahan</button>

                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-body">

                <h6 class="fw-semibold mb-3">Keamanan Akun</h6>

                <form action="{{ route('profile.password') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">Password Lama</label>
                        <input type="password" name="current_password" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password Baru</label>
                        <input type="password" name="new_password" class="form-control">
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Konfirmasi Password</label>
                        <input type="password" name="new_password_confirmation" class="form-control">
                    </div>

                    <button class="btn btn-primary">Simpan Password</button>

                </form>
            </div>
        </div>
    </div>

</div>

@if($user->role === 'peminjam')
<div class="card mt-4">
    <div class="card-body">

        <h6 class="fw-semibold mb-4">Profil Siswa</h6>

        <form action="{{ route('profile.siswa.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="text-center mb-4">
                <img src="{{ optional($user->profilSiswa)->foto ? asset('storage/'.$user->profilSiswa->foto) : asset('storage/profil/default.png') }}"
                    class="foto-profile mb-2">

                <div class="mx-auto" style="max-width:250px">
                    <input type="file" name="foto" class="form-control">
                </div>

                <div class="mt-2">
                    @php
                    $status = optional($user->profilSiswa->dataSiswa ?? null)->status;
                    @endphp

                    <span class="badge {{ $status === 'aktif' ? 'bg-success' : 'bg-secondary' }}">
                        {{ $status ?? 'Tidak diketahui' }}
                    </span>
                </div>
            </div>

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label">NISN</label>
                    <input type="text" name="nisn" id="nisn" class="form-control"
                        value="{{ old('nisn', optional($user->profilSiswa)->nisn) }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" id="nama" class="form-control"
                        value="{{ optional($user->profilSiswa->dataSiswa ?? null)->nama }}" readonly>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Kelas</label>
                    <input type="text" id="kelas" class="form-control"
                        value="{{ optional($user->profilSiswa->dataSiswa ?? null)->kelas }}" readonly>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Jurusan</label>
                    <input type="text" id="jurusan" class="form-control"
                        value="{{ optional($user->profilSiswa->dataSiswa ?? null)->jurusan }}" readonly>
                </div>

                <div class="col-md-6">
                    <label class="form-label">No HP</label>
                    <input type="text" name="no_hp" class="form-control"
                        value="{{ old('no_hp', optional($user->profilSiswa)->no_hp) }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label">No HP Orang Tua</label>
                    <input type="text" name="no_hp_ortu" class="form-control"
                        value="{{ old('no_hp_ortu', optional($user->profilSiswa)->no_hp_ortu) }}">
                </div>

                <div class="col-12">
                    <label class="form-label">Alamat</label>
                    <textarea name="alamat" class="form-control" rows="3">{{ old('alamat', optional($user->profilSiswa)->alamat) }}</textarea>
                </div>

                <div class="col-12">
                    <button class="btn btn-primary">Simpan Profil Siswa</button>
                </div>

            </div>

        </form>

    </div>
</div>
@endif

@push('scripts')
<script>
document.getElementById('nisn')?.addEventListener('keyup', function() {
    let nisn = this.value;

    if (nisn.length >= 5) {
        fetch(`/get-siswa/${nisn}`)
            .then(res => res.json())
            .then(data => {
                document.getElementById('nama').value = data?.nama ?? '';
                document.getElementById('kelas').value = data?.kelas ?? '';
                document.getElementById('jurusan').value = data?.jurusan ?? '';
            });
    }
});
</script>
@endpush

@endsection