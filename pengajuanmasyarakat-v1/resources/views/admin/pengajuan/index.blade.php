
@extends('layouts.admin')

@section('content')

<style>
    .pengajuan-page {
        color: #183247;
    }

    .page-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 25px;
    }

    .page-heading h1 {
        font-size: 27px;
        font-weight: 800;
        margin: 0 0 7px;
        color: #183247;
    }

    .page-heading p {
        color: #8293a2;
        font-size: 13px;
        margin: 0;
    }

    .page-breadcrumb {
        font-size: 12px;
        color: #8b9aa7;
        margin-bottom: 22px;
    }

    .page-breadcrumb strong {
        color: #087e8b;
    }

    .summary-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 25px;
    }

    .summary-card {
        background: #fff;
        border: 1px solid #edf1f4;
        border-radius: 16px;
        padding: 20px;
        box-shadow: 0 5px 20px rgba(20, 43, 69, .035);
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .summary-icon {
        width: 48px;
        height: 48px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 21px;
        flex-shrink: 0;
    }

    .summary-card small {
        color: #8999a7;
        font-size: 11px;
        display: block;
        margin-bottom: 5px;
    }

    .summary-card h3 {
        font-size: 23px;
        font-weight: 800;
        margin: 0;
        color: #183247;
    }

    .icon-blue { background: #eaf3ff; }
    .icon-orange { background: #fff4e5; }
    .icon-green { background: #e8f8f0; }
    .icon-red { background: #fff0f0; }

    .content-card {
        background: #fff;
        border: 1px solid #edf1f4;
        border-radius: 18px;
        box-shadow: 0 8px 30px rgba(20, 43, 69, .045);
        overflow: hidden;
    }

    .content-card-header {
        padding: 23px 25px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 15px;
        border-bottom: 1px solid #edf1f4;
    }

    .content-card-header h3 {
        font-size: 16px;
        font-weight: 800;
        margin: 0 0 6px;
    }

    .content-card-header p {
        color: #91a0ac;
        font-size: 12px;
        margin: 0;
    }

    .toolbar {
        padding: 18px 25px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
    }

    .search-box {
        position: relative;
        width: 290px;
        max-width: 100%;
    }

    .search-box input {
        width: 100%;
        height: 42px;
        border: 1px solid #e5ebef;
        border-radius: 10px;
        padding: 0 14px 0 38px;
        outline: none;
        font-size: 12px;
        background: #fbfcfd;
    }

    .search-box input:focus {
        border-color: #087e8b;
        box-shadow: 0 0 0 3px rgba(8,126,139,.08);
    }

    .search-box span {
        position: absolute;
        left: 13px;
        top: 10px;
        color: #91a0ac;
    }

    .filter-select {
        height: 42px;
        border: 1px solid #e5ebef;
        border-radius: 10px;
        padding: 0 12px;
        color: #526575;
        font-size: 12px;
        background: #fff;
        outline: none;
    }

    .table-responsive {
        width: 100%;
        overflow-x: auto;
        padding: 0 25px 20px;
    }

    .pengajuan-table {
        width: 100%;
        min-width: 850px;
        border-collapse: separate;
        border-spacing: 0;
    }

    .pengajuan-table thead th {
        background: #f3f8fa;
        color: #738695;
        font-size: 11px;
        font-weight: 800;
        text-align: left;
        padding: 15px 14px;
        white-space: nowrap;
    }

    .pengajuan-table thead th:first-child {
        border-radius: 9px 0 0 9px;
    }

    .pengajuan-table thead th:last-child {
        border-radius: 0 9px 9px 0;
        text-align: center;
    }

    .pengajuan-table tbody td {
        padding: 17px 14px;
        border-bottom: 1px solid #f0f3f5;
        font-size: 12px;
        color: #526575;
        vertical-align: middle;
    }

    .pengajuan-table tbody tr:hover {
        background: #fbfefe;
    }

    .number-badge {
        color: #087e8b;
        font-weight: 800;
        background: #e8f7f6;
        padding: 7px 10px;
        border-radius: 7px;
        display: inline-block;
    }

    .submission-title {
        color: #203b50;
        font-weight: 700;
        margin-bottom: 4px;
    }

    .submission-number {
        color: #9aa8b3;
        font-size: 10px;
    }

    .status {
        display: inline-block;
        padding: 7px 11px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
    }

    .status-menunggu {
        color: #a96b08;
        background: #fff4dc;
    }

    .status-diproses {
        color: #1769aa;
        background: #e8f3ff;
    }

    .status-perlu_perbaikan {
        color: #a45a15;
        background: #fff0e2;
    }

    .status-disetujui,
    .status-selesai {
        color: #168451;
        background: #e5f8ee;
    }

    .status-ditolak {
        color: #c13e48;
        background: #ffebed;
    }

    .action-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 8px 12px;
        border-radius: 8px;
        color: #087e8b;
        background: #e9f7f7;
        text-decoration: none;
        font-size: 11px;
        font-weight: 800;
        border: none;
        cursor: pointer;
    }

    .action-btn:hover {
        background: #087e8b;
        color: #fff;
    }

    .empty-state {
        text-align: center;
        padding: 55px 20px !important;
        color: #91a0ac !important;
    }

    .empty-state .empty-icon {
        font-size: 42px;
        margin-bottom: 12px;
    }

    .empty-state strong {
        display: block;
        color: #526575;
        font-size: 14px;
        margin-bottom: 7px;
    }

    .empty-state span {
        font-size: 11px;
    }

    .table-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        padding: 17px 25px;
        border-top: 1px solid #edf1f4;
        color: #91a0ac;
        font-size: 11px;
    }

    .alert-success {
        padding: 13px 16px;
        background: #e8f8f0;
        color: #168451;
        border-radius: 10px;
        margin-bottom: 18px;
        font-size: 12px;
    }

    @media(max-width: 1000px) {
        .summary-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media(max-width: 600px) {
        .page-heading h1 {
            font-size: 22px;
        }

        .summary-grid {
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }

        .summary-card {
            padding: 13px;
            gap: 9px;
        }

        .summary-icon {
            width: 38px;
            height: 38px;
            font-size: 17px;
        }

        .summary-card h3 {
            font-size: 19px;
        }

        .summary-card small {
            font-size: 10px;
        }

        .content-card-header,
        .toolbar {
            padding: 17px;
        }

        .table-responsive {
            padding: 0 15px 15px;
        }

        .table-footer {
            padding: 15px;
        }
    }
</style>

<div class="pengajuan-page">

    <div class="page-breadcrumb">
        Halaman / <strong>Data Pengajuan</strong>
    </div>

    <div class="page-heading">
        <div>
            <h1>Data Pengajuan</h1>
            <p>Kelola, pantau, dan periksa seluruh pengajuan masyarakat.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="alert-success">
            ✓ {{ session('success') }}
        </div>
    @endif

    @php
        $dataPengajuan = $pengajuans ?? collect();

        $totalPengajuan = $dataPengajuan->total()
            ?? $dataPengajuan->count();

        $jumlahMenunggu = $dataPengajuan->where('status', 'menunggu')->count();
        $jumlahDiproses = $dataPengajuan->where('status', 'diproses')->count();
        $jumlahSelesai = $dataPengajuan->whereIn('status', ['selesai', 'disetujui'])->count();
    @endphp

    <div class="summary-grid">

        <div class="summary-card">
            <div class="summary-icon icon-blue">📄</div>
            <div>
                <small>Total Pengajuan</small>
                <h3>{{ $totalPengajuan }}</h3>
            </div>
        </div>

        <div class="summary-card">
            <div class="summary-icon icon-orange">⏳</div>
            <div>
                <small>Menunggu</small>
                <h3>{{ $jumlahMenunggu }}</h3>
            </div>
        </div>

        <div class="summary-card">
            <div class="summary-icon icon-blue">⚙️</div>
            <div>
                <small>Sedang Diproses</small>
                <h3>{{ $jumlahDiproses }}</h3>
            </div>
        </div>

        <div class="summary-card">
            <div class="summary-icon icon-green">✓</div>
            <div>
                <small>Selesai / Disetujui</small>
                <h3>{{ $jumlahSelesai }}</h3>
            </div>
        </div>

    </div>

    <div class="content-card">

        <div class="content-card-header">
            <div>
                <h3>Daftar Pengajuan Masyarakat</h3>
                <p>Informasi pengajuan yang telah dikirim oleh masyarakat.</p>
            </div>
        </div>

        <div class="toolbar">

            <div class="search-box">
                <span>⌕</span>
                <input
                    type="text"
                    id="searchPengajuan"
                    placeholder="Cari nomor atau judul pengajuan..."
                >
            </div>

            <select id="filterStatus" class="filter-select">
                <option value="">Semua Status</option>
                <option value="menunggu">Menunggu</option>
                <option value="diproses">Diproses</option>
                <option value="perlu_perbaikan">Perlu Perbaikan</option>
                <option value="disetujui">Disetujui</option>
                <option value="ditolak">Ditolak</option>
                <option value="selesai">Selesai</option>
            </select>

        </div>

        <div class="table-responsive">

            <table class="pengajuan-table" id="tabelPengajuan">

                <thead>
                    <tr>
                        <th width="65">No</th>
                        <th>Informasi Pengajuan</th>
                        <th>Nama Masyarakat</th>
                        <th>Kategori</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th width="100">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($dataPengajuan as $index => $item)

                        @php
                            $status = $item->status ?? 'menunggu';

                            $statusLabel = [
                                'menunggu' => 'Menunggu',
                                'diproses' => 'Diproses',
                                'perlu_perbaikan' => 'Perlu Perbaikan',
                                'disetujui' => 'Disetujui',
                                'ditolak' => 'Ditolak',
                                'selesai' => 'Selesai',
                            ][$status] ?? ucfirst(str_replace('_', ' ', $status));

                            $nomor = $dataPengajuan instanceof \Illuminate\Pagination\AbstractPaginator
                                ? $dataPengajuan->firstItem() + $index
                                : $index + 1;
                        @endphp

                        <tr class="pengajuan-row"
                            data-status="{{ $status }}">

                            <td>
                                <span class="number-badge">{{ $nomor }}</span>
                            </td>

                            <td>
                                <div class="submission-title">
                                    {{ $item->judul_pengajuan ?? 'Tanpa Judul' }}
                                </div>
                                <div class="submission-number">
                                    {{ $item->nomor_pengajuan ?? '-' }}
                                </div>
                            </td>

                            <td>
                                {{ $item->masyarakat->user->name
                                    ?? $item->masyarakat->nama
                                    ?? '-' }}
                            </td>

                            <td>
                                {{ $item->kategori->nama_kategori
                                    ?? $item->kategoriPengajuan->nama_kategori
                                    ?? '-' }}
                            </td>

                            <td>
                                {{ $item->tanggal_pengajuan
                                    ? \Carbon\Carbon::parse($item->tanggal_pengajuan)->format('d/m/Y')
                                    : '-' }}
                            </td>

                            <td>
                                <span class="status status-{{ $status }}">
                                    {{ $statusLabel }}
                                </span>
                            </td>

                            <td>
                                @if(\Illuminate\Support\Facades\Route::has('admin.pengajuan.show'))
                                    <a href="{{ route('admin.pengajuan.show', $item->id) }}"
                                       class="action-btn">
                                        Detail →
                                    </a>
                                @elseif(\Illuminate\Support\Facades\Route::has('admin.pengajuan.detail'))
                                    <a href="{{ route('admin.pengajuan.detail', $item->id) }}"
                                       class="action-btn">
                                        Detail →
                                    </a>
                                @else
                                    <span style="color:#9aa8b3;font-size:11px;">
                                        -
                                    </span>
                                @endif
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="empty-state">
                                <div class="empty-icon">📄</div>
                                <strong>Belum Ada Data Pengajuan</strong>
                                <span>Data pengajuan masyarakat akan muncul di halaman ini.</span>
                            </td>
                        </tr>

                    @endforelse

                    <tr id="notFoundRow" style="display:none;">
                        <td colspan="7" class="empty-state">
                            <div class="empty-icon">🔎</div>
                            <strong>Data Tidak Ditemukan</strong>
                            <span>Coba gunakan kata kunci atau status yang berbeda.</span>
                        </td>
                    </tr>

                </tbody>

            </table>

        </div>

        <div class="table-footer">
            <span>Menampilkan data pengajuan masyarakat</span>

            @if(method_exists($dataPengajuan, 'links'))
                <div>
                    {{ $dataPengajuan->links() }}
                </div>
            @endif
        </div>

    </div>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const searchInput = document.getElementById('searchPengajuan');
        const filterStatus = document.getElementById('filterStatus');
        const rows = document.querySelectorAll('.pengajuan-row');
        const notFoundRow = document.getElementById('notFoundRow');

        function filterTable() {
            const keyword = searchInput.value.toLowerCase().trim();
            const selectedStatus = filterStatus.value;
            let visibleCount = 0;

            rows.forEach(function (row) {
                const text = row.textContent.toLowerCase();
                const status = row.dataset.status;

                const matchKeyword = text.includes(keyword);
                const matchStatus = !selectedStatus || status === selectedStatus;

                if (matchKeyword && matchStatus) {
                    row.style.display = '';
                    visibleCount++;
                } else {
                    row.style.display = 'none';
                }
            });

            notFoundRow.style.display = visibleCount === 0 ? '' : 'none';
        }

        searchInput.addEventListener('input', filterTable);
        filterStatus.addEventListener('change', filterTable);
    });
</script>

@endsection
