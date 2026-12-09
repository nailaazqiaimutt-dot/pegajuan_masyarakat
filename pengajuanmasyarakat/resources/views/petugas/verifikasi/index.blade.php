
@extends('layouts.petugas')

@section('title', 'Verifikasi Pengajuan')
@section('header', 'Verifikasi Pengajuan')

@section('content')

<div class="page-heading">
    <h1>Verifikasi Pengajuan</h1>
    <p>Periksa data pengajuan masyarakat yang masuk.</p>
</div>

<div class="card" style="padding:24px;">

    <h3 style="font-size:17px; margin-bottom:18px;">
        Daftar Pengajuan
    </h3>

    <div style="overflow-x:auto;">
        <table class="table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>ID Pengajuan</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($pengajuan as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>#{{ $item->id }}</td>
                        <td>{{ $item->created_at ?? '-' }}</td>
                        <td>{{ $item->status ?? 'Belum ada status' }}</td>
                        <td>
                            <a href="{{ route('petugas.pengajuan.detail', $item->id) }}"
                               style="display:inline-block;padding:8px 12px;background:#3157a4;color:white;text-decoration:none;border-radius:7px;">
                                Lihat Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align:center;padding:25px;">
                            Belum ada data pengajuan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

@endsection
