@php
    $__role = auth()->user()->role === 'petugas' ? 'petugas' : 'admin';
@endphp

@extends('layouts.' . $__role)

@section('title', 'Daftar Dokumen')
@section('header', 'Daftar Dokumen Pengajuan')
@section('breadcrumb', 'Daftar Dokumen')

@push('styles')
<style>
    .sd-head { margin-bottom:22px; }
    .sd-head h1 { font-size:25px; color:#172b4d; margin-bottom:6px; }
    .sd-head p { color:#8995a7; font-size:13px; }
    .sd-card { background:#fff; border:1px solid #edf1f6; border-radius:15px; box-shadow:0 4px 18px rgba(30,50,80,.04); padding:22px; }
    .sd-filter { display:flex; gap:10px; flex-wrap:wrap; margin-bottom:18px; }
    .sd-filter input, .sd-filter select { padding:11px 13px; border:1px solid #d9e1ec; border-radius:9px; font-size:13px; background:#fff; font-family:inherit; }
    .sd-filter input { flex:1; min-width:200px; }
    .sd-btn { background:#1765a5; color:#fff; padding:11px 17px; border-radius:9px; font-size:12px; font-weight:700; text-decoration:none; border:0; cursor:pointer; display:inline-block; }
    .sd-btn.gray { background:#e5e7eb; color:#334155; }
    .sd-table { width:100%; border-collapse:collapse; min-width:820px; }
    .sd-table th { background:#f2f6fb; color:#52647d; text-align:left; padding:14px; font-size:12px; }
    .sd-table td { padding:14px; border-bottom:1px solid #edf1f6; color:#52647d; font-size:12px; vertical-align:middle; }
    .sd-table tr:hover td { background:#f9fbfe; }
    .sd-file { display:flex; align-items:center; gap:10px; }
    .sd-file .ic { font-size:21px; }
    .sd-file strong { display:block; color:#172b4d; font-size:12.5px; }
    .sd-file small { color:#8995a7; font-size:11px; }
    .sd-act { display:flex; gap:7px; }
    .sd-act a { padding:6px 10px; border-radius:7px; font-size:11px; font-weight:700; text-decoration:none; }
    .sd-view { background:#e8f1ff; color:#1d4ed8; }
    .sd-down { background:#e6f7ee; color:#166534; }
    .sd-badge { display:inline-block; padding:4px 9px; border-radius:20px; font-size:11px; font-weight:600; background:#e5e7eb; color:#374151; }
    .sd-empty { text-align:center; padding:45px 15px; color:#8995a7; font-size:13px; }
    .sd-pager { margin-top:18px; display:flex; gap:8px; flex-wrap:wrap; align-items:center; }
    .sd-pager a, .sd-pager span { padding:8px 13px; border-radius:8px; font-size:12px; text-decoration:none; background:#fff; border:1px solid #e3eaf2; color:#52647d; }
    .sd-pager .cur { background:#1765a5; color:#fff; border-color:#1765a5; }
</style>
@endpush

@section('content')

@php $__prefix = $__role . '.dokumen'; @endphp

<div class="sd-head">
    <h1>Daftar Dokumen</h1>
    <p>Seluruh dokumen yang diunggah masyarakat. Total {{ $total }} dokumen.</p>
</div>

<div class="sd-card">

    <form method="GET" action="{{ route($__prefix . '.index') }}" class="sd-filter">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama dokumen, pemohon, atau nomor pengajuan...">

        <select name="jenis">
            <option value="">Semua jenis dokumen</option>
            @foreach($jenisDokumen as $j)
                <option value="{{ $j }}" {{ request('jenis') === $j ? 'selected' : '' }}>{{ $j }}</option>
            @endforeach
        </select>

        <button type="submit" class="sd-btn">Cari</button>

        @if(request()->hasAny(['q', 'jenis']))
            <a href="{{ route($__prefix . '.index') }}" class="sd-btn gray">Reset</a>
        @endif
    </form>

    <div style="overflow-x:auto;">
        <table class="sd-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Dokumen</th>
                    <th>Jenis</th>
                    <th>Pemohon</th>
                    <th>Pengajuan</th>
                    <th>Ukuran</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($dokumen as $item)
                    @php
                        $ukuran = (int) $item->ukuran_file;
                        $ukuranTampil = $ukuran >= 1048576
                            ? number_format($ukuran / 1048576, 2, ',', '.') . ' MB'
                            : number_format($ukuran / 1024, 1, ',', '.') . ' KB';
                    @endphp
                    <tr>
                        <td>{{ $dokumen->firstItem() + $loop->index }}</td>
                        <td>
                            <div class="sd-file">
                                <span class="ic">{{ \App\Support\DokumenFile::ikon($item->tipe_file) }}</span>
                                <div>
                                    <strong>{{ $item->nama_dokumen }}</strong>
                                    <small>{{ $item->nama_file ?? basename($item->file_path) }}</small>
                                </div>
                            </div>
                        </td>
                        <td>{{ $item->jenis_dokumen ?? '-' }}</td>
                        <td>{{ $item->nama_pemohon }}</td>
                        <td>
                            <strong style="color:#172b4d;">{{ $item->nomor_pengajuan }}</strong><br>
                            <span class="sd-badge">{{ \App\Models\Pengajuan::labelStatus($item->status_pengajuan) }}</span>
                        </td>
                        <td>{{ $ukuranTampil }}</td>
                        <td>{{ \Carbon\Carbon::parse($item->created_at)->format('d-m-Y H:i') }}</td>
                        <td>
                            <div class="sd-act">
                                <a class="sd-view" href="{{ route($__prefix . '.lihat', $item->id) }}" target="_blank">Lihat</a>
                                <a class="sd-down" href="{{ route($__prefix . '.unduh', $item->id) }}">Unduh</a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="sd-empty">Belum ada dokumen yang diunggah.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($dokumen->hasPages())
        <div class="sd-pager">
            @if(!$dokumen->onFirstPage())
                <a href="{{ $dokumen->previousPageUrl() }}">← Sebelumnya</a>
            @endif
            <span class="cur">Halaman {{ $dokumen->currentPage() }} / {{ $dokumen->lastPage() }}</span>
            @if($dokumen->hasMorePages())
                <a href="{{ $dokumen->nextPageUrl() }}">Berikutnya →</a>
            @endif
        </div>
    @endif
</div>

@endsection
