@extends('layouts.app')

@section('title', 'Notifikasi')

@section('content')

<!-- ================= STYLE (SAMA PERSIS DENGAN DASHBOARD) ================= -->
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
.card {
    background: #fff;
    border: 1px solid rgba(17,24,39,0.08);
    border-radius: 12px;

    box-shadow: 
        0 1px 2px rgba(0,0,0,0.04),
        inset 0 1px 0 rgba(255,255,255,0.4);

    transition: .2s ease;
}

.card:hover {
    border-color: rgba(17,24,39,0.12);
}

/* LIST GROUP */
.list-group-item {
    border: none;
    border-bottom: 1px solid rgba(17,24,39,0.06);
    background: transparent;
    transition: .2s ease;
}

.list-group-item:last-child {
    border-bottom: none;
}

/* HOVER */
.list-group-item:hover {
    background: #f9fafb;
}

/* UNREAD (LEBIH SOFT, SESUAI DASHBOARD) */
.list-group-item.bg-light {
    background: rgba(79,70,229,0.04) !important;
}

/* TITLE */
.list-group-item h6 {
    font-size: 14px;
    color: #111827;
}

/* TEXT */
.list-group-item p {
    font-size: 13px;
    color: #6b7280;
}

/* TIME */
.list-group-item small {
    color: #9ca3af;
}

/* BADGE (SAMAKAN DENGAN DASHBOARD FEEL) */
.badge {
    font-size: 11px;
    padding: 4px 8px;
    border-radius: 999px;
}

/* BUTTON PRIMARY (INDIGO DASHBOARD) */
.btn-primary {
    background: #4f46e5;
    border: none;
}

.btn-primary:hover {
    background: #4338ca;
}

/* BUTTON OUTLINE */
.btn-outline-primary {
    border-color: #4f46e5;
    color: #4f46e5;
}

.btn-outline-primary:hover {
    background: #4f46e5;
    color: #fff;
}

/* BUTTON SIZE */
.btn-sm {
    font-size: 12px;
    padding: 6px 10px;
    border-radius: 8px;
}

/* FOOTER */
.border-top {
    border-color: rgba(17,24,39,0.08) !important;
}
</style>

<!-- ================= HEADER ================= -->
<div class="page-header mb-4">
    <h3 class="mb-1">Notifikasi</h3>
    <p class="mb-0 text-muted">Informasi terbaru terkait aktivitas akun Anda</p>
</div>

@if($notifications->isEmpty())
<div class="card">
    <div class="card-body text-center py-5">
        <p class="text-muted mb-0">Belum ada notifikasi</p>
    </div>
</div>
@else

<div class="card">
    <div class="card-body p-0">

        <div class="list-group list-group-flush">

            @foreach ($notifications as $notif)
            <div class="list-group-item px-4 py-3 {{ !$notif->dibaca ? 'bg-light' : '' }}">

                <div class="d-flex flex-column flex-md-row justify-content-between align-items-start gap-3">

                    <div class="flex grow">

                        <div class="d-flex align-items-center gap-2 mb-1">
                            <h6 class="fw-semibold mb-0">
                                {{ $notif->judul }}
                            </h6>

                            @if(!$notif->dibaca)
                            <span class="badge bg-danger bg-opacity-10 text-danger">
                                Baru
                            </span>
                            @endif
                        </div>

                        <p class="text-muted mb-2">
                            {{ $notif->pesan }}
                        </p>

                        <small class="text-muted">
                            {{ $notif->created_at->diffForHumans() }}
                        </small>

                    </div>

                    <div class="d-flex flex-row flex-md-column gap-2">

                        @if($notif->url)
                        <a href="{{ $notif->url }}" class="btn btn-sm btn-primary">
                            Lihat Detail
                        </a>
                        @endif

                        @if(!$notif->dibaca)
                        <form action="{{ route('peminjam.notifikasi.baca', $notif->id) }}" method="POST">
                            @csrf
                            <button class="btn btn-sm btn-outline-primary w-100">
                                Tandai Dibaca
                            </button>
                        </form>
                        @endif

                    </div>

                </div>

            </div>
            @endforeach

        </div>

    </div>

    <div class="d-flex flex-wrap justify-content-between align-items-center p-3 border-top">

        <div class="small text-muted">
            Menampilkan {{ $notifications->firstItem() }} - {{ $notifications->lastItem() }} dari
            {{ $notifications->total() }} data
        </div>

        <div>
            {{ $notifications->links('vendor.pagination.custom') }}
        </div>

    </div>

</div>

@endif
@endsection