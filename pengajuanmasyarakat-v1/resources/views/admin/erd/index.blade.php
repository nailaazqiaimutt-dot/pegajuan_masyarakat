@extends('layouts.admin')

@section('title', 'ERD Database')
@section('breadcrumb', 'ERD Database')

@push('styles')
<style>
    .erd-head { display:flex; justify-content:space-between; align-items:center; gap:15px; flex-wrap:wrap; margin-bottom:22px; }
    .erd-head h1 { font-size:25px; color:#172b4d; margin-bottom:6px; }
    .erd-head p { color:#8995a7; font-size:13px; }
    .erd-actions { display:flex; gap:10px; flex-wrap:wrap; }
    .erd-btn { background:#087e8b; color:#fff; padding:11px 17px; border-radius:9px; font-size:12px; font-weight:700; text-decoration:none; border:0; cursor:pointer; display:inline-block; }
    .erd-btn:hover { background:#075b69; }
    .erd-btn.gray { background:#e5e7eb; color:#334155; }
    .erd-card { background:#fff; border:1px solid #edf1f6; border-radius:15px; box-shadow:0 4px 18px rgba(30,50,80,.04); padding:20px; margin-bottom:22px; }
    .erd-card h3 { font-size:16px; color:#172b4d; margin-bottom:14px; }
    .erd-view { overflow:auto; border:1px solid #edf1f6; border-radius:12px; background:#fff; max-height:78vh; text-align:center; }
    .erd-view img { display:block; margin:0 auto; transition:width .15s; width:100%; min-width:700px; }
    .erd-grid { display:grid; grid-template-columns:minmax(0,1.4fr) minmax(0,1fr); gap:22px; }
    .erd-grid > *, .erd-card { min-width:0; }
    .erd-table { width:100%; border-collapse:collapse; }
    .erd-table th { background:#f2f6fb; color:#52647d; text-align:left; padding:12px; font-size:12px; }
    .erd-table td { padding:12px; border-bottom:1px solid #edf1f6; color:#52647d; font-size:12px; vertical-align:top; }
    .erd-table code { background:#eef6f7; color:#075b69; padding:2px 7px; border-radius:6px; font-size:11.5px; }
    .erd-legend { font-size:12px; color:#8995a7; margin-top:12px; line-height:1.8; }
    @media (max-width:1000px){ .erd-grid{grid-template-columns:1fr;} }
</style>
@endpush

@section('content')

<div class="erd-head">
    <div>
        <h1>ERD Database</h1>
        <p>Entity Relationship Diagram sistem pengajuan masyarakat — {{ count($entitas) }} tabel, {{ count($relasi) }} relasi.</p>
    </div>

    <div class="erd-actions">
        <button type="button" class="erd-btn gray" onclick="zoomErd(-10)">− Perkecil</button>
        <button type="button" class="erd-btn gray" onclick="zoomErd(10)">+ Perbesar</button>
        <button type="button" class="erd-btn gray" onclick="zoomErd(0)">Reset</button>
        <a href="{{ asset('erd/erd.svg') }}" target="_blank" class="erd-btn">Buka Penuh</a>
        <a href="{{ asset('erd/erd.png') }}" download="ERD-pengajuan-masyarakat.png" class="erd-btn">⬇ Unduh PNG</a>
    </div>
</div>

<div class="erd-card">
    <div class="erd-view">
        <img id="erdImg" src="{{ asset('erd/erd.svg') }}" alt="ERD Database Pengajuan Masyarakat">
    </div>
    <div class="erd-legend">
        <strong>PK</strong> = Primary Key · <strong>FK</strong> = Foreign Key · <strong>UK</strong> = Unique ·
        Garis <code style="background:#eef6f7;padding:1px 6px;border-radius:5px;">||</code> = tepat satu,
        <code style="background:#eef6f7;padding:1px 6px;border-radius:5px;">o{</code> = nol atau banyak,
        <code style="background:#eef6f7;padding:1px 6px;border-radius:5px;">|o</code> = nol atau satu.
    </div>
</div>

<div class="erd-grid">

    <div class="erd-card">
        <h3>Daftar Tabel</h3>
        <div style="overflow-x:auto;">
            <table class="erd-table">
                <thead><tr><th>Tabel</th><th>Fungsi</th><th>Kunci Relasi</th></tr></thead>
                <tbody>
                    @foreach($entitas as $e)
                        <tr>
                            <td><code>{{ $e[0] }}</code></td>
                            <td>{{ $e[1] }}</td>
                            <td>{{ $e[2] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="erd-card">
        <h3>Daftar Relasi</h3>
        <div style="overflow-x:auto;">
            <table class="erd-table">
                <thead><tr><th>Induk</th><th>Anak</th><th>Kardinalitas</th></tr></thead>
                <tbody>
                    @foreach($relasi as $r)
                        <tr>
                            <td><code>{{ $r[0] }}</code></td>
                            <td><code>{{ $r[1] }}</code></td>
                            <td>{{ $r[2] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</div>

@endsection

@push('scripts')
<script>
    var erdZoom = 100;
    function zoomErd(delta) {
        erdZoom = delta === 0 ? 100 : Math.min(300, Math.max(40, erdZoom + delta));
        document.getElementById('erdImg').style.width = erdZoom + '%';
    }
</script>
@endpush
