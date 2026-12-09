
@extends('layouts.admin')

@section('content')

<div style="padding:24px">
    <div style="background:white;padding:25px;border-radius:14px;max-width:850px">
        <h2 style="color:#173b5e">Tambah Pengguna</h2>
        <p style="color:#718096">Masukkan informasi akun pengguna baru.</p>

        @if($errors->any())
            <div style="background:#ffeded;color:#a52a2a;padding:12px;border-radius:8px;margin-bottom:15px">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('admin.user.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(230px,1fr));gap:18px">

                <div>
                    <label>Nama Lengkap</label>
                    <input name="name" value="{{ old('name') }}" required
                           style="width:100%;padding:11px;border:1px solid #ddd;border-radius:8px">
                </div>

                <div>
                    <label>Username</label>
                    <input name="username" value="{{ old('username') }}" required
                           style="width:100%;padding:11px;border:1px solid #ddd;border-radius:8px">
                </div>

                <div>
                    <label>Password</label>
                    <input type="password" name="password" required minlength="6"
                           style="width:100%;padding:11px;border:1px solid #ddd;border-radius:8px">
                </div>

                <div>
                    <label>Nomor HP</label>
                    <input name="no_hp" value="{{ old('no_hp') }}"
                           style="width:100%;padding:11px;border:1px solid #ddd;border-radius:8px">
                </div>

                <div>
                    <label>Role Pengguna</label>
                    <select name="role" required
                            style="width:100%;padding:11px;border:1px solid #ddd;border-radius:8px">
                        <option value="">Pilih Role</option>
                        <option value="admin">Admin</option>
                        <option value="petugas">Petugas</option>
                        <option value="masyarakat">Masyarakat</option>
                    </select>
                </div>

                <div>
                    <label>Status</label>
                    <select name="status" required
                            style="width:100%;padding:11px;border:1px solid #ddd;border-radius:8px">
                        <option value="aktif">Aktif</option>
                        <option value="nonaktif">Nonaktif</option>
                    </select>
                </div>

                <div>
                    <label>Foto Pengguna</label>
                    <input type="file" name="foto" accept="image/*"
                           style="width:100%;padding:10px;border:1px solid #ddd;border-radius:8px">
                </div>

                <div>
                    <label>Alamat</label>
                    <textarea name="alamat" rows="3"
                              style="width:100%;padding:11px;border:1px solid #ddd;border-radius:8px">{{ old('alamat') }}</textarea>
                </div>

            </div>

            <div style="margin-top:22px;display:flex;gap:10px">
                <button type="submit"
                        style="background:#167dba;color:white;padding:11px 20px;border:0;border-radius:8px;cursor:pointer">
                    Simpan Pengguna
                </button>

                <a href="{{ route('admin.user.index') }}"
                   style="background:#eee;color:#333;padding:11px 20px;border-radius:8px;text-decoration:none">
                    Kembali
                </a>
            </div>
        </form>
    </div>
</div>

@endsection
