
@extends('layouts.masyarakat')

@section('title', 'Riwayat Pengajuan')

@section('content')

<style>
    .history-heading {
        margin-bottom: 25px;
    }

    .history-heading h1 {
        color: #172b4d;
        font-size: 26px;
        margin-bottom: 8px;
    }

    .history-heading p {
        color: #8995a7;
        font-size: 13px;
    }

    .history-card {
        background: white;
        padding: 25px;
        border-radius: 16px;
        border: 1px solid #edf1f6;
        box-shadow: 0 4px 18px rgba(30,50,80,.04);
    }

    .history-card h3 {
        color: #172b4d;
        font-size: 17px;
    }

    .history-count {
        color: #8995a7;
        font-size: 12px;
        margin: 10px 0 22px;
    }

    .history-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 650px;
    }

    .history-table th {
        background: #f2f6fb;
        color: #52647d;
        text-align: left;
        padding: 15px;
        font-size: 12px;
    }

    .history-table td {
        padding: 16px 15px;
        border-bottom: 1px solid #edf1f6;
        color: #52647d;
        font-size: 12px;
    }

    .history-table tr:hover td {
        background: #f9fbfe;
    }

    .history-empty {
        text-align: center;
        padding: 35px !important;
        color: #8995a7 !important;
    }
</style>

<div class="history-heading">
    <h1>Riwayat Pengajuan</h1>
    <p>Pantau catatan perkembangan pengajuan masyarakat.</p>
</div>

<div class="history-card">

    <h3>Daftar Riwayat</h3>

    <div class="history-count">
        Total {{ $riwayat->count() }} riwayat pengajuan
    </div>

    <div style="overflow-x:auto;">

        <table class="history-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>ID Riwayat</th>
                    <th>ID Pengajuan</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                </tr>
            </thead>

            <tbody>
                @forelse($riwayat as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->id ?? '-' }}</td>
                        <td>{{ $item->id_pengajuan ?? '-' }}</td>
                        <td>{{ $item->status ?? '-' }}</td>
                        <td>{{ $item->created_at ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="history-empty">
                            Belum ada riwayat pengajuan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </div>

</div>

@endsection
