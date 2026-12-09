@php
    $__role = auth()->user()->role;
    $__layout = in_array($__role, ['admin', 'petugas', 'masyarakat']) ? 'layouts.' . $__role : 'layouts.masyarakat';
@endphp

@extends($__layout)

@section('title', 'Notifikasi')
@section('header', 'Notifikasi')
@section('breadcrumb', 'Notifikasi')

@push('styles')
<style>
    .nt-head { display:flex; justify-content:space-between; align-items:center; gap:15px; flex-wrap:wrap; margin-bottom:22px; }
    .nt-head h1 { font-size:25px; color:#172b4d; margin-bottom:6px; }
    .nt-head p { color:#8995a7; font-size:13px; }
    .nt-btn { background:#1765a5; color:#fff; border:0; padding:11px 17px; border-radius:9px; font-size:12px; font-weight:700; cursor:pointer; }
    .nt-btn:hover { background:#124c80; }
    .nt-flash { background:#e8f8ef; color:#187847; padding:13px 16px; border-radius:10px; margin-bottom:18px; font-size:13px; }
    .nt-card { background:#fff; border:1px solid #edf1f6; border-radius:15px; box-shadow:0 4px 18px rgba(30,50,80,.04); overflow:hidden; }
    .nt-item { display:flex; gap:14px; padding:18px 22px; border-bottom:1px solid #f1f4f8; text-decoration:none; color:#52647d; align-items:flex-start; }
    .nt-item:last-child { border-bottom:0; }
    .nt-item:hover { background:#f8fbfe; }
    .nt-item.unread { background:#f0f7ff; }
    .nt-dot { width:10px; height:10px; border-radius:50%; background:#d5dde8; margin-top:6px; flex-shrink:0; }
    .nt-item.unread .nt-dot { background:#1765a5; }
    .nt-body strong { display:block; color:#172b4d; font-size:14px; margin-bottom:5px; }
    .nt-body p { font-size:13px; line-height:1.6; }
    .nt-body small { display:block; margin-top:7px; font-size:11px; color:#9aa7b8; }
    .nt-empty { text-align:center; padding:55px 20px; color:#8995a7; font-size:13px; }
    .nt-empty div { font-size:42px; margin-bottom:10px; }
    .nt-pager { margin-top:18px; display:flex; gap:8px; flex-wrap:wrap; }
    .nt-pager a, .nt-pager span { padding:8px 13px; border-radius:8px; font-size:12px; text-decoration:none; background:#fff; border:1px solid #e3eaf2; color:#52647d; }
    .nt-pager .cur { background:#1765a5; color:#fff; border-color:#1765a5; }
</style>
@endpush

@section('content')

<div class="nt-head">
    <div>
        <h1>Notifikasi</h1>
        <p>Pemberitahuan status pengajuan dan aktivitas terbaru Anda. {{ $belumDibaca }} belum dibaca.</p>
    </div>

    @if($belumDibaca > 0)
        <form action="{{ route('notifikasi.baca-semua') }}" method="POST">
            @csrf
            <button type="submit" class="nt-btn">✓ Tandai semua dibaca</button>
        </form>
    @endif
</div>

@if(session('success'))
    <div class="nt-flash">{{ session('success') }}</div>
@endif

<div class="nt-card">
    @forelse($notifikasi as $n)
        <a href="{{ route('notifikasi.buka', $n->id) }}" class="nt-item {{ $n->sudah_dibaca ? '' : 'unread' }}">
            <span class="nt-dot"></span>
            <div class="nt-body">
                <strong>{{ $n->judul }}</strong>
                <p>{{ $n->pesan }}</p>
                <small>{{ $n->created_at->format('d-m-Y H:i') }} · {{ $n->created_at->diffForHumans() }}</small>
            </div>
        </a>
    @empty
        <div class="nt-empty">
            <div>🔔</div>
            Belum ada notifikasi.
        </div>
    @endforelse
</div>

@if($notifikasi->hasPages())
    <div class="nt-pager">
        @if(!$notifikasi->onFirstPage())
            <a href="{{ $notifikasi->previousPageUrl() }}">← Sebelumnya</a>
        @endif
        <span class="cur">Halaman {{ $notifikasi->currentPage() }} / {{ $notifikasi->lastPage() }}</span>
        @if($notifikasi->hasMorePages())
            <a href="{{ $notifikasi->nextPageUrl() }}">Berikutnya →</a>
        @endif
    </div>
@endif

@endsection
