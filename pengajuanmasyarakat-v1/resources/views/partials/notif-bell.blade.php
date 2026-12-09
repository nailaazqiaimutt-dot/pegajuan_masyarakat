@php
    $__uid = auth()->id();
    $__unread = 0;
    $__latest = collect();

    try {
        $__unread = \Illuminate\Support\Facades\DB::table('notifikasis')
            ->where('user_id', $__uid)->where('sudah_dibaca', false)->count();

        $__latest = \Illuminate\Support\Facades\DB::table('notifikasis')
            ->where('user_id', $__uid)->orderByDesc('id')->limit(5)->get();
    } catch (\Throwable $e) {
        // Tabel notifikasi belum tersedia: bell tetap tampil kosong.
    }
@endphp

<style>
    .nb-wrap { position: relative; display: inline-block; }
    .nb-btn {
        position: relative; width: 42px; height: 42px; border-radius: 12px;
        border: 1px solid #e3eaf2; background: #fff; cursor: pointer;
        font-size: 18px; line-height: 1; display: inline-flex;
        align-items: center; justify-content: center;
        box-shadow: 0 3px 15px rgba(30,50,80,.05);
    }
    .nb-btn:hover { background: #f4f8fc; }
    .nb-badge {
        position: absolute; top: -6px; right: -6px; min-width: 19px; height: 19px;
        padding: 0 5px; border-radius: 20px; background: #e5484d; color: #fff;
        font-size: 10px; font-weight: 700; display: flex; align-items: center;
        justify-content: center; border: 2px solid #fff; font-family: Arial, sans-serif;
    }
    .nb-menu {
        display: none; position: absolute; right: 0; top: 52px; width: 330px;
        max-width: calc(100vw - 30px); background: #fff; border: 1px solid #e3eaf2;
        border-radius: 14px; box-shadow: 0 18px 45px rgba(20,43,69,.16);
        z-index: 3000; overflow: hidden; text-align: left;
    }
    .nb-menu.open { display: block; }
    .nb-head {
        padding: 14px 16px; font-size: 13px; font-weight: 700; color: #172b4d;
        border-bottom: 1px solid #edf1f6; display: flex; justify-content: space-between;
        font-family: Arial, sans-serif;
    }
    .nb-item {
        display: block; padding: 12px 16px; text-decoration: none; color: #52647d;
        border-bottom: 1px solid #f1f4f8; font-family: Arial, sans-serif;
    }
    .nb-item:hover { background: #f6f9fd; }
    .nb-item.unread { background: #f0f7ff; }
    .nb-item strong { display: block; font-size: 12px; color: #172b4d; margin-bottom: 3px; }
    .nb-item span { display: block; font-size: 11px; line-height: 1.5; }
    .nb-item small { display: block; font-size: 10px; color: #9aa7b8; margin-top: 4px; }
    .nb-empty { padding: 26px 16px; text-align: center; font-size: 12px; color: #8995a7; font-family: Arial, sans-serif; }
    .nb-foot { display: block; padding: 12px; text-align: center; font-size: 12px; font-weight: 700; color: #1765a5; text-decoration: none; font-family: Arial, sans-serif; }
    .nb-foot:hover { background: #f6f9fd; }
</style>

<div class="nb-wrap" id="nbWrap">
    <button type="button" class="nb-btn" id="nbBtn" aria-label="Notifikasi" title="Notifikasi">
        🔔
        @if($__unread > 0)
            <span class="nb-badge">{{ $__unread > 99 ? '99+' : $__unread }}</span>
        @endif
    </button>

    <div class="nb-menu" id="nbMenu">
        <div class="nb-head">
            <span>Notifikasi</span>
            <span style="color:#8995a7;font-weight:500;">{{ $__unread }} belum dibaca</span>
        </div>

        @forelse($__latest as $__n)
            <a class="nb-item {{ $__n->sudah_dibaca ? '' : 'unread' }}"
               href="{{ route('notifikasi.buka', $__n->id) }}">
                <strong>{{ $__n->judul }}</strong>
                <span>{{ \Illuminate\Support\Str::limit($__n->pesan, 90) }}</span>
                <small>{{ \Carbon\Carbon::parse($__n->created_at)->diffForHumans() }}</small>
            </a>
        @empty
            <div class="nb-empty">Belum ada notifikasi.</div>
        @endforelse

        <a class="nb-foot" href="{{ route('notifikasi.index') }}">Lihat semua notifikasi →</a>
    </div>
</div>

<script>
    (function () {
        var btn = document.getElementById('nbBtn');
        var menu = document.getElementById('nbMenu');
        var wrap = document.getElementById('nbWrap');
        if (!btn || !menu) return;
        btn.addEventListener('click', function (e) {
            e.stopPropagation();
            menu.classList.toggle('open');
        });
        document.addEventListener('click', function (e) {
            if (!wrap.contains(e.target)) menu.classList.remove('open');
        });
    })();
</script>
