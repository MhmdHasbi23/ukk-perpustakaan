<!-- ================= STYLE (SAMA SEPERTI ADMIN) ================= -->
<style>
/* HEADER */
.page-header h3 {
    font-size: 22px;
    font-weight: 600;
    margin-bottom: 2px;
    color: #1f2937;
}

.page-header p {
    color: #6b7280;
    font-size: 13px;
}

/* CARD */
.dashboard-card {
    background: #fff;

    /* ✅ BORDER MASIH ADA, TAPI SOFT */
    border: 1px solid rgba(17,24,39,0.08);

    border-radius: 12px;

    /* depth biar tetap keliatan */
    box-shadow: 
        0 1px 2px rgba(0,0,0,0.04),
        inset 0 1px 0 rgba(255,255,255,0.4);

    transition: .2s ease;
}

.dashboard-card:hover {
    box-shadow: 0 6px 14px rgba(0,0,0,0.06);

    /* hover sedikit lebih tegas tapi tidak terang */
    border-color: rgba(17,24,39,0.12);
}

/* INDICATOR */
.card-indicator {
    width: 4px;
    border-radius: 12px 0 0 12px;
}

/* CONTENT */
.card-body {
    padding: 16px;
}

.card-body h6 {
    font-size: 13px;
    color: #6b7280;
    margin-bottom: 4px;
}

.card-body h3 {
    font-size: 22px;
    font-weight: 700;
    color: #111827;
    margin: 0;
}

/* COLORS */
.indicator-primary { background:#4f46e5; }
.indicator-success { background:#16a34a; }
.indicator-warning { background:#d97706; }
.indicator-danger  { background:#dc2626; }

/* CHART CARD */
.chart-card {
    background: #fff;

    /* sama seperti card */
    border: 1px solid rgba(17,24,39,0.08);

    border-radius: 12px;

    box-shadow: 
        0 1px 2px rgba(0,0,0,0.04),
        inset 0 1px 0 rgba(255,255,255,0.4);
}

.chart-card:hover {
    border-color: rgba(17,24,39,0.12);
}

/* BIAR GRID CHART GA TERLALU KONTRAS */
canvas {
    filter: saturate(0.95);
}
</style>

<!-- ================= HEADER ================= -->
<div class="page-header mb-3">
    <h3>Dashboard Siswa</h3>
    <p>Aktivitas peminjaman buku Anda</p>
</div>

<!-- ================= CARDS ================= -->
<div class="row g-2">

    <div class="col-md-3 col-sm-6">
        <div class="card dashboard-card d-flex flex-row">
            <div class="card-indicator indicator-success"></div>
            <div class="card-body">
                <h6>Total Peminjaman</h6>
                <h3>{{ $totalPinjam ?? 0 }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-3 col-sm-6">
        <div class="card dashboard-card d-flex flex-row">
            <div class="card-indicator indicator-warning"></div>
            <div class="card-body">
                <h6>Masih Dipinjam</h6>
                <h3>{{ $aktif ?? 0 }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-3 col-sm-6">
        <div class="card dashboard-card d-flex flex-row">
            <div class="card-indicator indicator-primary"></div>
            <div class="card-body">
                <h6>Sudah Dikembalikan</h6>
                <h3>{{ $selesai ?? 0 }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-3 col-sm-6">
        <div class="card dashboard-card d-flex flex-row">
            <div class="card-indicator indicator-danger"></div>
            <div class="card-body">
                <h6>Total Denda</h6>
                <h3>Rp {{ number_format($totalDenda ?? 0, 0, ',', '.') }}</h3>
            </div>
        </div>
    </div>

</div>

<!-- ================= CHART ================= -->
<div class="row g-3 mt-3">
    <div class="col-12">
        <div class="card chart-card">
            <div class="card-body">
                <h6>📈 Grafik Peminjaman Buku</h6>
                <canvas id="chartPeminjaman" height="100"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- ================= INFO ================= -->
<div class="row g-3 mt-3">

    <div class="col-md-6">
        <div class="card dashboard-card">
            <div class="card-body">
                <h6>📌 Informasi Peminjaman</h6>
                <p style="font-size:13px;color:#6b7280;margin:0;">
                    Pastikan mengembalikan buku sebelum batas waktu untuk menghindari denda.
                </p>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card dashboard-card">
            <div class="card-body">
                <h6>📊 Status Ringkasan</h6>
                <p style="font-size:13px;color:#6b7280;margin:0;">
                    Data peminjaman Anda ditampilkan secara real-time berdasarkan aktivitas terakhir.
                </p>
            </div>
        </div>
    </div>

</div>

<!-- ================= SCRIPT ================= -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
const chartData = @json($chart ?? []);

const bulanLabel = [
    'Jan','Feb','Mar','Apr','Mei','Jun',
    'Jul','Agu','Sep','Okt','Nov','Des'
];

let dataBulanan = Array(12).fill(0);

Object.keys(chartData).forEach(bulan => {
    dataBulanan[bulan - 1] = chartData[bulan];
});

const ctx = document.getElementById('chartPeminjaman').getContext('2d');

new Chart(ctx, {
    type: 'line',
    data: {
        labels: bulanLabel,
        datasets: [{
            label: 'Jumlah Peminjaman',
            data: dataBulanan,
            tension: 0.4,
            fill: true,
            borderWidth: 2,
            borderColor: '#4f46e5',
            backgroundColor: 'rgba(79,70,229,0.08)',
            pointBackgroundColor: '#6366f1',
            pointRadius: 4,
            pointHoverRadius: 6
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { display: false }
        },
        scales: {
            x: {
                grid: { color: 'rgba(0,0,0,0.04)' }
            },
            y: {
                beginAtZero: true,
                grid: { color: 'rgba(0,0,0,0.04)' },
                ticks: { stepSize: 1 }
            }
        }
    }
});
</script>