@extends('layouts.auth')

@section('title', 'Register')

@section('content')

<style>
/* ================= BACKGROUND ================= */
body {
    background: radial-gradient(circle at 20% 20%, rgba(59,130,246,0.15), transparent 40%),
                radial-gradient(circle at 80% 70%, rgba(16,185,129,0.10), transparent 40%),
                #111111;
    font-family: 'Segoe UI', sans-serif;
    color: #ffffff;
}

/* WRAPPER */
.auth-wrapper {
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
}

/* CARD (TANPA BORDER) */
.auth-card {
    width: 100%;
    max-width: 950px;
    display: flex;
    border-radius: 20px;
    overflow: hidden;
    background: #111111;
    border: none;
}

/* LEFT PANEL */
.auth-left {
    width: 50%;
    background: linear-gradient(135deg, #3b82f6, #2563eb);
    display: flex;
    align-items: center;
    justify-content: center;
}

.auth-overlay {
    padding: 40px;
    color: #ffffff;
}

.brand-title {
    font-size: 24px;
    font-weight: 700;
}

.brand-subtitle {
    font-size: 14px;
    opacity: 0.9;
}

/* RIGHT PANEL */
.auth-right {
    width: 50%;
    padding: 40px;
    background: #111111;
}

/* HEADER */
.auth-header h4 {
    font-size: 24px; /* Sedikit lebih besar */
    font-weight: 700;
    color: #ffffff;
}

.text-muted {
    color: #cbd5e1 !important; /* Lebih terang dari sebelumnya */
}

/* INPUT & LABEL */
.form-label {
    font-size: 14px;
    font-weight: 500;
    color: #e2e8f0; /* Lebih terang agar terbaca */
    margin-bottom: 8px;
}

.input-group-text {
    background: #1a1a1a;
    border: 1px solid rgba(255,255,255,0.2);
    color: #ffffff; /* Icon lebih putih */
}

.form-control {
    background: #111111 !important;
    border: 1px solid rgba(255,255,255,0.2); /* Border lebih tegas */
    color: #ffffff !important;
    padding: 10px 12px;
}

/* Mencegah perubahan warna saat Autofill Browser */
.form-control:-webkit-autofill,
.form-control:-webkit-autofill:hover, 
.form-control:-webkit-autofill:focus {
    -webkit-text-fill-color: #ffffff !important;
    -webkit-box-shadow: 0 0 0px 1000px #111111 inset !important;
    transition: background-color 5000s ease-in-out 0s;
}

.form-control:focus {
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgba(59,130,246,0.3);
    background: #111111 !important;
}

.form-control::placeholder {
    color: #64748b;
}

/* BUTTON */
.btn-register {
    background: linear-gradient(135deg, #3b82f6, #2563eb);
    border: none;
    padding: 12px;
    font-weight: 600;
    color: #ffffff;
    transition: 0.2s;
    margin-top: 10px;
}

.btn-register:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(59,130,246,0.4);
    color: #ffffff;
}

/* LINK */
a {
    color: #60a5fa; /* Biru lebih terang agar kontras */
    text-decoration: none;
}

a:hover {
    text-decoration: underline;
}

/* MOBILE */
@media (max-width: 768px) {
    .auth-card {
        flex-direction: column;
    }

    .auth-left {
        display: none !important;
    }

    .auth-right {
        width: 100%;
        padding: 30px 20px;
    }
}
</style>

<div class="auth-wrapper">
    <div class="auth-card">

        <div class="auth-left d-none d-md-flex">
            <div class="auth-overlay">
                <h5 class="brand-title">Sistem Peminjaman</h5>
                <p class="brand-subtitle">
                    Daftarkan akunmu dan mulai gunakan sistem perpustakaan digital dengan mudah.
                </p>
            </div>
        </div>

        <div class="auth-right">
            <div class="auth-header mb-4">
                <h4 class="fw-semibold mb-1">Daftar</h4>
                <p class="text-muted small">Buat akun baru untuk melanjutkan</p>
            </div>

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Nama</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-person"></i></span>
                        <input type="text" name="nama" value="{{ old('nama') }}"
                            class="form-control @error('nama') is-invalid @enderror"
                            placeholder="Masukkan nama">
                    </div>
                    @error('nama')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-person-badge"></i></span>
                        <input type="text" name="username" value="{{ old('username') }}"
                            class="form-control @error('username') is-invalid @enderror"
                            placeholder="Masukkan username">
                    </div>
                    @error('username')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                        <input type="email" name="email" value="{{ old('email') }}"
                            class="form-control @error('email') is-invalid @enderror"
                            placeholder="Masukkan email">
                    </div>
                    @error('email')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-lock"></i></span>
                        <input type="password" name="password" id="password"
                            class="form-control @error('password') is-invalid @enderror"
                            placeholder="Masukkan password">
                    </div>
                    @error('password')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Konfirmasi Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                        <input type="password" name="password_confirmation"
                            class="form-control"
                            placeholder="Ulangi password">
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-100 btn-register">
                    Daftar
                </button>

                <p class="text-center mt-4 small" style="color: #cbd5e1;">
                    Sudah punya akun?
                    <a href="{{ route('login') }}" class="fw-bold">Login</a>
                </p>

            </form>
        </div>

    </div>
</div>

@endsection