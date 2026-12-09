
@extends('layouts.admin')

@section('content')

<style>
    .masyarakat-page {
        color: #183247;
    }

    .page-breadcrumb {
        font-size: 12px;
        color: #91a0ac;
        margin-bottom: 22px;
    }

    .page-breadcrumb strong {
        color: #087e8b;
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
    }

    .page-heading p {
        color: #8999a7;
        font-size: 13px;
        margin: 0;
    }

    .btn-add {
        background: #087e8b;
        color: white;
        padding: 12px 18px;
        border-radius: 10px;
        text-decoration: none;
        font-size: 12px;
        font-weight: 800;
        transition: .2s;
    }

    .btn-add:hover {
        background: #075b69;
        color: white;
        transform: translateY(-2px);
    }

    .summary-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 17px;
        margin-bottom: 25px;
    }

    .summary-card {
        background: white;
        border: 1px solid #edf1f4;
        border-radius: 16px;
        padding: 20px;
        display: flex;
        align-items: center;
        gap: 15px;
        box-shadow: 0 5px 20px rgba(20,43,69,.035);
    }

    .summary-icon {
        width: 48px;
        height: 48px;
        border-radius: 14px;
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 21px;
    }

    .summary-icon.teal { background: #e5f7f5; }
    .summary-icon.blue { background: #eaf2ff; }
    .summary-icon.orange { background: #fff3e3; }

    .summary-card small {
        display: block;
        color: #8999a7;
        font-size: 11px;
        margin-bottom: 5px;
    }

    .summary-card h3 {
        margin: 0;
        font-size: 24px;
        font-weight: 800;
    }

    .content-card {
        background: white;
        border: 1px solid #edf1f4;
        border-radius: 18px;
        overflow: hidden;
        box-shadow: 0 8px 30px rgba(20,43,69,.045);
    }

    .content-header {
        padding: 23px 25px;
        border-bottom: 1px solid #edf1f4;
    }

    .content-header h3 {
        font-size: 16px;
        font-weight: 800;
        margin: 0 0 6px;
    }

    .content-header p {
        font-size: 12px;
        color: #91a0ac;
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
        width: 310px;
        max-width: 100%;
    }

    .search-box input {
        width: 100%;
        height: 43px;
        padding: 0 15px 0 40px;
        border: 1px solid #e5ebef;
        border-radius: 10px;
        outline: none;
        background: #fbfcfd;
        font-size: 12px;
    }

    .search-box input:focus {
        border-color: #087e8b;
        box-shadow: 0 0 0 3px rgba(8,126,139,.08);
    }

    .search-icon {
        position: absolute;
        left: 14px;
        top: 11px;
        color: #91a0ac;
    }

    .table-responsive {
        overflow-x: auto;
        padding: 0 25px 20px;
    }

    .data-table {
        width: 100%;
        min-width: 750px;
        border-collapse: separate;
        border-spacing: 0;
    }

    .data-table thead th {
        background: #f3f8fa;
        color: #738695;
        font-size: 11px;
        font-weight: 800;
        padding: 15px 14px;
        text-align: left;
        white-space: nowrap;
    }

    .data-table thead th:first-child {
        border-radius: 9px 0 0 9px;
    }

    .data-table thead th:last-child {
        border-radius: 0 9px 9px 0;
        text-align: center;
    }

    .data-table tbody td {
        padding: 16px 14px;
        border-bottom: 1px solid #f0f3f5;
        color: #526575;
        font-size: 12px;
        vertical-align: middle;
    }

    .data-table tbody tr:hover {
        background: #fbfefe;
    }

    .number-badge {
        display: inline-block;
        background: #e8f7f6;
        color: #087e8b;
        padding: 7px 10px;
        border-radius: 7px;
        font-weight: 800;
    }

    .person-info {
        display: flex;
        align-items: center;
        gap: 11px;
    }

    .person-avatar {
        width: 38px;
        height: 38px;
        border-radius: 12px;
        background: #e5f7f5;
        color: #087e8b;
        display: flex;
        justify-content: center;
        align-items: center;
        font-weight: 800;
        font-size: 14px;
        flex-shrink: 0;
    }

    .person-name {
        color: #203b50;
        font-weight: 800;
        margin-bottom: 4px;
    }

    .person-username {
        color: #9aa8b3;
        font-size: 10px;
    }

    .action-group {
        display: flex;
        justify-content: center;
        gap: 6px;
    }

    .action-btn {
        padding: 8px 10px;
        border: none;
        border-radius: 8px;
        font-size: 11px;
        font-weight: 800;
        text-decoration: none;
        cursor: pointer;
    }

    .btn-detail {
        color: #087e8b;
        background: #e8f7f6;
    }

    .btn-edit {
        color: #1769aa;
        background: #eaf3ff;
    }

    .btn-delete {
        color: #c13e48;
        background: #ffebed;
    }

    .action-btn:hover {
        opacity: .75;
    }

    .empty-state {
        text-align: center;
        padding: 55px 20px !important;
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
        color: #91a0ac;
        font-size: 11px;
    }

    .table-footer {
        padding: 17px 25px;
        border-top: 1px solid #edf1f4;
        color: #91a0ac;
        font-size: 11px;
    }

    .alert-success {
        background: #e8f8f0;
        color: #168451;
        border-radius: 10px;
        padding: 13px 16px;
        margin-bottom: 18px;
        font-size: 12px;
    }

    @media(max-width: 900px) {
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

        .content-header,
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

<div class="masyarakat-page">

    <div class="page-breadcrumb">
        Halaman / <strong>Data Masyarakat</strong>
    </div>

    <div class="page-heading">
        <div>
            <h1>Data Masyarakat</h1>
            <p>Kelola dan pantau seluruh masyarakat yang terdaftar dalam sistem.</p>
        </div>

        @if(\Illuminate\Support\Facades\Route::has('admin.masyarakat.create'))
            <a href="{{ route('admin.masyarakat.create') }}" class="btn-add">
                + Tambah Masyarakat
            </a>
        @endif
    </div>

    @if(session('success'))
        <div class="alert-success">
            ✓ {{ session('success') }}
        </div>
    @endif

    @php
        $dataMasyarakat = $masyarakats ?? collect();
        $total = $totalMasyarakat ?? $dataMasyarakat->count();
    @endphp

    <div class="summary-grid">

        <div class="summary-card">
            <div class="summary-icon teal">👥</div>
            <div>
                <small>Total Masyarakat</small>
                <h3>{{ $total }}</h3>
            </div>
        </div>

        <div class="summary-card">
            <div class="summary-icon blue">📋</div>
            <div>
                <small>Data Ditampilkan</small>
                <h3>{{ $dataMasyarakat->count() }}</h3>
            </div>
        </div>

        <div class="summary-card">
            <div class="summary-icon orange">🏛️</div>
            <div>
                <small>Jenis Pengguna</small>
                <h3>Warga</h3>
            </div>
        </div>

    </div>

    <div class="content-card">

        <div class="content-header">
            <h3>Daftar Masyarakat</h3>
            <p>Informasi akun dan identitas masyarakat yang terdaftar.</p>
        </div>

        <div class="toolbar">

            <div class="search-box">
                <span class="search-icon">⌕</span>
                <input
                    type="text"
                    id="searchMasyarakat"
                    placeholder="Cari nama, username, atau NIK..."
                >
            </div>

        </div>

        <div class="table-responsive">

            <table class="data-table" id="tabelMasyarakat">

                <thead>
                    <tr>
                        <th width="65">No</th>
                        <th>Identitas Masyarakat</th>
                        <th>NIK</th>
                        <th>Nomor HP</th>
                        <th>Alamat</th>
                        <th width="150">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($dataMasyarakat as $index => $item)

                        @php
                            $nama = $item->user->name ?? $item->nama ?? 'Nama belum diisi';
                            $username = $item->user->username ?? '-';
                            $nik = $item->nik ?? '-';
                            $noHp = $item->user->no_hp ?? $item->no_hp ?? '-';
                            $alamat = $item->alamat ?? $item->user->alamat ?? '-';

                            $nomor = method_exists($dataMasyarakat, 'firstItem')
                                ? $dataMasyarakat->firstItem() + $index
                                : $index + 1;
                        @endphp

                        <tr class="masyarakat-row">

                            <td>
                                <span class="number-badge">{{ $nomor }}</span>
                            </td>

                            <td>
                                <div class="person-info">
                                    <div class="person-avatar">
                                        {{ strtoupper(substr($nama, 0, 1)) }}
                                    </div>

                                    <div>
                                        <div class="person-name">{{ $nama }}</div>
                                        <div class="person-username">
                                            @{{ $username }}
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <td>{{ $nik }}</td>

                            <td>{{ $noHp }}</td>

                            <td>{{ $alamat }}</td>

                            <td>
                                <div class="action-group">

                                    @if(\Illuminate\Support\Facades\Route::has('admin.masyarakat.show'))
                                        <a href="{{ route('admin.masyarakat.show', $item->id) }}"
                                           class="action-btn btn-detail"
                                           title="Detail">Detail</a>
                                    @endif

                                    @if(\Illuminate\Support\Facades\Route::has('admin.masyarakat.edit'))
                                        <a href="{{ route('admin.masyarakat.edit', $item->id) }}"
                                           class="action-btn btn-edit"
                                           title="Edit">Edit</a>
                                    @endif

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="empty-state">
                                <div class="empty-icon">👥</div>
                                <strong>Belum Ada Data Masyarakat</strong>
                                <span>Data masyarakat yang terdaftar akan muncul di sini.</span>
                            </td>
                        </tr>

                    @endforelse

                    <tr id="notFoundRow" style="display:none;">
                        <td colspan="6" class="empty-state">
                            <div class="empty-icon">🔎</div>
                            <strong>Data Tidak Ditemukan</strong>
                            <span>Coba kata kunci pencarian yang lain.</span>
                        </td>
                    </tr>

                </tbody>

            </table>

        </div>

        <div class="table-footer">
            @if(method_exists($dataMasyarakat, 'links'))
                {{ $dataMasyarakat->links() }}
            @endif
        </div>

    </div>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {

        const search = document.getElementById('searchMasyarakat');
        const rows = document.querySelectorAll('.masyarakat-row');
        const notFound = document.getElementById('notFoundRow');

        search.addEventListener('input', function () {

            const keyword = this.value.toLowerCase().trim();
            let visible = 0;

            rows.forEach(function (row) {

                const text = row.textContent.toLowerCase();

                if (text.includes(keyword)) {
                    row.style.display = '';
                    visible++;
                } else {
                    row.style.display = 'none';
                }

            });

            notFound.style.display = visible === 0 ? '' : 'none';

        });

    });
</script>

@endsection
