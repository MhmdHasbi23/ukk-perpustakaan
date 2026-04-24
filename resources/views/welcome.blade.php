<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Perpustakaan Digital</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

<style>
body {
    background: #0b0b0b;
    color: #fff;
    font-family: 'Segoe UI', sans-serif;
    overflow-x: hidden;
}

/* ================= NAVBAR ================= */
.navbar {
    background: rgba(17,17,17,0.6);
    backdrop-filter: blur(14px);
    border-bottom: 1px solid rgba(255,255,255,0.05);
}

/* ================= BUTTON NAVBAR CONSISTENT ================= */
.btn-nav {
    padding: 8px 16px;
    border-radius: 10px;
    font-size: 14px;
    transition: .3s;
}

/* login (soft glass) */
.btn-login {
    background: rgba(255,255,255,0.05);
    border: 1px solid rgba(255,255,255,0.15);
    color: #fff;
}

.btn-login:hover {
    background: rgba(255,255,255,0.1);
}

/* daftar (primary) */
.btn-register {
    background: linear-gradient(135deg, #3b82f6, #2563eb);
    border: none;
    color: #fff;
}

.btn-register:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(59,130,246,0.4);
}

/* ================= HERO ================= */
.hero {
    min-height: 100vh;
    display: flex;
    align-items: center;
    position: relative;
}

/* ANIMATED GLOW */
.hero::before {
    content: "";
    position: absolute;
    width: 700px;
    height: 700px;
    background: radial-gradient(circle, rgba(59,130,246,0.35), transparent 60%);
    top: -150px;
    left: -150px;
    filter: blur(100px);
    animation: float 6s ease-in-out infinite;
}

.hero::after {
    content: "";
    position: absolute;
    width: 600px;
    height: 600px;
    background: radial-gradient(circle, rgba(16,185,129,0.25), transparent 60%);
    bottom: -150px;
    right: -150px;
    filter: blur(100px);
    animation: float 8s ease-in-out infinite;
}

@keyframes float {
    0%,100% { transform: translateY(0); }
    50% { transform: translateY(-20px); }
}

/* HEADLINE */
.hero h1 {
    font-size: 54px;
    font-weight: 800;
    line-height: 1.2;
}

/* GRADIENT TEXT */
.gradient-text {
    background: linear-gradient(135deg, #3b82f6, #22c55e);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

/* SUBTEXT */
.hero p {
    color: #9ca3af;
    font-size: 18px;
}

/* BUTTON */
.btn-main {
    background: linear-gradient(135deg, #3b82f6, #2563eb);
    border: none;
    padding: 12px 22px;
    border-radius: 12px;
    transition: .3s;
}

.btn-main:hover {
    transform: translateY(-3px) scale(1.02);
    box-shadow: 0 15px 30px rgba(59,130,246,0.4);
}

/* ================= GLASS ================= */
.glass {
    background: rgba(17,17,17,0.6);
    backdrop-filter: blur(14px);
    border: 1px solid rgba(255,255,255,0.08);
    border-radius: 18px;
}

/* ================= FEATURE ================= */
.feature-card {
    padding: 25px;
    transition: .3s;
    height: 100%;
}

.feature-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 50px rgba(0,0,0,0.6);
}

.feature-icon {
    font-size: 28px;
    color: #3b82f6;
}

/* ================= SECTION ================= */
.section {
    padding: 100px 0;
}

/* ================= PREVIEW ================= */
.preview-box {
    background: #111;
    border-radius: 20px;
    padding: 40px 30px;
    border: 1px solid rgba(255,255,255,0.08);
    position: relative;
    overflow: hidden;
}

/* ================= VISUAL ================= */
.main-icon {
    font-size: 80px;
    color: #3b82f6;
    z-index: 2;
    position: relative;
}

.blur-circle {
    position: absolute;
    width: 120px;
    height: 120px;
    border-radius: 50%;
    filter: blur(60px);
    opacity: 0.4;
}

.blur1 { background: #3b82f6; top: -30px; left: -30px; }
.blur2 { background: #22c55e; bottom: -30px; right: -30px; }

.small-icons i {
    font-size: 20px;
    margin: 0 8px;
    color: #9ca3af;
}

/* ================= DIVIDER ================= */
.divider {
    height: 1px;
    background: linear-gradient(to right, transparent, rgba(255,255,255,0.1), transparent);
    margin: 80px 0;
}

/* ================= FOOTER ================= */
footer {
    background: #0f0f0f;
    padding: 30px;
    text-align: center;
    color: #9ca3af;
}
</style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg px-4">
    <a class="navbar-brand fw-bold text-white" href="#">MyLibrary</a>

    <div class="ms-auto d-flex gap-2">
        <a href="{{ route('login') }}" class="btn btn-nav btn-login">Login</a>
        <a href="{{ route('register') }}" class="btn btn-nav btn-register">Daftar</a>
    </div>
</nav>

<!-- HERO -->
<section class="hero">
<div class="container position-relative">
    <div class="row align-items-center">

        <div class="col-md-6">
            <h1>
                <span class="gradient-text">Perpustakaan Digital</span><br>
                Modern & Elegan
            </h1>

            <p>Kelola buku, peminjaman, dan pengguna dalam satu sistem yang cepat, aman, dan powerful.</p>

            <div class="mt-4">
                <a href="{{ route('login') }}" class="btn btn-main me-2">Mulai</a>
                <a href="#fitur" class="btn btn-outline-light">Fitur</a>
            </div>
        </div>

        <div class="col-md-6">
            <div class="preview-box text-center">

                <div class="blur-circle blur1"></div>
                <div class="blur-circle blur2"></div>

                <div class="main-icon">
                    <i class="bi bi-book-half"></i>
                </div>

                <h5 class="mt-3">Digital Library</h5>
                <p class="text-muted">Sistem perpustakaan yang simpel, modern, dan efisien.</p>

                <div class="small-icons mt-3">
                    <i class="bi bi-book"></i>
                    <i class="bi bi-people"></i>
                    <i class="bi bi-arrow-repeat"></i>
                </div>

            </div>
        </div>

    </div>
</div>
</section>

<div class="divider"></div>

<!-- FITUR -->
<section id="fitur" class="section">
<div class="container text-center">

    <h3 class="mb-3">Fitur Unggulan</h3>
    <p class="text-muted mb-5">Semua yang kamu butuhkan dalam satu sistem</p>

    <div class="row g-4">

        <div class="col-md-4">
            <div class="glass feature-card">
                <div class="feature-icon mb-3">
                    <i class="bi bi-book"></i>
                </div>
                <h5>Manajemen Buku</h5>
                <p class="text-muted">Kelola data buku dengan mudah dan cepat.</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="glass feature-card">
                <div class="feature-icon mb-3">
                    <i class="bi bi-arrow-repeat"></i>
                </div>
                <h5>Peminjaman</h5>
                <p class="text-muted">Pantau status pinjam & pengembalian.</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="glass feature-card">
                <div class="feature-icon mb-3">
                    <i class="bi bi-people"></i>
                </div>
                <h5>Manajemen User</h5>
                <p class="text-muted">Kelola siswa & admin dengan efisien.</p>
            </div>
        </div>

    </div>
</div>
</section>

<!-- CTA -->
<section class="section text-center">
<div class="container">
    <h3>Mulai Sekarang 🚀</h3>
    <p class="text-muted">Rasakan kemudahan mengelola perpustakaan</p>

    <a href="{{ route('register') }}" class="btn btn-main mt-3">
        Daftar Gratis
    </a>
</div>
</section>

<!-- FOOTER -->
<footer>
    © {{ date('Y') }} MyLibrary - All rights reserved
</footer>

</body>
</html>