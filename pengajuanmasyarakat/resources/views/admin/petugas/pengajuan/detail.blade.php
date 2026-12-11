
@extends('layouts.petugas')

@section('content')

<style>
    .detail-wrapper {
        max-width: 1100px;
        margin: auto;
    }

    .detail-heading {
        margin-bottom: 25px;
    }

    .detail-heading h2 {
        font-size: 25px;
        font-weight: 700;
        color: #1e293b;
    }

    .detail-heading p {
        color: #64748b;
    }

    .detail-card {
        background: white;
        padding: 28px;
        border-radius: 15px;
        box-shadow: 0 4px 18px rgba(0,0,0,.05);
        margin-bottom: 20px;
    }

    .detail-card h4 {
        font-size: 17px;
        font-weight: 700;
        margin-bottom: 22px;
        color: #1e293b;
    }

    .detail-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 22px;
    }

    .detail-item label {
        display: block;
        font-size: 13px;
        color: #64748b;
        margin-bottom: 7px;
    }

    .detail-item p {
        font-weight: 600;
        color: #1e293b;
        overflow-wrap: anywhere;
        margin: 0;
    }

    .detail-content {
        background: #f8fafc;
        padding: 18px;
        border-radius: 10px;
        line-height: 1.7;
        white-space: pre-line;
        color: #334155;
    }

    .status-label {
        display: inline-block;
        padding: 7px 14px;
        background: #dbeafe;
        color: #1d4ed8;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
    }

    .btn-back {
        display: inline-block;
        margin-top: 20px;
        padding: 10px 18px;
        background: #64748b;
        color: white;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 600;
    }

    .btn-back:hover {
        background: #475569;
        color: white;
    }

    @media(max-width: 650px) {
        .detail-grid {
            grid-template-columns: 1fr;
        }

        .detail-card {
            padding: 20px;
        }
    }
</style>

<div class="detail-wrapper">

    <div class="detail-heading">
        <h2>Detail Pengajuan</h2>
        <p>Informasi lengkap pengajuan masyarakat.</p>
    </div>

    <div class="detail-card">
        <h4>Informasi Pengajuan</h4>

        <div class="detail-grid">

            <div class="detail-item">
                <label>Nomor Pengajuan</label>
                <p>{{ $pengajuan->nomor_pengajuan ?? '-' }}</p>
            </div>

            <div class="detail-item">
                <label>Tanggal Pengajuan</label>
                <p>{{ $pengajuan->tanggal_pengajuan ?? '-' }}</p>
            </div>

            <div class="detail-item">
                <label>Judul Pengajuan</label>
                <p>{{ $pengajuan->judul_pengajuan ?? '-' }}</p>
            </div>

            <div class="detail-item">
                <label>Status Pengajuan</label>
                <p>
                    <span class="status-label">
                        {{ ucfirst($pengajuan->status ?? 'Belum diproses') }}
                    </span>
                </p>
            </div>

            <div class="detail-item">
                <label>ID Masyarakat</label>
                <p>{{ $pengajuan->masyarakat_id ?? '-' }}</p>
            </div>

            <div class="detail-item">
                <label>ID Kategori</label>
                <p>{{ $pengajuan->kategori_pengajuan_id ?? '-' }}</p>
            </div>

        </div>
    </div>

    <div class="detail-card">
        <h4>Isi Pengajuan</h4>

        <div class="detail-content">
            {{ $pengajuan->isi_pengajuan ?? 'Tidak ada keterangan.' }}
        </div>

        @if(!empty($pengajuan->catatan))
            <h4 style="margin-top: 25px;">Catatan Pengajuan</h4>

            <div class="detail-content">
                {{ $pengajuan->catatan }}
            </div>
        @endif

        <a href="{{ route('petugas.pengajuan.index') }}" class="btn-back">
            Kembali ke Data Pengajuan
        </a>
    </div>

</div>

@endsection
