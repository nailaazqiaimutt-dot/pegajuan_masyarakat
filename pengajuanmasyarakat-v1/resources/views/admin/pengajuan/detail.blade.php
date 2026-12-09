
@extends('layouts.admin')

@section('content')

<style>
    .detail-wrap { padding:25px; color:#17324a; }
    .detail-card { background:white; padding:25px; border-radius:15px; margin-bottom:20px; box-shadow:0 5px 20px #17324a0c; }
    .detail-grid { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:20px; }
    .detail-item small { display:block; color:#8192a3; margin-bottom:7px; }
    .detail-item strong { font-size:14px; }
    .btn { display:inline-block; padding:11px 16px; border-radius:9px; text-decoration:none; border:0; font-weight:700; font-size:12px; cursor:pointer; }
    .primary { background:#087e8b; color:white; }
    .light { background:#edf4f6; color:#345; }
    .alert { padding:13px; background:#e4f8ed; color:#167447; border-radius:9px; margin-bottom:15px; }
    @media(max-width:600px) { .detail-grid {grid-template-columns:1fr;} .detail-wrap {padding:15px;} }
</style>

<div class="detail-wrap">

    <h2>Detail Pengajuan</h2>
    <p style="color:#8192a3;margin-bottom:20px;">Informasi lengkap pengajuan masyarakat.</p>

    @if(session('success'))
        <div class="alert">{{ session('success') }}</div>
    @endif

    <div class="detail-card">
        <h3>Informasi Pengajuan</h3>

        <div class="detail-grid">
            <div class="detail-item">
                <small>Nomor Pengajuan</small>
                <strong>{{ $pengajuan->nomor_pengajuan }}</strong>
            </div>

            <div class="detail-item">
                <small>Status</small>
                <strong>{{ ucfirst(str_replace('_', ' ', $pengajuan->status)) }}</strong>
            </div>

            <div class="detail-item">
                <small>Nama Pemohon</small>
                <strong>{{ $pengajuan->masyarakat?->user?->name ?? '-' }}</strong>
            </div>

            <div class="detail-item">
                <small>Kategori</small>
                <strong>{{ $pengajuan->kategori?->nama_kategori ?? '-' }}</strong>
            </div>

            <div class="detail-item">
                <small>Judul Pengajuan</small>
                <strong>{{ $pengajuan->judul_pengajuan }}</strong>
            </div>

            <div class="detail-item">
                <small>Tanggal Pengajuan</small>
                <strong>{{ $pengajuan->tanggal_pengajuan?->format('d-m-Y') ?? '-' }}</strong>
            </div>
        </div>

        <hr style="border:0;border-top:1px solid #edf1f3;margin:22px 0;">

        <h4>Isi Pengajuan</h4>
        <p style="line-height:1.8;white-space:pre-line;">
            {{ $pengajuan->isi_pengajuan }}
        </p>

        <h4 style="margin-top:22px;">Catatan Admin</h4>
        <p style="line-height:1.8;white-space:pre-line;">
            {{ $pengajuan->catatan ?: 'Belum ada catatan.' }}
        </p>
    </div>

    <div class="detail-card">
        <h3>Dokumen Lampiran</h3>

        @forelse($pengajuan->dokumen as $dokumen)
            <p style="margin:12px 0;">
                📄 {{ $dokumen->nama_dokumen }}
                <a href="{{ \Illuminate\Support\Facades\Storage::url($dokumen->file_path) }}"
                   target="_blank"
                   style="color:#087e8b;font-weight:bold;">
                    Lihat Dokumen
                </a>
            </p>
        @empty
            <p style="color:#8192a3;">Belum ada dokumen lampiran.</p>
        @endforelse
    </div>

    <a href="{{ route('admin.pengajuan.index') }}" class="btn light">← Kembali</a>

    <a href="{{ route('admin.pengajuan.edit', $pengajuan->id) }}" class="btn primary">Ubah Pengajuan</a>

    <a href="{{ route('admin.pengajuan.cetak', $pengajuan->id) }}" target="_blank" class="btn light">Cetak</a>

</div>

@endsection
