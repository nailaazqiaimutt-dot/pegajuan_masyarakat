
@extends('layouts.admin')

@section('content')

<style>
    .report-container {
        padding: 25px;
        background: #fff;
        border-radius: 15px;
        box-shadow: 0 4px 18px rgba(0,0,0,.05);
    }

    .report-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 25px;
    }

    .report-header h2 {
        margin: 0;
        color: #173b5e;
        font-size: 24px;
        font-weight: 700;
    }

    .report-header p {
        color: #718096;
        margin: 6px 0 0;
    }

    .report-button {
        display: inline-block;
        padding: 10px 18px;
        border-radius: 8px;
        background: #167dba;
        color: white;
        text-decoration: none;
        border: none;
        cursor: pointer;
    }

    .report-button:hover {
        background: #105f91;
        color: white;
    }

    .report-summary {
        padding: 20px;
        margin-bottom: 25px;
        border-radius: 12px;
        background: #edf7ff;
        border-left: 5px solid #167dba;
    }

    .report-summary h3 {
        font-size: 28px;
        color: #167dba;
        margin: 5px 0;
    }

    .report-table-wrapper {
        overflow-x: auto;
    }

    .report-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 600px;
    }

    .report-table th {
        background: #173b5e;
        color: white;
        padding: 13px;
        text-align: left;
        white-space: nowrap;
    }

    .report-table td {
        padding: 12px;
        border-bottom: 1px solid #e5eaf0;
        color: #344054;
    }

    .report-table tr:hover {
        background: #f7fbff;
    }

    .empty-report {
        text-align: center;
        padding: 35px;
        color: #718096;
    }

    @media print {
        body {
            background: white !important;
        }

        .sidebar,
        .navbar,
        .report-button,
        button,
        nav {
            display: none !important;
        }

        .report-container {
            box-shadow: none;
            padding: 0;
        }

        .report-table {
            min-width: 100%;
            font-size: 11px;
        }

        .report-table th {
            background: #ddd !important;
            color: #000 !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
    }
</style>

<div class="report-container">

    <div class="report-header">
        <div>
            <h2>Laporan Pengajuan Masyarakat</h2>
            <p>Rekapitulasi data pengajuan masyarakat</p>
        </div>

        <button type="button" class="report-button" onclick="window.print()">
            🖨️ Cetak Laporan
        </button>
    </div>

    <div class="report-summary">
        <p>Total Seluruh Pengajuan</p>
        <h3>{{ $totalPengajuan }}</h3>
        <small>Data pengajuan yang tersimpan dalam sistem</small>
    </div>

    <div class="report-table-wrapper">
        <table class="report-table">
            <thead>
                <tr>
                    <th>No</th>

                    @if(count($pengajuan) > 0)
                        @foreach($pengajuan->first()->getAttributes() as $kolom => $nilai)
                            <th>{{ ucfirst(str_replace('_', ' ', $kolom)) }}</th>
                        @endforeach
                    @else
                        <th>Informasi</th>
                    @endif
                </tr>
            </thead>

            <tbody>
                @forelse($pengajuan as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        @foreach($item->getAttributes() as $nilai)
                            <td>
                                {{ $nilai ?? '-' }}
                            </td>
                        @endforeach
                    </tr>
                @empty
                    <tr>
                        <td colspan="2" class="empty-report">
                            Belum ada data pengajuan untuk dilaporkan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

@endsection
