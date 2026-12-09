
@extends('layouts.petugas')

@section('title', 'Data Pengajuan')
@section('header', 'Data Pengajuan Masyarakat')

@push('styles')
<style>
    .pengajuan-page {
        width: 100%;
    }

    .page-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
        gap: 15px;
    }

    .page-heading h1 {
        font-size: 25px;
        color: #26344d;
        margin-bottom: 7px;
    }

    .page-heading p {
        color: #8995a9;
        font-size: 13px;
    }

    .heading-label {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        color: #3157a4;
        background: #eaf0ff;
        padding: 8px 13px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
    }

    .summary-card {
        background: white;
        border: 1px solid #e9edf4;
        border-radius: 15px;
        padding: 21px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
        box-shadow: 0 5px 20px rgba(35,55,90,.035);
    }

    .summary-card small {
        display: block;
        color: #8995a9;
        font-size: 12px;
        margin-bottom: 10px;
    }

    .summary-card h2 {
        color: #26344d;
        font-size: 27px;
    }

    .summary-icon {
        width: 49px;
        height: 49px;
        border-radius: 14px;
        background: #edf2ff;
        color: #3157a4;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 23px;
    }

    .table-card {
        background: white;
        border: 1px solid #e9edf4;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 5px 20px rgba(35,55,90,.04);
    }

    .table-card-header {
        padding: 22px 24px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        border-bottom: 1px solid #edf0f5;
    }

    .table-card-header h3 {
        font-size: 16px;
        color: #26344d;
        margin-bottom: 5px;
    }

    .table-card-header p {
        font-size: 12px;
        color: #8995a9;
    }

    .search-box {
        width: 250px;
        max-width: 100%;
        position: relative;
    }

    .search-box input {
        width: 100%;
        padding: 11px 14px 11px 38px;
        border: 1px solid #e2e7f0;
        border-radius: 10px;
        outline: none;
        font-size: 12px;
        color: #26344d;
    }

    .search-box input:focus {
        border-color: #5277c5;
        box-shadow: 0 0 0 3px rgba(49,87,164,.08);
    }

    .search-icon {
        position: absolute;
        left: 13px;
        top: 10px;
        color: #8995a9;
    }

    .table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .pengajuan-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 650px;
    }

    .pengajuan-table thead {
        background: #f7f9fd;
    }

    .pengajuan-table th {
        padding: 16px 20px;
        color: #77849a;
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: .5px;
        font-weight: 700;
        text-align: left;
        white-space: nowrap;
    }

    .pengajuan-table td {
        padding: 17px 20px;
        border-bottom: 1px solid #edf0f5;
        color: #4c5a70;
        font-size: 12px;
        white-space: nowrap;
    }

    .pengajuan-table tbody tr {
        transition: .2s;
    }

    .pengajuan-table tbody tr:hover {
        background: #f8faff;
    }

    .number-cell {
        color: #9aa5b7 !important;
        font-weight: 600;
    }

    .id-cell {
        color: #3157a4 !important;
        font-weight: 700;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 11px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 700;
        background: #eef2f7;
        color: #64748b;
    }

    .status-badge::before {
        content: '';
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: currentColor;
    }

    .status-menunggu {
        background: #fff5df;
        color: #bd851b;
    }

    .status-diproses {
        background: #eaf1ff;
        color: #3564b8;
    }

    .status-selesai {
        background: #e5f8ed;
        color: #26945a;
    }

    .status-ditolak {
        background: #ffebed;
        color: #d34b5b;
    }

    .detail-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 9px 13px;
        background: #edf2ff;
        color: #3157a4;
        text-decoration: none;
        border-radius: 8px;
        font-size: 11px;
        font-weight: 700;
        transition: .2s;
    }

    .detail-button:hover {
        background: #3157a4;
        color: white;
    }

    .empty-state {
        text-align: center;
        padding: 45px 15px !important;
        color: #8995a9 !important;
        white-space: normal !important;
    }

    .empty-state-icon {
        font-size: 35px;
        margin-bottom: 10px;
    }

    .table-footer {
        padding: 15px 22px;
        color: #8995a9;
        font-size: 11px;
    }

    .success-message {
        background: #e6f7ed;
        border: 1px solid #c9ecd7;
        color: #267d4c;
        border-radius: 10px;
        padding: 13px 17px;
        margin-bottom: 20px;
        font-size: 13px;
    }

    @media(max-width: 650px) {
        .page-heading {
            align-items: flex-start;
            flex-direction: column;
        }

        .table-card-header {
            flex-direction: column;
            align-items: stretch;
        }

        .search-box {
            width: 100%;
        }

        .summary-card {
            padding: 17px;
        }
    }
</style>
@endpush

@section('content')

<div class="pengajuan-page">

    <div class="page-heading">
        <div>
            <h1>Data Pengajuan Masyarakat</h1>
            <p>Kelola, periksa, dan pantau seluruh pengajuan masyarakat.</p>
        </div>

        <div class="heading-label">
            ● PANEL PETUGAS
        </div>
    </div>

    @if(session('success'))
        <div class="success-message">
            ✓ {{ session('success') }}
        </div>
    @endif

    <div class="summary-card">
        <div>
            <small>Total Seluruh Pengajuan</small>
            <h2>{{ $pengajuan->count() }}</h2>
        </div>

        <div class="summary-icon">▤</div>
    </div>

    <div class="table-card">

        <div class="table-card-header">
            <div>
                <h3>Daftar Pengajuan</h3>
                <p>Informasi pengajuan yang masuk ke sistem.</p>
            </div>

            <div class="search-box">
                <span class="search-icon">⌕</span>
                <input
                    type="text"
                    id="searchPengajuan"
                    placeholder="Cari data pengajuan..."
                    autocomplete="off"
                >
            </div>
        </div>

        <div class="table-wrapper">
            <table class="pengajuan-table">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>ID Pengajuan</th>
                        <th>Tanggal Dibuat</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody id="pengajuanBody">

                    @forelse($pengajuan as $item)

                        @php
                            $status = strtolower($item->status ?? '');
                            $statusClass = 'status-badge';

                            if (in_array($status, ['menunggu', 'pending', 'diajukan'])) {
                                $statusClass .= ' status-menunggu';
                            } elseif (in_array($status, ['diproses', 'proses', 'diverifikasi'])) {
                                $statusClass .= ' status-diproses';
                            } elseif (in_array($status, ['selesai', 'disetujui'])) {
                                $statusClass .= ' status-selesai';
                            } elseif (in_array($status, ['ditolak', 'tidak disetujui'])) {
                                $statusClass .= ' status-ditolak';
                            }

                            $tanggal = $item->created_at
                                ? \Carbon\Carbon::parse($item->created_at)->format('d-m-Y')
                                : '-';
                        @endphp

                        <tr class="data-row">

                            <td class="number-cell">
                                {{ $loop->iteration }}
                            </td>

                            <td class="id-cell">
                                #{{ $item->id }}
                            </td>

                            <td>
                                {{ $tanggal }}
                            </td>

                            <td>
                                <span class="{{ $statusClass }}">
                                    {{ $item->status ?? 'Belum ada status' }}
                                </span>
                            </td>

                            <td>
                                <a href="{{ route('petugas.pengajuan.detail', $item->id) }}"
                                   class="detail-button">
                                    Lihat Detail →
                                </a>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="empty-state">
                                <div class="empty-state-icon">📂</div>
                                <strong>Belum Ada Pengajuan</strong>
                                <p style="margin-top:7px;">
                                    Data pengajuan masyarakat belum tersedia.
                                </p>
                            </td>
                        </tr>

                    @endforelse

                    <tr id="notFound" style="display:none;">
                        <td colspan="5" class="empty-state">
                            Data yang dicari tidak ditemukan.
                        </td>
                    </tr>

                </tbody>

            </table>
        </div>

        <div class="table-footer">
            Menampilkan {{ $pengajuan->count() }} data pengajuan.
        </div>

    </div>

</div>

@endsection

@push('scripts')
<script>
    const searchInput = document.getElementById('searchPengajuan');

    searchInput.addEventListener('input', function () {
        const keyword = this.value.toLowerCase().trim();
        const rows = document.querySelectorAll('.data-row');
        let visible = 0;

        rows.forEach(function (row) {
            const match = row.textContent.toLowerCase().includes(keyword);

            row.style.display = match ? '' : 'none';

            if (match) {
                visible++;
            }
        });

        const notFound = document.getElementById('notFound');

        if (notFound) {
            notFound.style.display =
                (visible === 0 && rows.length > 0) ? '' : 'none';
        }
    });
</script>
@endpush
