
@extends('layouts.admin')

@section('content')

<style>
    .detail-page {
        padding: 10px 5px 30px;
        color: #243247;
    }

    .detail-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 25px;
    }

    .detail-header h3 {
        font-size: 25px;
        font-weight: 700;
        margin-bottom: 5px;
        color: #17324d;
    }

    .detail-header p {
        color: #7b8794;
        margin: 0;
    }

    .btn-back {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: #173b57;
        color: white;
        padding: 11px 18px;
        border-radius: 9px;
        text-decoration: none;
        font-weight: 600;
        transition: .2s;
    }

    .btn-back:hover {
        background: #0d293e;
        color: white;
        transform: translateY(-2px);
    }

    .detail-card {
        background: #fff;
        border-radius: 15px;
        border: 1px solid #e8edf2;
        box-shadow: 0 5px 20px rgba(20, 45, 70, .06);
        margin-bottom: 22px;
        overflow: hidden;
    }

    .detail-card-header {
        padding: 20px 24px;
        border-bottom: 1px solid #edf0f4;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
    }

    .detail-card-header h5 {
        margin: 0;
        font-size: 17px;
        font-weight: 700;
        color: #173b57;
    }

    .detail-card-body {
        padding: 24px;
    }

    .submission-number {
        color: #82909e;
        font-size: 13px;
        margin-top: 6px;
    }

    .submission-title {
        font-size: 21px;
        font-weight: 700;
        color: #20384e;
        margin: 0;
    }

    .status-badge {
        display: inline-block;
        padding: 8px 15px;
        border-radius: 30px;
        font-size: 12px;
        font-weight: 700;
        text-transform: capitalize;
    }

    .status-menunggu {
        background: #fff4d6;
        color: #a66b00;
    }

    .status-diproses {
        background: #dcefff;
        color: #1769aa;
    }

    .status-perlu_perbaikan {
        background: #f0e7ff;
        color: #7041a6;
    }

    .status-disetujui {
        background: #d9f6e7;
        color: #16834b;
    }

    .status-ditolak {
        background: #ffe1e1;
        color: #c03939;
    }

    .status-selesai {
        background: #dce8ff;
        color: #315da8;
    }

    .info-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 22px;
    }

    .info-item {
        min-width: 0;
    }

    .info-label {
        display: block;
        color: #8793a0;
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 7px;
        text-transform: uppercase;
        letter-spacing: .4px;
    }

    .info-value {
        color: #293e52;
        font-size: 14px;
        font-weight: 600;
        overflow-wrap: anywhere;
    }

    .description-box {
        background: #f7f9fb;
        border: 1px solid #edf0f4;
        padding: 17px;
        border-radius: 10px;
        color: #45586a;
        line-height: 1.7;
        white-space: pre-line;
    }

    .document-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        padding: 15px;
        border: 1px solid #e9edf2;
        border-radius: 10px;
        margin-bottom: 10px;
    }

    .document-name {
        font-weight: 600;
        color: #34495e;
        overflow-wrap: anywhere;
    }

    .document-link {
        display: inline-block;
        padding: 8px 13px;
        border: 1px solid #168b91;
        border-radius: 7px;
        color: #168b91;
        text-decoration: none;
        font-size: 12px;
        font-weight: 600;
        white-space: nowrap;
    }

    .document-link:hover {
        background: #168b91;
        color: white;
    }

    .empty-document {
        text-align: center;
        padding: 25px;
        color: #8b98a5;
        background: #f8fafc;
        border-radius: 10px;
    }

    @media (max-width: 768px) {
        .info-grid {
            grid-template-columns: 1fr;
            gap: 17px;
        }

        .detail-card-body {
            padding: 18px;
        }

        .detail-card-header {
            padding: 18px;
        }

        .submission-title {
            font-size: 18px;
        }

        .document-item {
            align-items: flex-start;
            flex-direction: column;
        }
    }
</style>

<div class="container-fluid detail-page">

    {{-- HEADER --}}
    <div class="detail-header">
        <div>
            <h3>Detail Pengajuan</h3>
            <p>Informasi lengkap pengajuan masyarakat</p>
        </div>

        <div style="display:flex; gap:10px; flex-wrap:wrap;">
            <a href="{{ route('admin.pengajuan.edit', $pengajuan->id) }}"
               class="btn-back" style="background:#087e8b;">
                ✎ Ubah Status
            </a>

            <a href="{{ route('admin.pengajuan.index') }}" class="btn-back">
                <i class="fas fa-arrow-left"></i>
                Kembali
            </a>
        </div>
    </div>

    @if(session('success'))
        <div style="background:#e8f8ef;color:#187847;padding:13px 16px;border-radius:10px;margin-bottom:18px;font-size:13px;">
            {{ session('success') }}
        </div>
    @endif

    {{-- INFORMASI UTAMA --}}
    <div class="detail-card">
        <div class="detail-card-header">
            <div>
                <h4 class="submission-title">
                    {{ $pengajuan->judul_pengajuan }}
                </h4>
                <div class="submission-number">
                    Nomor Pengajuan:
                    <strong>{{ $pengajuan->nomor_pengajuan }}</strong>
                </div>
            </div>

            <span class="status-badge status-{{ $pengajuan->status }}">
                {{ str_replace('_', ' ', $pengajuan->status) }}
            </span>
        </div>

        <div class="detail-card-body">

            {{-- DATA PEMOHON --}}
            <h5 class="fw-bold mb-4">
                <i class="fas fa-user text-primary me-2"></i>
                Informasi Pemohon
            </h5>

            <div class="info-grid mb-4">
                <div class="info-item">
                    <span class="info-label">Nama Masyarakat</span>
                    <div class="info-value">
                        {{ $pengajuan->masyarakat?->user?->name ?? '-' }}
                    </div>
                </div>

                <div class="info-item">
                    <span class="info-label">NIK</span>
                    <div class="info-value">
                        {{ $pengajuan->masyarakat?->nik ?? '-' }}
                    </div>
                </div>

                <div class="info-item">
                    <span class="info-label">Nomor HP</span>
                    <div class="info-value">
                        {{ $pengajuan->masyarakat?->user?->no_hp ?? '-' }}
                    </div>
                </div>

                <div class="info-item">
                    <span class="info-label">Alamat</span>
                    <div class="info-value">
                        {{ $pengajuan->masyarakat?->alamat_lengkap ?? '-' }}
                    </div>
                </div>
            </div>

            <hr class="my-4">

            {{-- DATA PENGAJUAN --}}
            <h5 class="fw-bold mb-4">
                <i class="fas fa-file-alt text-primary me-2"></i>
                Informasi Pengajuan
            </h5>

            <div class="info-grid mb-4">
                <div class="info-item">
                    <span class="info-label">Kategori Pengajuan</span>
                    <div class="info-value">
                        {{ $pengajuan->kategoriPengajuan?->nama_kategori ?? '-' }}
                    </div>
                </div>

                <div class="info-item">
                    <span class="info-label">Tanggal Pengajuan</span>
                    <div class="info-value">
                        {{ $pengajuan->tanggal_pengajuan?->format('d-m-Y') ?? '-' }}
                    </div>
                </div>

                <div class="info-item">
                    <span class="info-label">Petugas yang Menangani</span>
                    <div class="info-value">
                        {{ $pengajuan->petugas?->user?->name ?? '-' }}
                    </div>
                </div>

                <div class="info-item">
                    <span class="info-label">Status Pengajuan</span>
                    <div class="info-value">
                        {{ ucfirst(str_replace('_', ' ', $pengajuan->status)) }}
                    </div>
                </div>
            </div>

            <div class="mb-4">
                <span class="info-label">Isi Pengajuan</span>
                <div class="description-box">
                    {{ $pengajuan->isi_pengajuan }}
                </div>
            </div>

            <div>
                <span class="info-label">Catatan</span>
                <div class="description-box">
                    {{ $pengajuan->catatan ?: 'Belum ada catatan.' }}
                </div>
            </div>

        </div>
    </div>

    {{-- DOKUMEN --}}
    <div class="detail-card">
        <div class="detail-card-header">
            <h5>
                <i class="fas fa-folder-open text-primary me-2"></i>
                Dokumen Pengajuan
            </h5>
        </div>

        <div class="detail-card-body">

            @forelse($pengajuan->dokumen as $dokumen)

                <div class="document-item">
                    <div class="document-name">
                        <i class="fas fa-file-pdf text-danger me-2"></i>
                        {{ $dokumen->nama_dokumen ?? $dokumen->nama_file ?? 'Dokumen Pengajuan' }}
                    </div>

                    @php
                        $fileDokumen = $dokumen->file_path ?? null;
                    @endphp

                    @if($fileDokumen)
                        <a href="{{ route('admin.dokumen.lihat', $dokumen->id) }}"
                           target="_blank"
                           class="document-link">
                            <i class="fas fa-eye me-1"></i>
                            Lihat Dokumen
                        </a>
                    @else
                        <span class="text-muted small">
                            File belum tersedia
                        </span>
                    @endif
                </div>

            @empty

                <div class="empty-document">
                    <i class="fas fa-folder-open fa-2x mb-3"></i>
                    <p class="mb-0">Belum ada dokumen yang diunggah.</p>
                </div>

            @endforelse

        </div>
    </div>

</div>

@endsection
