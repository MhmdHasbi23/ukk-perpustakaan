<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Dashboard')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    
    <style>
    body {
        background: #111111;
        font-family: 'Segoe UI', sans-serif;
        color: #ffffff;
        overflow-x: hidden;
    }

    h1,h2,h3,h4,h5,h6, p,span,div,label, td,th,a {
        color: #ffffff !important;
    }

    .text-muted, small { color: #9ca3af !important; }

    /* ================= MAIN CONTENT ================= */
    .main-content {
        margin-left: 260px; /* Default Desktop */
        margin-top: 80px;
        padding: 30px;
        background: #111111;
        min-height: 100vh;
        transition: all 0.3s ease;
    }

    @media (max-width: 991.98px) {
        .main-content {
            margin-left: 0; /* Full width di mobile */
            padding: 16px;
        }
    }

    /* CARD & TABLE (Sesuai kode asli Anda) */
    .card {
        border: 1px solid rgba(255,255,255,0.08);
        border-radius: 14px;
        background: #111111 !important;
        box-shadow: 0 10px 25px rgba(0,0,0,0.6);
    }

    .table { background: #111111 !important; color: #ffffff; }
    .table tbody td { background: #111111 !important; border-bottom: 1px solid rgba(255,255,255,0.05); }

    /* BUTTONS */
    .btn { border-radius: 8px; color: #ffffff !important; }
    .btn-primary { background: #3b82f6; border: none; }
    .btn-light { background: #1a1a1a; border: 1px solid rgba(255,255,255,0.1); }
    </style>
</head>
<body>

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

    <script>
    $(document).ready(function() {
        const sidebar = $('#sidebar');
        const overlay = $('#sidebarOverlay');

        // BUKA SIDEBAR (Triggered by Navbar Toggle)
        $(document).on('click', '#sidebarToggleBtn', function(e) {
            e.preventDefault();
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
    </script>
    
    @stack('scripts')
</body>
</html>