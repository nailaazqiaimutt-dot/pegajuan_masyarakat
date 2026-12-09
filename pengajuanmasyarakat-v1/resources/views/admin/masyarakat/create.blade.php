@extends('layouts.admin')

@section('content')

<style>
    .form-page {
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

    .btn-back {
        background: #173b57;
        color: white;
        padding: 10px 17px;
        border-radius: 9px;
        text-decoration: none;
        font-weight: 600;
    }

    .btn-back:hover {
        background: #102d43;
        color: white;
    }

    .form-card {
        background: white;
        border: 1px solid #e9eef3;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(20,45,70,.06);
        margin-bottom: 22px;
        overflow: hidden;
    }

    .form-card-header {
        padding: 20px 24px;
        border-bottom: 1px solid #edf0f4;
    }

    .form-card-header h5 {
        color: #173b57;
        font-size: 17px;
        font-weight: 700;
        margin: 0;
    }

    .form-card-body {
        padding: 25px;
    }

    .form-label {
        color: #34495e;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .form-control,
    .form-select {
        min-height: 44px;
        border: 1px solid #dce3ea;
        border-radius: 8px;
        font-size: 14px;
    }

    textarea.form-control {
        min-height: 100px;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #168b91;
        box-shadow: 0 0 0 3px rgba(22,139,145,.10);
    }

    .form-group {
        margin-bottom: 19px;
    }

    .required {
        color: #dc3545;
    }

    .section-description {
        color: #8a96a3;
        font-size: 13px;
        margin-top: 6px;
    }

    .btn-save {
        background: #168b91;
        border: none;
        color: white;
        padding: 11px 22px;
        border-radius: 8px;
        font-weight: 600;
    }

    .btn-save:hover {
        background: #11747a;
        color: white;
    }

    .btn-cancel {
        background: #eef1f4;
        color: #536273;
        padding: 11px 22px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 600;
    }

    .btn-cancel:hover {
        background: #dfe4e9;
        color: #34495e;
    }

    @media(max-width: 768px) {
        .form-card-body {
            padding: 18px;
        }
    }
</style>

<div class="container-fluid form-page">

    {{-- HEADER --}}
    <div class="page-heading">
        <div>
            <h3>Tambah Masyarakat</h3>
            <p>Tambahkan data akun dan informasi masyarakat baru.</p>
        </div>

        <a href="{{ route('admin.masyarakat.index') }}" class="btn-back">
            <i class="fas fa-arrow-left me-2"></i>Kembali
        </a>
    </div>

    {{-- PESAN VALIDASI --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Periksa kembali data yang dimasukkan.</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.masyarakat.store') }}" method="POST">
        @csrf

        {{-- DATA AKUN --}}
        <div class="form-card">
            <div class="form-card-header">
                <h5>
                    <i class="fas fa-user-circle text-primary me-2"></i>
                    Informasi Akun
                </h5>
                <div class="section-description">
                    Informasi untuk akun login masyarakat.
                </div>
            </div>

            <div class="form-card-body">
                <div class="row">

                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">
                                Nama Lengkap <span class="required">*</span>
                            </label>
                            <input type="text" name="name"
                                class="form-control"
                                value="{{ old('name') }}"
                                placeholder="Masukkan nama lengkap"
                                required>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">
                                Username <span class="required">*</span>
                            </label>
                            <input type="text" name="username"
                                class="form-control"
                                value="{{ old('username') }}"
                                placeholder="Masukkan username"
                                required>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">
                                Password <span class="required">*</span>
                            </label>
                            <input type="password" name="password"
                                class="form-control"
                                placeholder="Minimal 8 karakter"
                                required>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Nomor HP</label>
                            <input type="text" name="no_hp"
                                class="form-control"
                                value="{{ old('no_hp') }}"
                                placeholder="Masukkan nomor HP">
                        </div>
                    </div>

                </div>
            </div>
        </div>

        {{-- DATA PRIBADI --}}
        <div class="form-card">
            <div class="form-card-header">
                <h5>
                    <i class="fas fa-id-card text-primary me-2"></i>
                    Informasi Pribadi
                </h5>
                <div class="section-description">
                    Lengkapi identitas pribadi masyarakat.
                </div>
            </div>

            <div class="form-card-body">
                <div class="row">

                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">
                                NIK <span class="required">*</span>
                            </label>
                            <input type="text" name="nik"
                                class="form-control"
                                value="{{ old('nik') }}"
                                maxlength="16"
                                placeholder="Masukkan 16 digit NIK"
                                required>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Pekerjaan</label>
                            <input type="text" name="pekerjaan"
                                class="form-control"
                                value="{{ old('pekerjaan') }}"
                                placeholder="Masukkan pekerjaan">
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Tempat Lahir</label>
                            <input type="text" name="tempat_lahir"
                                class="form-control"
                                value="{{ old('tempat_lahir') }}"
                                placeholder="Masukkan tempat lahir">
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Tanggal Lahir</label>
                            <input type="date" name="tanggal_lahir"
                                class="form-control"
                                value="{{ old('tanggal_lahir') }}">
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Jenis Kelamin</label>
                            <select name="jenis_kelamin" class="form-select">
                                <option value="">Pilih jenis kelamin</option>
                                <option value="L" {{ old('jenis_kelamin') == 'L' ? 'selected' : '' }}>
                                    Laki-laki
                                </option>
                                <option value="P" {{ old('jenis_kelamin') == 'P' ? 'selected' : '' }}>
                                    Perempuan
                                </option>
                            </select>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        {{-- ALAMAT --}}
        <div class="form-card">
            <div class="form-card-header">
                <h5>
                    <i class="fas fa-map-marker-alt text-primary me-2"></i>
                    Informasi Alamat
                </h5>
                <div class="section-description">
                    Masukkan alamat lengkap tempat tinggal masyarakat.
                </div>
            </div>

            <div class="form-card-body">
                <div class="row">

                    <div class="col-12">
                        <div class="form-group">
                            <label class="form-label">Alamat Lengkap</label>
                            <textarea name="alamat_lengkap"
                                class="form-control"
                                placeholder="Masukkan alamat lengkap">{{ old('alamat_lengkap') }}</textarea>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Desa / Kelurahan</label>
                            <input type="text" name="desa_kelurahan"
                                class="form-control"
                                value="{{ old('desa_kelurahan') }}"
                                placeholder="Nama desa atau kelurahan">
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Kecamatan</label>
                            <input type="text" name="kecamatan"
                                class="form-control"
                                value="{{ old('kecamatan') }}"
                                placeholder="Nama kecamatan">
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Kabupaten</label>
                            <input type="text" name="kabupaten"
                                class="form-control"
                                value="{{ old('kabupaten') }}"
                                placeholder="Nama kabupaten">
                        </div>
                    </div>

                </div>
            </div>
        </div>

        {{-- TOMBOL --}}
        <div class="d-flex justify-content-end flex-wrap gap-2">
            <a href="{{ route('admin.masyarakat.index') }}"
                class="btn-cancel">
                Batal
            </a>

            <button type="submit" class="btn-save">
                <i class="fas fa-save me-2"></i>
                Simpan Data Masyarakat
            </button>
        </div>

    </form>
</div>

@endsection
