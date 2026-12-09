
@extends('layouts.petugas')

@section('title', 'Dashboard Petugas')
@section('header', 'Dashboard')

@section('content')

<div class="page-heading">
    <h1>Dashboard Petugas</h1>
    <p>Selamat datang di panel pengelolaan pengajuan masyarakat.</p>
</div>

<div class="welcome-card">
    <h2>Selamat datang, {{ $user->name }}!</h2>
    <p>
        Anda berhasil masuk sebagai petugas.
        Silakan gunakan menu navigasi untuk mengelola,
        memverifikasi, dan memberikan tanggapan terhadap pengajuan masyarakat.
    </p>
</div>

<h2 class="section-title">Menu Pengelolaan</h2>

<div class="quick-grid">

    <a href="{{ route('petugas.pengajuan.index') }}" class="quick-card">
        <div class="symbol">📋</div>
        <h3>Data Pengajuan</h3>
        <p>Lihat dan kelola data pengajuan yang masuk dari masyarakat.</p>
    </a>

    <a href="{{ route('petugas.verifikasi.index') }}" class="quick-card">
        <div class="symbol">✔️</div>
        <h3>Verifikasi Pengajuan</h3>
        <p>Periksa dan lakukan proses verifikasi pengajuan masyarakat.</p>
    </a>

    <a href="{{ route('petugas.tanggapan.index') }}" class="quick-card">
        <div class="symbol">💬</div>
        <h3>Tanggapan</h3>
        <p>Kelola tanggapan terhadap pengajuan yang diterima.</p>
    </a>

    <a href="{{ route('petugas.status.index') }}" class="quick-card">
        <div class="symbol">📊</div>
        <h3>Status Pengajuan</h3>
        <p>Pantau status pengajuan masyarakat.</p>
    </a>

</div>

@endsection
