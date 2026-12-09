
@extends('layouts.petugas')

@section('title', 'Status Pengajuan')

@section('content')

<div class="page-heading">
    <h1>Status Pengajuan</h1>
    <p>Pantau perkembangan pengajuan masyarakat.</p>
</div>

<div class="card" style="padding:24px; border-radius:14px;">

    <h3>Daftar Status Pengajuan</h3>

    <p>Total pengajuan: {{ $pengajuan->count() }}</p>

    <div style="overflow-x:auto;">
        <table class="table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>ID Pengajuan</th>
                    <th>Status</th>
                    <th>Tanggal Pengajuan</th>
                </tr>
            </thead>

            <tbody>
                @forelse($pengajuan as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->id ?? '-' }}</td>
                        <td>{{ $item->status ?? 'Belum ada status' }}</td>
                        <td>{{ $item->created_at ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="text-align:center;">
                            Belum ada pengajuan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

@endsection
