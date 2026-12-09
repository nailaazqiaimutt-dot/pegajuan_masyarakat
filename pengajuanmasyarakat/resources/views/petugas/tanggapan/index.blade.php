
@extends('layouts.petugas')

@section('title', 'Data Tanggapan')

@section('content')

<div class="page-heading">
    <h1>Data Tanggapan</h1>
    <p>Kelola tanggapan terhadap pengajuan masyarakat.</p>
</div>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="card" style="padding: 24px; border-radius: 14px;">

    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:15px; margin-bottom:20px;">

        <div>
            <h3>Daftar Tanggapan</h3>
            <p>Total: {{ $tanggapan->count() }} tanggapan</p>
        </div>

        <a href="{{ route('petugas.tanggapan.create') }}"
           class="btn btn-primary">
            + Tambah Tanggapan
        </a>

    </div>

    <div style="overflow-x:auto;">
        <table class="table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>ID Tanggapan</th>
                    <th>ID Pengajuan</th>
                    <th>Isi Tanggapan</th>
                    <th>Tanggal</th>
                </tr>
            </thead>

            <tbody>
                @forelse($tanggapan as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->id ?? '-' }}</td>
                        <td>{{ $item->id_pengajuan ?? '-' }}</td>
                        <td>{{ $item->isi_tanggapan ?? '-' }}</td>
                        <td>{{ $item->created_at ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align:center;">
                            Belum ada data tanggapan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

@endsection
