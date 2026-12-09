

@extends('layouts.admin')

@section('content')

<style>
    .petugas-page {
        padding: 10px 4px 30px;
        color: #17334a;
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
        color: #8494a3;
        font-size: 13px;
        margin: 0;
    }

    .petugas-card {
        background: #fff;
        border-radius: 18px;
        padding: 25px;
        box-shadow: 0 8px 30px rgba(20, 50, 70, .05);
    }

    .card-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 22px;
    }

    .card-heading h3 {
        font-size: 18px;
        font-weight: 800;
        margin: 0 0 6px;
    }

    .card-heading p {
        color: #91a0ad;
        font-size: 12px;
        margin: 0;
    }

    .btn-add {
        background: #087e8b;
        color: white;
        text-decoration: none;
        border-radius: 10px;
        padding: 12px 18px;
        font-size: 12px;
        font-weight: 700;
        display: inline-block;
    }

    .btn-add:hover {
        background: #075b69;
        color: white;
    }

    .table-wrapper {
        overflow-x: auto;
    }

    .petugas-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 650px;
    }

    .petugas-table th {
        background: #f2f7f9;
        color: #607586;
        padding: 15px;
        text-align: left;
        font-size: 12px;
    }

    .petugas-table td {
        padding: 16px 15px;
        border-bottom: 1px solid #edf1f3;
        font-size: 13px;
        color: #526879;
    }

    .empty-state {
        text-align: center;
        padding: 65px 15px;
    }

    .empty-icon {
        font-size: 48px;
        margin-bottom: 15px;
    }

    .empty-state h3 {
        font-size: 18px;
        color: #263f52;
        margin-bottom: 8px;
    }

    .empty-state p {
        font-size: 13px;
        color: #91a0ad;
    }

    @media(max-width: 600px) {
        .petugas-card {
            padding: 17px;
        }

        .page-heading h1 {
            font-size: 23px;
        }
    }
</style>

<div class="petugas-page">

    <div class="page-heading">
        <div>
            <h1>Data Petugas</h1>
            <p>Kelola dan pantau data petugas pelayanan masyarakat.</p>
        </div>

        <a href="{{ route('admin.petugas.create') }}" class="btn-add">
            + Tambah Petugas
        </a>
    </div>

    <div class="petugas-card">

        <div class="card-heading">
            <div>
                <h3>Daftar Petugas</h3>
                <p>Informasi petugas yang terdaftar dalam sistem.</p>
            </div>
        </div>

        <div class="table-wrapper">
            <table class="petugas-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Petugas</th>
                        <th>Username</th>
                        <th>Nomor HP</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td colspan="5">
                            <div class="empty-state">
                                <div class="empty-icon">👨‍💼</div>
                                <h3>Halaman Data Petugas</h3>
                                <p>
                                    Belum ada data yang ditampilkan.
                                    Data petugas akan muncul setelah
                                    dihubungkan dengan database.
                                </p>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

    </div>

</div>

@endsection
