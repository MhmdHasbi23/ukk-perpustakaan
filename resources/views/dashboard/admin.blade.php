<style>
/* ================= GLOBAL DARK THEME DASHBOARD ================= */

:root {
    --bg: #0b0f19;
    --card: #111111 !important;
    --text-main: #e5e7eb;
    --text-muted: #9ca3af;

    --primary: #60a5fa;
    --success: #34d399;
    --warning: #fbbf24;
    --danger: #f87171;
    --info: #38bdf8;
}

/* HEADER */
.page-header h3 {
    font-size: 22px;
    font-weight: 600;
    margin-bottom: 2px;
    color: var(--text-main);
}

.page-header p {
    color: var(--text-muted);
    font-size: 13px;
}

/* CARD */
.dashboard-card {
    background: #111111 !important;
    border: 1px solid rgba(255,255,255,0.06); /* 🔥 lebih soft */
    border-radius: 14px;

    box-shadow: 0 10px 25px rgba(0,0,0,0.6);
    transition: .2s;

    color: var(--text-main);
}

.dashboard-card:hover {
    transform: translateY(-2px);
    border-color: rgba(255,255,255,0.12); /* 🔥 tidak nyala */
    box-shadow: 0 15px 35px rgba(0,0,0,0.75);
}

/* INDICATOR */
.card-indicator {
    width: 4px;
    border-radius: 12px 0 0 12px;
}

/* BODY */
.card-body {
    padding: 16px;
}

.card-body h6 {
    font-size: 13px;
    color: var(--text-muted);
    margin-bottom: 4px;
}

.card-body h3 {
    font-size: 22px;
    font-weight: 700;
    color: var(--text-main);
}

/* COLORS */
.indicator-primary { background: var(--primary); }
.indicator-success { background: var(--success); }
.indicator-warning { background: var(--warning); }
.indicator-danger  { background: var(--danger); }
.indicator-info    { background: var(--info); }
.indicator-secondary { background: #6b7280; }

/* SMALL BOX */
.small-box {
    background: #111111 !important;
    border: 1px solid rgba(255,255,255,0.06);
    border-radius: 14px;
    padding: 14px;
    color: var(--text-main);
}

/* ACTIVITY */
.activity {
    background: #111111 !important;
    border: 1px solid rgba(255,255,255,0.06);
    border-radius: 14px;
    padding: 14px;
    color: var(--text-main);
}

/* DATE BOX */
.date-box {
    background: #111111 !important;
    border: 1px solid rgba(255,255,255,0.08);
    color: var(--text-main);

    border-radius: 14px;
    padding: 14px;
}

/* ================= CHART ================= */
.chart-box {
    background: #111111;
    border: 1px solid rgba(255,255,255,0.06);
    border-radius: 14px;
    padding: 16px;
}

.chart-title {
    font-size: 14px;
    color: var(--text-muted);
    margin-bottom: 10px;
}
</style>

<!-- ================= HEADER ================= -->
<div class="page-header mb-3">
    <h3>Dashboard Admin</h3>
    <p>Ringkasan data sistem perpustakaan</p>
</div>

<!-- ================= TOP INFO ROW ================= -->
<div class="row g-3 mb-3">

    <div class="col-md-4">
        <div class="date-box">
            <h4>📅 {{ date('d F Y') }}</h4>
            <p>Status sistem: Aktif & Normal</p>
        </div>
    </div>

    <div class="col-md-8">
        <div class="small-box d-flex justify-content-between">

            <div>
                <div class="small-title">Total Aktivitas Hari Ini</div>
                <div class="small-value">{{ $totalLog ?? 0 }}</div>
            </div>

            <div>
                <div class="small-title">Peminjaman Aktif</div>
                <div class="small-value">{{ $peminjamanAktif ?? 0 }}</div>
            </div>

            <div>
                <div class="small-title">Menunggu Approval</div>
                <div class="small-value">{{ $menungguApproval ?? 0 }}</div>
            </div>

        </div>
    </div>

</div>

<!-- ================= MAIN CARDS ================= -->
<div class="row g-3 mb-4">

    <div class="col-md-3">
        <div class="card dashboard-card d-flex flex-row">
            <div class="card-indicator indicator-primary"></div>
            <div class="card-body">
                <h6>Total User</h6>
                <h3>{{ $totalUser ?? 0 }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card dashboard-card d-flex flex-row">
            <div class="card-indicator indicator-success"></div>
            <div class="card-body">
                <h6>Total Buku</h6>
                <h3>{{ $totalBuku ?? 0 }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card dashboard-card d-flex flex-row">
            <div class="card-indicator indicator-warning"></div>
            <div class="card-body">
                <h6>Peminjaman Aktif</h6>
                <h3>{{ $peminjamanAktif ?? 0 }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card dashboard-card d-flex flex-row">
            <div class="card-indicator indicator-danger"></div>
            <div class="card-body">
                <h6>Menunggu Approval</h6>
                <h3>{{ $menungguApproval ?? 0 }}</h3>
            </div>
        </div>
    </div>

</div>

<!-- ================= GRAFIK ================= -->
<div class="row g-3 mb-4">

    <div class="col-md-6">
        <div class="chart-box">
            <div class="chart-title">Statistik Peminjaman</div>
            <canvas id="barChart"></canvas>
        </div>
    </div>

    <div class="col-md-6">
        <div class="chart-box">
            <div class="chart-title">Distribusi Sistem</div>
            <canvas id="pieChart"></canvas>
        </div>
    </div>

</div>

<!-- ================= BOTTOM SECTION ================= -->
<div class="row g-3">

    <div class="col-md-6">
        <div class="activity">
            <h6 class="mb-3">Aktifitas Terbaru</h6>

            <div class="activity-item">📌 User A meminjam buku "Laravel Dasar"</div>
            <div class="activity-item">📌 Admin menyetujui peminjaman User B</div>
            <div class="activity-item">📌 Buku "UI Design" dikembalikan</div>
            <div class="activity-item">📌 User C mendaftar akun baru</div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="activity">
            <h6 class="mb-3">Quick Summary</h6>

            <div class="d-flex justify-content-between activity-item">
                <span>Pengembalian Hari Ini</span>
                <b>{{ $pengembalianHariIni ?? 0 }}</b>
            </div>

            <div class="d-flex justify-content-between activity-item">
                <span>Total Log Sistem</span>
                <b>{{ $totalLog ?? 0 }}</b>
            </div>

            <div class="d-flex justify-content-between activity-item">
                <span>Status Sistem</span>
                <b style="color:#34d399;">Aktif</b>
            </div>

        </div>
    </div>

</div>

<!-- ================= CHART SCRIPT ================= -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
const textColor = '#9ca3af';

/* BAR CHART */
new Chart(document.getElementById('barChart'), {
    type: 'bar',
    data: {
        labels: ['User', 'Buku', 'Aktif', 'Menunggu'],
        datasets: [{
            data: [
                {{ $totalUser ?? 0 }},
                {{ $totalBuku ?? 0 }},
                {{ $peminjamanAktif ?? 0 }},
                {{ $menungguApproval ?? 0 }}
            ],
            backgroundColor: [
                'rgba(96,165,250,0.5)',
                'rgba(52,211,153,0.5)',
                'rgba(251,191,36,0.5)',
                'rgba(248,113,113,0.5)'
            ],
            borderRadius: 6
        }]
    },
    options: {
        plugins: { legend: { display: false }},
        scales: {
            x: { ticks: { color: textColor }},
            y: { ticks: { color: textColor }}
        }
    }
});

/* PIE CHART */
new Chart(document.getElementById('pieChart'), {
    type: 'doughnut',
    data: {
        labels: ['User', 'Buku', 'Log'],
        datasets: [{
            data: [
                {{ $totalUser ?? 0 }},
                {{ $totalBuku ?? 0 }},
                {{ $totalLog ?? 0 }}
            ],
            backgroundColor: [
                'rgba(96,165,250,0.6)',
                'rgba(52,211,153,0.6)',
                'rgba(56,189,248,0.6)'
            ]
        }]
    },
    options: {
        plugins: {
            legend: {
                labels: { color: textColor }
            }
        }
    }
});
</script>