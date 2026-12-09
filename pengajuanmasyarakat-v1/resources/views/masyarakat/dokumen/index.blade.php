@extends('layouts.masyarakat')

@section('title', 'Dokumen')

@push('styles')
<style>
    .dk-top { display:flex; justify-content:space-between; align-items:center; gap:15px; flex-wrap:wrap; margin-bottom:24px; }
    .dk-btn { background:#2563eb; color:#fff; padding:12px 18px; border-radius:9px; text-decoration:none; font-weight:600; font-size:13px; display:inline-block; border:0; cursor:pointer; }
    .dk-btn:hover { background:#1d4ed8; }
    .dk-btn.gray { background:#e5e7eb; color:#334155; }
    .dk-filter { display:flex; gap:10px; flex-wrap:wrap; margin-bottom:20px; }
    .dk-filter input, .dk-filter select { padding:11px 13px; border:1px solid #d9e1ec; border-radius:9px; font-size:13px; background:#fff; font-family:inherit; }
    .dk-filter input { flex:1; min-width:200px; }
    .dk-file { display:flex; align-items:center; gap:11px; }
    .dk-file .ic { font-size:22px; }
    .dk-file strong { display:block; color:#172b4d; font-size:12.5px; }
    .dk-file small { color:#8995a7; font-size:11px; }
    .dk-act { display:flex; gap:7px; flex-wrap:wrap; }
    .dk-act a, .dk-act button { padding:6px 10px; border-radius:7px; font-size:11px; font-weight:700; text-decoration:none; border:0; cursor:pointer; font-family:inherit; }
    .dk-view { background:#e8f1ff; color:#1d4ed8; }
    .dk-down { background:#e6f7ee; color:#166534; }
    .dk-del  { background:#fee2e2; color:#991b1b; }
    .dk-badge { display:inline-block; padding:5px 10px; border-radius:20px; font-size:11px; font-weight:600; background:#e5e7eb; color:#374151; }
    .dk-empty { text-align:center; padding:45px 15px; }
    .dk-pager { margin-top:18px; display:flex; gap:8px; flex-wrap:wrap; align-items:center; }
    .dk-pager a, .dk-pager span { padding:8px 13px; border-radius:8px; font-size:12px; text-decoration:none; background:#fff; border:1px solid #e3eaf2; color:#52647d; }
    .dk-pager .cur { background:#2563eb; color:#fff; border-color:#2563eb; }
</style>
@endpush

@section('content')

<div class="dk-top">
    <div class="page-heading" style="margin:0;">
        <h1>Dokumen Pengajuan</h1>
        <p>Daftar dokumen yang sudah kamu unggah untuk pengajuan bantuan.</p>
    </div>

    <a href="{{ route('masyarakat.dokumen.upload') }}" class="dk-btn">⬆ Upload Dokumen</a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

<div class="card" style="padding:24px;">

    <h3 style="margin-bottom:18px;">Daftar Dokumen Saya ({{ $dokumen->total() }})</h3>

    <form method="GET" action="{{ route('masyarakat.dokumen.index') }}" class="dk-filter">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama dokumen, jenis, atau nomor pengajuan...">

        <select name="pengajuan_id">
            <option value="">Semua pengajuan</option>
            @foreach($pengajuanSaya as $p)
                <option value="{{ $p->id }}" {{ (string) request('pengajuan_id') === (string) $p->id ? 'selected' : '' }}>
                    {{ $p->nomor_pengajuan }} — {{ \Illuminate\Support\Str::limit($p->judul_pengajuan, 30) }}
                </option>
            @endforeach
        </select>

        <button type="submit" class="dk-btn">Cari</button>

        @if(request()->hasAny(['q', 'pengajuan_id']))
            <a href="{{ route('masyarakat.dokumen.index') }}" class="dk-btn gray">Reset</a>
        @endif
    </form>

    @if($dokumen->isEmpty())
        <div class="dk-empty">
            <div style="font-size:42px;margin-bottom:12px;">📁</div>
            <h3 style="margin-bottom:8px;">Belum Ada Dokumen</h3>
            <p style="color:#64748b;margin-bottom:20px;">
                Unggah dokumen persyaratan seperti KTP, KK, dan surat keterangan untuk pengajuanmu.
            </p>
            <a href="{{ route('masyarakat.dokumen.upload') }}" class="dk-btn">Upload Dokumen Sekarang</a>
        </div>
    @else
        <div style="overflow-x:auto;">
            <table class="table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Dokumen</th>
                        <th>Jenis</th>
                        <th>Pengajuan</th>
                        <th>Ukuran</th>
                        <th>Tanggal Upload</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($dokumen as $item)
                        @php
                            $ukuran = (int) $item->ukuran_file;
                            $ukuranTampil = $ukuran >= 1048576
                                ? number_format($ukuran / 1048576, 2, ',', '.') . ' MB'
                                : number_format($ukuran / 1024, 1, ',', '.') . ' KB';
                            $bolehHapus = in_array($item->status_pengajuan, \App\Support\DokumenFile::STATUS_BOLEH_HAPUS, true);
                        @endphp
                        <tr>
                            <td>{{ $dokumen->firstItem() + $loop->index }}</td>
                            <td>
                                <div class="dk-file">
                                    <span class="ic">{{ \App\Support\DokumenFile::ikon($item->tipe_file) }}</span>
                                    <div>
                                        <strong>{{ $item->nama_dokumen }}</strong>
                                        <small>{{ $item->nama_file ?? basename($item->file_path) }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $item->jenis_dokumen ?? '-' }}</td>
                            <td>
                                <strong style="color:#172b4d;">{{ $item->nomor_pengajuan }}</strong><br>
                                <span class="dk-badge">{{ \App\Models\Pengajuan::labelStatus($item->status_pengajuan) }}</span>
                            </td>
                            <td>{{ $ukuranTampil }}</td>
                            <td>{{ \Carbon\Carbon::parse($item->created_at)->format('d-m-Y H:i') }}</td>
                            <td>
                                <div class="dk-act">
                                    <a class="dk-view" href="{{ route('masyarakat.dokumen.lihat', $item->id) }}" target="_blank">Lihat</a>
                                    <a class="dk-down" href="{{ route('masyarakat.dokumen.unduh', $item->id) }}">Unduh</a>
                                    @if($bolehHapus)
                                        <form action="{{ route('masyarakat.dokumen.destroy', $item->id) }}" method="POST"
                                              onsubmit="return confirm('Hapus dokumen ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="dk-del">Hapus</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if($dokumen->hasPages())
            <div class="dk-pager">
                @if(!$dokumen->onFirstPage())
                    <a href="{{ $dokumen->previousPageUrl() }}">← Sebelumnya</a>
                @endif
                <span class="cur">Halaman {{ $dokumen->currentPage() }} / {{ $dokumen->lastPage() }}</span>
                @if($dokumen->hasMorePages())
                    <a href="{{ $dokumen->nextPageUrl() }}">Berikutnya →</a>
                @endif
            </div>
        @endif
    @endif
</div>

@endsection
