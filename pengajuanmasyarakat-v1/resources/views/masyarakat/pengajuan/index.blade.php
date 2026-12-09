
@extends('layouts.masyarakat')

@section('content')

<div style="display:flex; justify-content:space-between; align-items:center; gap:15px; flex-wrap:wrap; margin-bottom:25px;">
    <div class="page-heading" style="margin:0;">
        <h1>Pengajuan Saya</h1>
        <p>Lihat dan pantau semua pengajuan yang telah kamu kirim.</p>
    </div>

    <a href="{{ route('masyarakat.pengajuan.create') }}"
       style="background:#2563eb; color:white; padding:12px 18px; border-radius:9px; text-decoration:none; font-weight:600;">
        + Buat Pengajuan
    </a>
</div>

@if(session('success'))
    <div class="alert">{{ session('success') }}</div>
@endif

@if(session('error'))
    <div class="alert">{{ session('error') }}</div>
@endif

<div class="card" style="padding:24px;">
    <h2 style="font-size:19px; margin-bottom:20px;">Daftar Pengajuan</h2>

    @if($pengajuan->isEmpty())
        <div style="text-align:center; padding:45px 15px;">
            <div style="font-size:42px; margin-bottom:12px;">📄</div>
            <h3 style="margin-bottom:8px;">Belum Ada Pengajuan</h3>
            <p style="color:#64748b; margin-bottom:20px;">
                Kamu belum mengirim pengajuan. Silakan buat pengajuan pertama.
            </p>
            <a href="{{ route('masyarakat.pengajuan.create') }}"
               style="background:#2563eb; color:white; padding:11px 18px; border-radius:8px; text-decoration:none;">
                Buat Pengajuan Sekarang
            </a>
        </div>
    @else
        <div style="overflow-x:auto;">
            <table class="table" style="width:100%; border-collapse:collapse;">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nomor Pengajuan</th>
                        <th>Kategori</th>
                        <th>Judul</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pengajuan as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->nomor_pengajuan }}</td>
                            <td>{{ $item->nama_kategori }}</td>
                            <td>{{ $item->judul_pengajuan }}</td>
                            <td>{{ \Carbon\Carbon::parse($item->tanggal_pengajuan)->format('d-m-Y') }}</td>
                            <td>
                                @php
                                    $warnaStatus = [
                                        'menunggu' => '#fef3c7',
                                        'diproses' => '#dbeafe',
                                        'perlu_perbaikan' => '#ffedd5',
                                        'disetujui' => '#dcfce7',
                                        'ditolak' => '#fee2e2',
                                        'selesai' => '#d1fae5',
                                    ];

                                    $warnaTeks = [
                                        'menunggu' => '#92400e',
                                        'diproses' => '#1d4ed8',
                                        'perlu_perbaikan' => '#9a3412',
                                        'disetujui' => '#166534',
                                        'ditolak' => '#991b1b',
                                        'selesai' => '#065f46',
                                    ];
                                @endphp

                                <span style="
                                    display:inline-block;
                                    padding:6px 10px;
                                    border-radius:20px;
                                    font-size:12px;
                                    font-weight:600;
                                    background:{{ $warnaStatus[$item->status] ?? '#e5e7eb' }};
                                    color:{{ $warnaTeks[$item->status] ?? '#374151' }};
                                ">
                                    {{ ucfirst(str_replace('_', ' ', $item->status)) }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

@endsection
