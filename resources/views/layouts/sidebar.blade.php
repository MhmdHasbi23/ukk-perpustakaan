<style>
:root {
    --sidebar-bg: #000000;
    --primary: #3b82f6;
    --text-muted: #9ca3af;
    --border: rgba(255,255,255,0.08);
}

/* ================= SIDEBAR CORE ================= */
.sidebar {
    width: 260px;
    height: 100vh;
    position: fixed;
    top: 0;
    left: 0;
    background: #000000;
    border-right: 1px solid var(--border);
    padding: 14px;
    display: flex;
    flex-direction: column;
    overflow-y: auto;
    color: #e5e7eb;
    transition: all 0.3s ease;
    z-index: 1040;
}

/* OVERLAY */
.sidebar-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.7);
    backdrop-filter: blur(3px);
    display: none;
    z-index: 1045;
}

/* ================= RESPONSIVE ================= */
@media (max-width: 991.98px) {
    .sidebar {
        left: -260px;
        z-index: 1050;
    }

    .sidebar.active {
        left: 0;
        box-shadow: 10px 0 30px rgba(0,0,0,0.5);
    }

    .sidebar-overlay.active {
        display: block;
    }

    .btn-close-sidebar {
        display: block !important;
    }
}

/* HEADER */
.sidebar-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 12px;
    margin-bottom: 15px;
    border-radius: 14px;
    background: #111111;
}

.sidebar-header i.brand-icon {
    font-size: 22px;
    color: var(--primary);
}

.sidebar-header .title strong { font-size: 15px; color: #ffffff; }
.sidebar-header .title small { font-size: 12px; color: var(--text-muted); }

/* CLOSE BUTTON */
.btn-close-sidebar {
    display: none;
    background: none;
    border: none;
    color: #ffffff;
    font-size: 20px;
    cursor: pointer;
}

/* NAV */
.sidebar-section {
    font-size: 11px;
    font-weight: 700;
    color: var(--text-muted);
    margin: 12px 10px 6px;
    letter-spacing: 0.6px;
}

.sidebar .nav-link {
    display: flex;
    align-items: center;
    padding: 10px 12px;
    border-radius: 12px;
    font-size: 14px;
    color: #c7d2fe;
    text-decoration: none;
    transition: all 0.2s ease;
}

/* 🔥 SEMUA ICON JADI RAPI */
.sidebar .nav-link i {
    margin-right: 14px; /* jarak icon ke teks */
    min-width: 20px;   /* biar rata */
    text-align: center;
    font-size: 18px;
}

/* KHUSUS link-inner tetap rapih */
.sidebar .link-inner {
    display: flex;
    align-items: center;
}

/* SUBMENU */
.sidebar .collapse .nav-link {
    font-size: 13px;
    padding-left: 38px;
}

/* ICON COLORS */
.icon-blue { color: #60a5fa !important; }
.icon-green { color: #34d399 !important; }
.icon-yellow { color: #fbbf24 !important; }
.icon-red { color: #f87171 !important; }
.icon-purple { color: #a78bfa !important; }

/* ACTIVE */
.sidebar .nav-link:hover,
.sidebar .nav-link.active {
    background: #2563eb !important;
    color: #ffffff !important;
}

.sidebar .nav-link.active i {
    color: #ffffff !important;
}

/* FOOTER */
.sidebar-footer {
    margin-top: auto;
    padding-top: 20px;
}

.sidebar-footer button {
    width: 100%;
    padding: 10px;
    border-radius: 12px;
    border: none;
    background: #ef4444;
    color: #ffffff;
    font-weight: 600;
    cursor: pointer;
}
</style>

<div class="sidebar-overlay" id="sidebarOverlay"></div>

<aside class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <div class="d-flex align-items-center gap-2">
            <i class="bi bi-journal-bookmark-fill brand-icon"></i>
            <div class="title">
                <strong>E-Library</strong>
                <small>{{ ucfirst(auth()->user()->role) }}</small>
            </div>
        </div>
        <button class="btn-close-sidebar" id="sidebarCloseBtn">
            <i class="bi bi-x-lg"></i>
        </button>
    </div>

    <ul class="nav flex-column">
        <li>
            <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard*') ? 'active' : '' }}">
                <span class="link-inner"><i class="bi bi-house-door icon-blue"></i> Dashboard</span>
            </a>
        </li>

        @if(auth()->user()->role === 'admin')
            <div class="sidebar-section">ADMIN PANEL</div>
            @php
                $isMasterOpen = request()->is('admin/users*') || request()->is('admin/data_siswa*') || request()->is('admin/kategori*') || request()->is('admin/buku*');
            @endphp
            <li>
                <a class="nav-link" data-bs-toggle="collapse" href="#adminMenu">
                    <span class="link-inner"><i class="bi bi-folder2-open icon-purple"></i> Master Data</span>
                    <i class="bi bi-chevron-down ms-auto"></i>
                </a>
                <div class="collapse {{ $isMasterOpen ? 'show' : '' }}" id="adminMenu">
                    <ul class="nav flex-column mt-1">
                        <li><a href="{{ url('/admin/users') }}" class="nav-link {{ request()->is('admin/users*') ? 'active' : '' }}"><i class="bi bi-people icon-blue"></i> User</a></li>
                        <li><a href="{{ url('/admin/data_siswa') }}" class="nav-link {{ request()->is('admin/data_siswa*') ? 'active' : '' }}"><i class="bi bi-person-badge icon-green"></i> Siswa</a></li>
                        <li><a href="{{ url('/admin/kategori') }}" class="nav-link {{ request()->is('admin/kategori*') ? 'active' : '' }}"><i class="bi bi-tags icon-yellow"></i> Kategori</a></li>
                        <li><a href="{{ url('/admin/buku') }}" class="nav-link {{ request()->is('admin/buku*') ? 'active' : '' }}"><i class="bi bi-book icon-red"></i> Buku</a></li>
                    </ul>
                </div>
            </li>
            <li><a href="{{ route('admin.peminjaman.index') }}" class="nav-link {{ request()->is('admin/peminjaman*') ? 'active' : '' }}"><i class="bi bi-journal-check icon-blue"></i> Peminjaman</a></li>
            <li><a href="{{ route('admin.pengembalian.index') }}" class="nav-link {{ request()->is('admin/pengembalian*') ? 'active' : '' }}"><i class="bi bi-arrow-return-left icon-green"></i> Pengembalian</a></li>
            <li><a href="{{ route('admin.denda.index') }}" class="nav-link {{ request()->is('admin/denda*') ? 'active' : '' }}"><i class="bi bi-cash-coin icon-yellow"></i> Denda</a></li>
            <li><a href="{{ route('admin.laporan.index') }}" class="nav-link {{ request()->is('admin/laporan*') ? 'active' : '' }}"><i class="bi bi-bar-chart icon-purple"></i> Laporan</a></li>
            <li><a href="{{ route('admin.log_aktivitas.index') }}" class="nav-link {{ request()->is('admin/log_aktivitas*') ? 'active' : '' }}"><i class="bi bi-activity icon-red"></i> Log</a></li>
        @endif

        @if(auth()->user()->role === 'peminjam')
            <div class="sidebar-section">USER PANEL</div>
            @php
                $isAktivitasOpen = request()->is('peminjam/kategori*') || request()->is('peminjam/peminjaman*') || request()->is('peminjam/denda*');
            @endphp
            <li>
                <a class="nav-link" data-bs-toggle="collapse" href="#peminjamMenu">
                    <span class="link-inner"><i class="bi bi-grid-1x2 icon-green"></i> Aktivitas</span>
                    <i class="bi bi-chevron-down ms-auto"></i>
                </a>
                <div class="collapse {{ $isAktivitasOpen ? 'show' : '' }}" id="peminjamMenu">
                    <ul class="nav flex-column mt-1">
                        <li><a href="{{ route('peminjam.kategori.index') }}" class="nav-link {{ request()->is('peminjam/kategori*') ? 'active' : '' }}"><i class="bi bi-book icon-blue"></i> Pinjam Buku</a></li>
                        <li><a href="{{ route('peminjam.peminjaman.index') }}" class="nav-link {{ request()->is('peminjam/peminjaman*') ? 'active' : '' }}"><i class="bi bi-clock-history icon-yellow"></i> Peminjaman</a></li>
                        <li><a href="{{ route('peminjam.denda.index') }}" class="nav-link {{ request()->is('peminjam/denda*') ? 'active' : '' }}"><i class="bi bi-cash-stack icon-red"></i> Denda</a></li>
                    </ul>
                </div>
            </li>
        @endif

        <li>
            <a href="{{ route('profile.show') }}" class="nav-link {{ request()->routeIs('profile*') ? 'active' : '' }}">
                <span class="link-inner"><i class="bi bi-person-circle icon-purple"></i> Profile</span>
            </a>
        </li>
    </ul>

    <div class="sidebar-footer">
        <button onclick="document.getElementById('logout-form').submit()">Logout</button>
    </div>
</aside>