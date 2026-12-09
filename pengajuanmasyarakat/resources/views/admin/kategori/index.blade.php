

@extends('layouts.admin')

@section('content')
<style>
    .kategori-wrapper {
        padding: 28px 30px;
    }

    .kategori-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
        margin-bottom: 25px;
    }

    .kategori-heading h2 {
        color: #17354a;
        font-size: 27px;
        font-weight: 750;
        margin: 0 0 7px;
    }

    .kategori-heading p {
        color: #81909c;
        margin: 0;
        font-size: 14px;
    }

    .kategori-card {
        background: #fff;
        border-radius: 18px;
        padding: 25px;
        box-shadow: 0 8px 30px rgba(20, 50, 70, .05);
    }

    .kategori-card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 22px;
    }

    .kategori-card-header h4 {
        margin: 0;
        color: #20394c;
        font-size: 17px;
        font-weight: 700;
    }

    .btn-tambah {
        background: #078b91;
        color: white;
        padding: 11px 17px;
        border-radius: 10px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
        border: none;
    }

    .btn-tambah:hover {
        background: #066f77;
        color: white;
    }

    .kategori-table {
        width: 100%;
        border-collapse: collapse;
    }

    .kategori-table th {
        background: #f2f7f9;
        color: #607584;
        font-size: 12px;
        padding: 15px;
        text-align: left;
        white-space: nowrap;
    }

    .kategori-table td {
        padding: 16px 15px;
        border-bottom: 1px solid #edf1f3;
        color: #536879;
        font-size: 13px;
    }

    .empty-state {
        text-align: center;
        padding: 55px 15px !important;
        color: #8b9ba7 !important;
    }

    .empty-state .icon {
        font-size: 42px;
        display: block;
        margin-bottom: 12px;
    }

    .kategori-info {
        background: #eaf7f7;
        color: #087d83;
        padding: 14px 16px;
        border-radius: 10px;
        font-size: 13px;
        margin-bottom: 20px;
    }

    @media(max-width: 768px) {
        .kategori-wrapper {
            padding: 20px 14px;
        }

        .kategori-card {
            padding: 16px;
            overflow-x: auto;
        }

        .kategori-table {
            min-width: 600px;
        }
    }
</style>

<div class="kategori-wrapper">

    <div class="kategori-heading">
        <div>
            <h2>Kategori Pengajuan</h2>
            <p>Kelola kategori layanan pengajuan masyarakat.</p>
        </div>

        <a href="{{ url('/admin/kategori/create') }}" class="btn-tambah">
            + Tambah Kategori
        </a>
    </div>

    <div class="kategori-info">
        <strong>Informasi:</strong>
        Halaman ini digunakan untuk mengelola kategori pengajuan masyarakat.
    </div>

    <div class="kategori-card">

        <div class="kategori-card-header">
            <h4>Daftar Kategori Pengajuan</h4>
        </div>

        <div class="table-responsive">
            <table class="kategori-table">
                <thead>
                    <tr>
                        <th width="70">No</th>
                        <th>Nama Kategori</th>
                        <th>Deskripsi</th>
                        <th width="150">Tanggal Dibuat</th>
                        <th width="130">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse(($kategori ?? []) as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <strong>{{ $item->nama_kategori ?? $item->nama ?? '-' }}</strong>
                            </td>
                            <td>{{ $item->deskripsi ?? '-' }}</td>
                            <td>
                                {{ $item->created_at ? $item->created_at->format('d/m/Y') : '-' }}
                            </td>
                            <td>
                                <span style="color:#81909c;font-size:12px">
                                    Data kategori
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="empty-state">
                                <span class="icon">📂</span>
                                <strong>Belum Ada Data Kategori</strong>
                                <p style="margin:8px 0 0">
                                    Data kategori pengajuan akan ditampilkan di sini.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>
@endsection
