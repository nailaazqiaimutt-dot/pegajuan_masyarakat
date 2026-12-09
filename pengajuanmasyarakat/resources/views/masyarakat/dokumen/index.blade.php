
@extends('layouts.masyarakat')

@section('content')
<div class="page-heading">
    <h1>Dokumen Pengajuan</h1>
    <p>Daftar dokumen yang berkaitan dengan pengajuan masyarakat.</p>
</div>

<div class="card">
    <div style="padding: 24px;">
        <h3 style="margin-bottom: 20px;">Daftar Dokumen</h3>

        @if($dokumen->isEmpty())
            <div class="alert">
                Belum ada dokumen yang tersedia.
            </div>
        @else
            <div style="overflow-x: auto;">
                <table class="table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>ID Dokumen</th>
                            <th>ID Pengajuan</th>
                            <th>Nama File</th>
                            <th>Tanggal Upload</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($dokumen as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item->id }}</td>
                                <td>{{ $item->pengajuan_id ?? '-' }}</td>
                                <td>{{ $item->nama_file ?? '-' }}</td>
                                <td>{{ $item->created_at ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
