<style>
:root {
    --primary: #3b82f6;
    --text-main: #e5e7eb;
    --text-muted: #94a3b8;
}

.navbar-modern {
    position: fixed;
    top: 10px;
    left: 290px;
    right: 10px;
    height: 60px;
    background: #000000;
    border: 1px solid rgba(255, 255, 255, 0.08);
    border-radius: 14px;
    padding: 0 20px;
    display: flex;
    align-items: center;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.6);
    z-index: 1000;
    /* Di bawah sidebar tapi di atas konten */
    transition: all 0.3s ease;
}

/* TOGGLE BUTTON (MOBILE) */
.btn-sidebar-toggle {
    display: none;
    background: none;
    border: none;
    color: #ffffff;
    font-size: 24px;
    margin-right: 15px;
    cursor: pointer;
}

@media (max-width: 768px) {
    .navbar-modern {
        left: 10px;
    }

    .btn-sidebar-toggle {
        display: block;
    }
}

.search-box {
    background: #111111 !important;
    border-radius: 10px;
    padding: 6px 12px;
    width: 250px;
    border: 1px solid rgba(255, 255, 255, 0.08);
    outline: none;
    font-size: 14px;
    color: var(--text-main);
}

.nav-right {
    margin-left: auto;
    display: flex;
    align-items: center;
    gap: 18px;
}

.notif {
    position: relative;
    font-size: 18px;
    color: var(--text-muted);
    cursor: pointer;
}

.notif-badge {
    position: absolute;
    top: -6px;
    right: -6px;
    background: #3b82f6;
    color: #fff;
    font-size: 10px;
    padding: 2px 6px;
    border-radius: 50%;
}

.profile {
    display: flex;
    align-items: center;
    gap: 10px;
    cursor: pointer;
}

.profile img,
.avatar-inisial {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    object-fit: cover;
    border: 1px solid rgba(255, 255, 255, 0.15);
}

.avatar-inisial {
    background: #3b82f6;
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 14px;
    font-weight: 600;
}

.dropdown-menu {
    background: #0b0f19;
    border: 1px solid rgba(255, 255, 255, 0.08);
    border-radius: 12px;
    padding: 10px;
}

.dropdown-item {
    color: var(--text-main);
    font-size: 14px;
    padding: 8px 12px;
}

.dropdown-item:hover {
    background: rgba(59, 130, 246, 0.15);
    color: #ffffff;
}

@media (max-width: 768px) {
    .profile span {
        display: none;
    }
}
</style>

<nav class="navbar-modern">
    <button id="sidebarToggleBtn" class="btn btn-light d-md-none">
        <i class="bi bi-list"></i>
    </button>

    <div class="nav-right">
        @if(auth()->user()->role === 'peminjam')
        <a href="{{ route('peminjam.notifikasi.index') }}" class="notif">
            <i class="bi bi-bell"></i>
            @if(($unreadNotifCount ?? 0) > 0)
            <span class="notif-badge">{{ $unreadNotifCount > 9 ? '9+' : $unreadNotifCount }}</span>
            @endif
        </a>
        @endif

        <div class="dropdown">
            <div class="profile" data-bs-toggle="dropdown">
                @php
                $user = auth()->user();
                $nama = $user->name ?? $user->nama ?? $user->username;
                $initial = strtoupper(mb_substr($nama ?? 'U', 0, 1));
                $foto = optional($user->profilSiswa)->foto ?? null;
                @endphp

                @if($foto)
                <img src="{{ asset('storage/' . $foto) }}">
                @else
                <div class="avatar-inisial">{{ $initial }}</div>
                @endif
                <span>{{ $nama }}</span>
                <i class="bi bi-chevron-down"></i>
            </div>

            <ul class="dropdown-menu dropdown-menu-end">
                <li><a href="{{ route('profile.show') }}" class="dropdown-item"><i class="bi bi-person me-2"></i>
                        Profile</a></li>
                <li>
                    <button class="dropdown-item text-danger" onclick="document.getElementById('logout-form').submit()">
                        <i class="bi bi-box-arrow-right me-2"></i> Logout
                    </button>
                </li>
            </ul>
        </div>
    </div>
</nav>

<form id="logout-form" method="POST" action="{{ route('logout') }}" class="d-none">@csrf</form>