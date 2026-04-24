@extends('layouts.auth')

@section('title', 'Login')

@section('content')

<style>
/* ================= BACKGROUND HITAM MENARIK ================= */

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

/* CARD */
.auth-card {
    width: 100%;
    max-width: 900px;
    display: flex;
    border-radius: 20px;
    overflow: hidden;
    background: #111111;
    border: none;
}

/* LEFT */
.auth-left {
    width: 50%;
    position: relative;
    background: linear-gradient(135deg, #3b82f6, #2563eb);
    align-items: center;
    justify-content: center;
}

.auth-overlay {
    padding: 40px;
    color: #fff;
}

.brand-title {
    font-size: 24px;
    font-weight: 700;
}

.brand-subtitle {
    font-size: 14px;
    opacity: 0.9;
}

/* RIGHT */
.auth-right {
    width: 50%;
    padding: 40px;
    background: #111111;
}

/* HEADER */
.auth-header h4 {
    font-size: 22px;
    font-weight: 600;
}

.text-muted {
    color: #9ca3af !important;
}

/* LABEL */
.form-label {
    font-size: 13px;
    color: #9ca3af;
}

/* INPUT GROUP */
.input-group-text {
    background: #1a1a1a;
    border: 1px solid rgba(255,255,255,0.1);
    color: #9ca3af;
}

/* ================= INPUT FIX TOTAL (NO BLUE, NO CHANGE) ================= */
.form-control {
    background: #111111 !important;
    border: 1px solid rgba(255,255,255,0.12) !important;
    color: #ffffff !important;
    box-shadow: none !important;
    transition: none !important;
}

/* HILANGKAN SEMUA EFFECT */
.form-control:focus,
.form-control:active,
.form-control:valid {
    background: #111111 !important;
    border-color: rgba(255,255,255,0.12) !important;
    box-shadow: none !important;
    outline: none !important;
    color: #ffffff !important;
}

/* PLACEHOLDER */
.form-control::placeholder {
    color: #9ca3af;
}

/* 🔥 FIX AUTOFILL (INI PENYEBAB WARNA BERUBAH) */
input:-webkit-autofill,
input:-webkit-autofill:hover,
input:-webkit-autofill:focus,
input:-webkit-autofill:active {
    -webkit-box-shadow: 0 0 0px 1000px #111111 inset !important;
    -webkit-text-fill-color: #ffffff !important;
    border: 1px solid rgba(255,255,255,0.12) !important;
    transition: background-color 9999s ease-in-out 0s;
}

/* BUTTON PASSWORD ICON */
.btn-outline-secondary {
    background: #1a1a1a !important;
    border: 1px solid rgba(255,255,255,0.1) !important;
    color: #9ca3af !important;
}

.btn-outline-secondary:hover {
    background: #222 !important;
    color: #fff !important;
}

/* BUTTON LOGIN */
.btn-login {
    background: linear-gradient(135deg, #3b82f6, #2563eb);
    border: none;
    padding: 10px;
    font-weight: 500;
    transition: 0.2s;
}

.btn-login:hover {
    transform: translateY(-1px);
}

/* LINK */
a {
    color: #3b82f6;
    text-decoration: none;
}

a:hover {
    text-decoration: underline;
}

.link-muted {
    color: #9ca3af;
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
    }
}

</style>

<div class="auth-wrapper" style="background-color: #111111;">
    <div class="auth-card">
        <div class="auth-left d-none d-md-flex">
            <div class="auth-overlay">
                <h5 class="brand-title">Sistem Peminjaman</h5>
                <p class="brand-subtitle">
                    Buat akun untuk mulai menggunakan sistem perpustakaan digital sekolah.
                </p>
            </div>
        </div>

        <div class="auth-right">
            <div class="auth-header mb-4">
                <h4 class="fw-semibold mb-1">Masuk</h4>
                <p class="text-muted small">Silakan login untuk melanjutkan</p>
            </div>

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="bi bi-person"></i>
                        </span>
                        <input type="text" name="username" value="{{ old('username') }}"
                            class="form-control @error('username') is-invalid @enderror"
                            placeholder="Masukkan username">
                    </div>
                    @error('username')
                    <div class="invalid-feedback d-block">
                        {{ $message }}
                    </div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>

                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="bi bi-lock"></i>
                        </span>
                        <input type="password" name="password" id="password"
                            class="form-control @error('password') is-invalid @enderror"
                            placeholder="Masukkan password">
                        <button type="button" class="btn btn-outline-secondary" onclick="togglePassword()">
                            <i class="bi bi-eye" id="eyeIcon"></i>
                        </button>
                    </div>

                    @error('password')
                    <div class="invalid-feedback d-block">
                        {{ $message }}
                    </div>
                    @enderror

                    <small class="text-muted">
                        Minimal 8 karakter.
                    </small>
                </div>

                <div class="d-flex justify-content-between mb-4">
                    <a href="{{ route('password.request') }}" class="link-muted small">
                        Lupa password?
                    </a>
                </div>

                <button class="btn btn-primary w-100 btn-login">
                    Login
                </button>

                <p class="text-center mt-4 small">
                    Belum punya akun?
                    <a href="{{ route('register') }}" class="fw-medium">
                        Daftar
                    </a>
                </p>

            </form>
        </div>
    </div>
</div>

<script>
function togglePassword() {
    const input = document.getElementById('password');
    const icon = document.getElementById('eyeIcon');

    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.remove('bi-eye');
        icon.classList.add('bi-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.remove('bi-eye-slash');
        icon.classList.add('bi-eye');
    }
}
</script>

@endsection