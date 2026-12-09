
@extends('layouts.admin')

@section('title', $judul)
@section('breadcrumb', $judul)

@section('content')

<div class="page-heading">
    <h1>{{ $judul }}</h1>
    <p>{{ $deskripsi }}</p>
</div>

<div class="card" style="text-align:center;padding:60px 20px;">

    <div style="font-size:55px;margin-bottom:18px;">
        📋
    </div>

    <h2 style="font-size:20px;margin-bottom:10px;">
        {{ $judul }}
    </h2>

    <p style="color:#8998a6;font-size:13px;">
        Halaman berhasil dibuka. Fitur pengelolaan pada bagian ini
        akan dilengkapi sesuai struktur database.
    </p>

</div>

@endsection
