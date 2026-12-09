@extends('layouts.admin')

@section('content')

<style>
    .edit-wrapper {
        padding: 10px 5px 30px;
    }

    .page-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 25px;
    }

    .page-heading h3 {
        color: #173b57;
        font-size: 25px;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .page-heading p {
        color: #84909c;
        margin: 0;
    }

    .edit-card {
        background: white;
        border: 1px solid #e9eef3;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(20,45,70,.06);
        margin-bottom: 22px;
        overflow: hidden;
    }

    .card-heading {
        padding: 20px 24px;
        border-bottom: 1px solid #edf0f4;
        color: #173b57;
        font-size: 17px;
        font-weight: 700;
    }

    .card-body {
        padding: 25px;
    }

    .info-label {
        display: block;
        color: #84909c;
        font-size: 12px;
        margin-bottom: 5px;
    }

    .info-value {
        color: #263b4d;
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 20px;
        overflow-wrap: anywhere;
    }

    .form-label {
        color: #34495e;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .form-control, .form-select {
        min-height: 45px;
        border: 1px solid #dce3ea;
        border-radius: 8px;
        font-size: 14px;
    }

    textarea.form-control {
        min-height: 120px;
    }

    .form-control:focus, .form-select:focus {
        border-color: #168b91;
        box-shadow: 0 0 0 3px rgba(22,139,145,.10);
    }

    .btn-save {
        background: #168b91;
        border: none;
        color: white;
        padding: 11px 22px;
        border-radius: 8px;
        font-weight: 600;
        text-decoration: none;
    }

    .btn-save:hover {
        background: #11747a;
        color: white;
    }

    .btn-back {
        background: #eef1f4;
        color: #536273;
        padding: 11px 18px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 600;
    }

    .btn-back:hover {
        background: #dfe4e9;
        color: #34495e;
    }
</style>

<div class="container-fluid edit-wrapper">

    <div class="page-heading">
        <div>
            <h3>Edit Status Pengajuan</h3>
            <p>Periksa pengajuan dan tentukan status hasil pemeriksaan.</p>
        </div>

        <a href="{{ route('admin.pengajuan.detail', $pengajuan->id) }}"
           class="btn-back">
            <i class="fas fa-arrow-left me-2"></i>Kembali
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Periksa kembali data berikut:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.pengajuan.update', $pengajuan->id) }}"
          method="POST">

        @csrf
        @method('PUT')

        <div class="edit-card">
            <div class="card-heading">
                <i class="fas fa-file-alt me-2"></i>
                Informasi Pengajuan
            </div>

            <div class="card-body">
                <div class="row">

                    <div class="col-md-6">
                        <span class="info-label">Nomor Pengajuan</span>
                        <div class="info-value">
                            {{ $pengajuan->nomor_pengajuan }}
                        </div>
                    </div>

                    <div class="col-md-6">
                        <span class="info-label">Judul Pengajuan</span>
                        <div class="info-value">
                            {{ $pengajuan->judul_pengajuan }}
                        </div>
                    </div>

                    <div class="col-md-6">
                        <span class="info-label">Nama Masyarakat</span>
                        <div class="info-value">
                            {{ $pengajuan->masyarakat->user->name ?? '-' }}
                        </div>
                    </div>

                    <div class="col-md-6">
                        <span class="info-label">NIK</span>
                        <div class="info-value">
                            {{ $pengajuan->masyarakat->nik ?? '-' }}
                        </div>
                    </div>

                    <div class="col-md-6">
                        <span class="info-label">Kategori Pengajuan</span>
                        <div class="info-value">
                            {{ $pengajuan->kategori->nama_kategori ?? '-' }}
                        </div>
                    </div>

                    <div class="col-md-6">
                        <span class="info-label">Tanggal Pengajuan</span>
                        <div class="info-value">
                            {{ $pengajuan->tanggal_pengajuan
                                ? \Carbon\Carbon::parse($pengajuan->tanggal_pengajuan)->format('d-m-Y')
                                : '-' }}
                        </div>
                    </div>

                    <div class="col-12">
                        <span class="info-label">Isi Pengajuan</span>
                        <div class="info-value">
                            {{ $pengajuan->isi_pengajuan }}
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <div class="edit-card">
            <div class="card-heading">
                <i class="fas fa-tasks me-2"></i>
                Hasil Pemeriksaan Admin
            </div>

            <div class="card-body">

                <div class="mb-4">
                    <label class="form-label">
                        Status Pengajuan <span class="text-danger">*</span>
                    </label>

                    <select name="status" class="form-select" required>

                        <option value="menunggu"
                            {{ old('status', $pengajuan->status) == 'menunggu' ? 'selected' : '' }}>
                            Menunggu
                        </option>

                        <option value="diproses"
                            {{ old('status', $pengajuan->status) == 'diproses' ? 'selected' : '' }}>
                            Sedang Diproses
                        </option>

                        <option value="perlu_perbaikan"
                            {{ old('status', $pengajuan->status) == 'perlu_perbaikan' ? 'selected' : '' }}>
                            Perlu Perbaikan
                        </option>

                        <option value="disetujui"
                            {{ old('status', $pengajuan->status) == 'disetujui' ? 'selected' : '' }}>
                            Disetujui
                        </option>

                        <option value="ditolak"
                            {{ old('status', $pengajuan->status) == 'ditolak' ? 'selected' : '' }}>
                            Ditolak
                        </option>

                        <option value="selesai"
                            {{ old('status', $pengajuan->status) == 'selesai' ? 'selected' : '' }}>
                            Selesai
                        </option>

                    </select>
                </div>

                <div class="mb-4">
                    <label class="form-label">Catatan Pemeriksaan</label>

                    <textarea name="catatan"
                              class="form-control"
                              placeholder="Masukkan catatan atau alasan hasil pemeriksaan...">{{ old('catatan', $pengajuan->catatan) }}</textarea>

                    <small class="text-muted">
                        Catatan dapat berisi alasan penolakan atau persyaratan
                        perbaikan yang harus dilengkapi masyarakat.
                    </small>
                </div>

                <div class="d-flex justify-content-end flex-wrap gap-2">

                    <a href="{{ route('admin.pengajuan.detail', $pengajuan->id) }}"
                       class="btn-back">
                        Batal
                    </a>

                    <button type="submit" class="btn-save">
                        <i class="fas fa-save me-2"></i>
                        Simpan Perubahan
                    </button>

                </div>

            </div>
        </div>

    </form>

</div>

@endsection
