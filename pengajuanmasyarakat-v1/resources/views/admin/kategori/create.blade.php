
@extends('layouts.admin')

@section('content')

<div class="page-heading">
    <h1>Tambah Kategori Pengajuan</h1>
    <p>Tambahkan kategori baru untuk kebutuhan pengajuan masyarakat.</p>
</div>

<div class="card" style="max-width:800px;padding:25px;">

    @if($errors->any())
        <div class="alert">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('admin.kategori.store') }}" method="POST">
        @csrf

        <div style="margin-bottom:20px;">
            <label>Nama Kategori</label>
            <input
                type="text"
                name="nama_kategori"
                value="{{ old('nama_kategori') }}"
                placeholder="Masukkan nama kategori"
                maxlength="100"
                required
                style="width:100%;padding:12px;margin-top:8px;border:1px solid #ddd;border-radius:8px;"
            >
        </div>

        <div style="margin-bottom:20px;">
            <label>Deskripsi</label>
            <textarea
                name="deskripsi"
                rows="4"
                placeholder="Masukkan deskripsi kategori"
                style="width:100%;padding:12px;margin-top:8px;border:1px solid #ddd;border-radius:8px;"
            >{{ old('deskripsi') }}</textarea>
        </div>

        <div style="margin-bottom:20px;">
            <label>Persyaratan</label>
            <textarea
                name="persyaratan"
                rows="4"
                placeholder="Tulis satu persyaratan per baris, contoh:&#10;Fotokopi KTP&#10;Fotokopi Kartu Keluarga"
                style="width:100%;padding:12px;margin-top:8px;border:1px solid #ddd;border-radius:8px;"
            >{{ old('persyaratan') }}</textarea>
        </div>

        <div style="margin-bottom:25px;">
            <label>
                <input type="checkbox" name="status" value="1"
                    {{ old('status', '1') ? 'checked' : '' }}>
                Kategori Aktif
            </label>
        </div>

        <button type="submit"
            style="background:#2563eb;color:white;border:0;padding:12px 22px;border-radius:8px;cursor:pointer;">
            Simpan Kategori
        </button>

        <a href="{{ route('admin.kategori.index') }}"
            style="display:inline-block;background:#e5e7eb;color:#333;padding:12px 22px;border-radius:8px;text-decoration:none;">
            Kembali
        </a>
    </form>
</div>

@endsection
