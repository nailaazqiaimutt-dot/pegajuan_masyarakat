
@extends('layouts.admin')

@section('content')

<style>
    .verifikasi-page {
        padding: 28px 30px;
    }

    .page-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 25px;
    }

    .page-heading h2 {
        color: #18364b;
        font-size: 27px;
        font-weight: 750;
        margin: 0 0 7px;
    }

    .page-heading p {
        color: #8999a5;
        font-size: 14px;
        margin: 0;
    }

    .summary-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 18px;
        margin-bottom: 25px;
    }

    .summary-card {
        background: white;
        padding: 22px;
        border-radius: 16px;
        box-shadow: 0 5px 25px rgba(20,50,70,.04);
    }

    .summary-card .summary-icon {
        width: 45px;
        height: 45px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        background: #e8f7f6;
        font-size: 22px;
        margin-bottom: 15px;
    }

    .summary-card h3 {
        color: #203c50;
        font-size: 25px;
        font-weight: 750;
        margin: 0 0 5px;
    }

    .summary-card p {
        color: #8999a5;
        font-size: 13px;
        margin: 0;
    }

    .verifikasi-card {
        background: #fff;
        border-radius: 18px;
        padding: 25px;
        box-shadow: 0 8px 30px rgba(20,50,70,.05);
    }

    .card-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
        margin-bottom: 22px;
    }

    .card-heading h4 {
        color: #20394c;
        font-size: 17px;
        font-weight: 700;
        margin: 0;
    }

    .search-box {
        padding: 10px 14px;
        border: 1px solid #e5ebef;
        border-radius: 9px;
        outline: none;
        font-size: 13px;
        max-width: 230px;
        width: 100%;
    }

    .table-responsive {
        overflow-x: auto;
    }

    .verifikasi-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 650px;
    }

    .verifikasi-table th {
        background: #f2f7f9;
        color: #647987;
        font-size: 12px;
        font-weight: 650;
        padding: 15px;
        text-align: left;
        white-space: nowrap;
    }

    .verifikasi-table td {
        padding: 16px 15px;
        color: #536879;
        font-size: 13px;
        border-bottom: 1px solid #edf1f3;
    }

    .status-badge {
        display: inline-block;
        padding: 6px 11px;
        border-radius: 20px;
        background: #fff5df;
        color: #b17a15;
        font-size: 11px;
        font-weight: 650;
    }

    .empty-state {
        text-align: center;
        padding: 55px 15px !important;
        color: #8798a5 !important;
    }

    .empty-state span {
        display: block;
        font-size: 42px;
        margin-bottom: 12px;
    }

    @media(max-width: 768px) {
        .verifikasi-page {
            padding: 20px 14px;
        }

        .summary-grid {
            grid-template-columns: 1fr;
        }

        .verifikasi-card {
            padding: 16px;
        }

        .card-heading {
            align-items: stretch;
        }

        .search-box {
            max-width: none;
        }
    }
</style>

<div class="verifikasi-page">

    <div class="page-heading">
        <div>
            <h2>Verifikasi Pengajuan</h2>
            <p>Periksa dan pantau proses verifikasi pengajuan masyarakat.</p>
        </div>
    </div>

    <div class="summary-grid">

        <div class="summary-card">
            <div class="summary-icon">📋</div>
            <h3>{{ $verifikasi->count() }}</h3>
            <p>Total Data Verifikasi</p>
        </div>

        <div class="summary-card">
            <div class="summary-icon">⏳</div>
            <h3>0</h3>
            <p>Menunggu Verifikasi</p>
        </div>

        <div class="summary-card">
            <div class="summary-icon">✅</div>
            <h3>0</h3>
            <p>Sudah Diverifikasi</p>
        </div>

    </div>

    <div class="verifikasi-card">

        <div class="card-heading">
            <h4>Daftar Verifikasi Pengajuan</h4>

            <input
                type="search"
                id="searchVerifikasi"
                class="search-box"
                placeholder="Cari pengajuan..."
            >
        </div>

        <div class="table-responsive">
            <table class="verifikasi-table" id="tabelVerifikasi">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Pengajuan</th>
                        <th>Masyarakat</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($verifikasi as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->pengajuan->judul ?? '-' }}</td>
                            <td>{{ $item->pengajuan->masyarakat->nama ?? '-' }}</td>
                            <td>{{ $item->created_at?->format('d/m/Y') ?? '-' }}</td>
                            <td>
                                <span class="status-badge">
                                    {{ $item->status ?? 'Menunggu' }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('admin.verifikasi.detail', $item->id) }}">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="empty-state">
                                <span>📋</span>
                                <strong>Belum Ada Data Verifikasi</strong>
                                <p>Data verifikasi pengajuan akan muncul di halaman ini.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

    </div>

</div>

<script>
document.getElementById('searchVerifikasi')?.addEventListener('input', function () {
    const keyword = this.value.toLowerCase();

    document.querySelectorAll('#tabelVerifikasi tbody tr').forEach(row => {
        row.style.display = row.innerText.toLowerCase().includes(keyword)
            ? ''
            : 'none';
    });
});
</script>

@endsection
