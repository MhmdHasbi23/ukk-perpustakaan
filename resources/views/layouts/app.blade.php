<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Dashboard')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

    <style>
    body {
        background: #111111;
        font-family: 'Segoe UI', sans-serif;
        color: #ffffff;
        overflow-x: hidden; /* Tambahan agar tidak goyang saat sidebar tutup */
    }

    h1,h2,h3,h4,h5,h6,
    p,span,div,label,
    td,th,a {
        color: #ffffff !important;
    }

    .text-muted,
    small {
        color: #9ca3af !important;
    }

    /* ================= MAIN CONTENT ================= */
    .main-content {
        margin-left: 270px;
        margin-top: 80px;
        padding: 30px;
        background: #111111;
        min-height: 100vh;
        border-top-left-radius: 18px;
        transition: all 0.3s ease;
    }

    /* CARD */
    .card {
        border: 1px solid rgba(255,255,255,0.08);
        border-radius: 14px;
        background: #111111 !important;
        box-shadow: 0 10px 25px rgba(0,0,0,0.6);
        color: #ffffff;
    }

    /* ================= TABLE ================= */
    .table {
        background: #111111 !important;
        color: #ffffff;
        min-width: 600px;
    }

    .table-responsive {
        overflow-x: auto;
        border-radius: 12px;
    }

    .table thead,
    .table thead th {
        background: #111111 !important;
        color: #ffffff !important;
    }

    .table tbody td {
        background: #111111 !important;
        border-bottom: 1px solid rgba(255,255,255,0.05);
        white-space: nowrap;
    }

    .table tbody tr:hover td {
        background: #1a1a1a !important;
    }

    /* FORM */
    input, select, textarea {
        background: #111111 !important;
        border: 1px solid rgba(255,255,255,0.15) !important;
        color: #ffffff !important;
        border-radius: 10px;
    }

    input:focus, select:focus, textarea:focus {
        border-color: #3b82f6 !important;
        box-shadow: 0 0 0 2px rgba(59,130,246,0.15);
    }

    /* ================= BUTTON ================= */
    .btn {
        border-radius: 8px;
        font-weight: 500;
        transition: 0.2s ease;
        color: #ffffff !important;
    }

    .btn-primary { background: #3b82f6; border: none; }
    .btn-primary:hover { background: #2563eb; }

    .btn-success { background: #22c55e; border: none; }
    .btn-success:hover { background: #16a34a; }

    .btn-danger { background: #ef4444; border: none; }
    .btn-danger:hover { background: #dc2626; }

    .btn-light {
        background: #1a1a1a;
        border: 1px solid rgba(255,255,255,0.1);
    }

    .btn-light:hover { background: #222; }

    /* ================= SWEETALERT ================= */
    .swal2-popup {
        background: #111111 !important;
        color: #ffffff !important;
        border-radius: 14px;
        border: 1px solid rgba(255,255,255,0.08);
    }

    .swal2-title {
        color: #ffffff !important;
        font-weight: 600;
    }

    .swal2-html-container {
        color: #9ca3af !important;
        font-size: 14px;
    }

    .swal2-icon.swal2-success {
        border-color: #22c55e !important;
        color: #22c55e !important;
    }

    .swal2-icon.swal2-error {
        border-color: #ef4444 !important;
        color: #ef4444 !important;
    }

    .swal2-icon.swal2-warning {
        border-color: #f59e0b !important;
        color: #f59e0b !important;
    }

    .swal2-confirm {
        background: #3b82f6 !important;
        border-radius: 8px !important;
        font-weight: 500;
    }

    .swal2-cancel {
        background: #1a1a1a !important;
        border: 1px solid rgba(255,255,255,0.1) !important;
        color: #ffffff !important;
        border-radius: 8px !important;
    }

    /* ================= RESPONSIVE ================= */

    /* Tablet */
    @media (max-width: 992px) {
        .main-content {
            margin-left: 240px;
            padding: 20px;
        }
    }

    /* Mobile */
    @media (max-width: 768px) {
        .main-content {
            margin-left: 0;
            margin-top: 75px;
            padding: 16px;
        }
    }

    /* Extra small */
    @media (max-width: 480px) {
        .main-content {
            padding: 12px;
        }

        h3 {
            font-size: 18px;
        }

        .btn {
            font-size: 13px;
            padding: 6px 10px;
        }
    }

    </style>
</head>

<body>

    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
        @csrf
    </form>

    @auth
        @include('layouts.sidebar')
        @include('layouts.navbar')
    @endauth

    <main id="mainContent" class="main-content">
        <div class="container-fluid p-0">
            @yield('content')
        </div>
    </main>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    @if(session('success'))
    <script>
    Swal.fire({
        icon: 'success',
        title: 'Berhasil',
        text: '{{ session("success") }}',
        confirmButtonColor: '#22c55e',
        background: '#111111',
        color: '#ffffff',
        timer: 1800,
        showConfirmButton: false
    });
    </script>
    @endif

    @if(session('error'))
    <script>
    Swal.fire({
        icon: 'error',
        title: 'Gagal',
        text: '{{ session("error") }}',
        confirmButtonColor: '#ef4444',
        background: '#111111',
        color: '#ffffff',
        timer: 1800,
        showConfirmButton: false
    });
    </script>
    @endif

    <script>
    $(document).ready(function() {
        const sidebar = $('#sidebar');
        const overlay = $('#sidebarOverlay');

        // BUKA SIDEBAR
        $(document).on('click', '#sidebarToggleBtn', function() {
            sidebar.addClass('active');
            overlay.addClass('active');
            $('body').css('overflow', 'hidden'); 
        });

        // TUTUP SIDEBAR (Klik X atau Overlay)
        $(document).on('click', '#sidebarCloseBtn, #sidebarOverlay', function() {
            sidebar.removeClass('active');
            overlay.removeClass('active');
            $('body').css('overflow', 'auto'); 
        });
    });

    function togglePassword() {
        const input = document.getElementById('password');
        const icon = document.getElementById('eyeIcon');

        if (!input) return;

        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.replace('bi-eye', 'bi-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.replace('bi-eye-slash', 'bi-eye');
        }
    }

    document.addEventListener('DOMContentLoaded', function() {

        function confirmAction(selector, title, text, color) {
            document.querySelectorAll(selector).forEach(btn => {
                btn.addEventListener('click', function(e) {
                    e.preventDefault();
                    const form = this.closest('form');

                    Swal.fire({
                        title: title,
                        text: text,
                        icon: 'warning',
                        background: '#111111',
                        color: '#ffffff',
                        showCancelButton: true,
                        confirmButtonColor: color,
                        cancelButtonColor: '#1a1a1a',
                        confirmButtonText: 'Ya',
                        cancelButtonText: 'Batal'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                });
            });
        }

        confirmAction('.btn-approve', 'Setujui Peminjaman?', 'Pastikan data sudah benar', '#22c55e');
        confirmAction('.btn-reject', 'Tolak Peminjaman?', 'Tindakan ini tidak bisa dibatalkan', '#ef4444');

    });
    </script>

    @stack('scripts')
</body>

</html>