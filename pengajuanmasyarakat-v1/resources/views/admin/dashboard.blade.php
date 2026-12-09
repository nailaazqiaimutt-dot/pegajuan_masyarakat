
@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('breadcrumb', 'Dashboard')

@section('content')

<div class="page-heading">
    <h1>Dashboard Admin</h1>
    <p>Selamat datang di Sistem Informasi Pengajuan Masyarakat.</p>
</div>

<div class="card" style="background:linear-gradient(120deg,#087e8b,#075b69);color:white;">
    <p style="font-size:12px;font-weight:700;letter-spacing:1px;">
        ADMINISTRATOR
    </p>

    <h1 style="font-size:28px;margin:14px 0;">
        Selamat Datang, {{ auth()->user()->name }}!
    </h1>

    <p style="font-size:13px;line-height:1.8;">
        Kelola data pengajuan, masyarakat, petugas, kategori,
        verifikasi, dan laporan melalui panel administrasi.
    </p>
</div>

<div style="margin-top:25px;">
    <h2 style="font-size:18px;margin-bottom:15px;">
        Menu Pengelolaan
    </h2>

    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(190px,1fr));gap:15px;">

        <a href="{{ route('admin.pengajuan.index') }}"
           style="text-decoration:none;color:inherit;">
            <div class="card">
                <div style="font-size:28px;">📄</div>
                <h3 style="margin-top:12px;font-size:15px;">Data Pengajuan</h3>
                <p style="font-size:12px;color:#8998a6;margin-top:6px;">
                    Buka daftar pengajuan masyarakat.
                </p>
            </div>
        </a>

        <a href="{{ route('admin.masyarakat.index') }}"
           style="text-decoration:none;color:inherit;">
            <div class="card">
                <div style="font-size:28px;">👥</div>
                <h3 style="margin-top:12px;font-size:15px;">Data Masyarakat</h3>
                <p style="font-size:12px;color:#8998a6;margin-top:6px;">
                    Buka data masyarakat.
                </p>
            </div>
        </a>

        <a href="{{ route('admin.petugas.index') }}"
           style="text-decoration:none;color:inherit;">
            <div class="card">
                <div style="font-size:28px;">👨‍💼</div>
                <h3 style="margin-top:12px;font-size:15px;">Data Petugas</h3>
                <p style="font-size:12px;color:#8998a6;margin-top:6px;">
                    Buka data petugas.
                </p>
            </div>
        </a>

        <a href="{{ route('admin.laporan.index') }}"
           style="text-decoration:none;color:inherit;">
            <div class="card">
                <div style="font-size:28px;">📊</div>
                <h3 style="margin-top:12px;font-size:15px;">Laporan</h3>
                <p style="font-size:12px;color:#8998a6;margin-top:6px;">
                    Buka laporan pengajuan.
                </p>
            </div>
        </a>

    </div>
</div>

@endsection
