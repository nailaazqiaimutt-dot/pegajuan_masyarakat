
@extends('layouts.admin')

@section('content')

<style>
    .edit-wrap { padding:25px; color:#17324a; }
    .edit-card { background:white; padding:25px; border-radius:15px; max-width:850px; box-shadow:0 5px 20px #17324a0c; }
    .form-group { margin-bottom:20px; }
    .form-group label { display:block; font-size:13px; font-weight:700; margin-bottom:9px; }
    .form-group input,.form-group select,.form-group textarea {
        width:100%; padding:12px; border:1px solid #dfe8ec; border-radius:9px; font:inherit; box-sizing:border-box;
    }
    .form-group textarea { min-height:120px; resize:vertical; }
    .btn { display:inline-block; padding:12px 17px; border:0; border-radius:9px; text-decoration:none; cursor:pointer; font-weight:700; }
    .primary { background:#087e8b; color:white; }
    .light { background:#edf4f6; color:#345; }
    .error { color:#c03939; font-size:12px; margin-top:5px; }
</style>

<div class="edit-wrap">

    <h2>Edit Pengajuan</h2>
    <p style="color:#8192a3;margin-bottom:20px;">
        Perbarui status dan catatan pengajuan masyarakat.
    </p>

    <div class="edit-card">

        <div style="margin-bottom:22px;">
            <strong>Nomor Pengajuan:</strong>
            {{ $pengajuan->nomor_pengajuan }}
            <br><br>

            <strong>Nama Pemohon:</strong>
            {{ $pengajuan->masyarakat?->user?->name ?? '-' }}
            <br><br>

            <strong>Judul:</strong>
            {{ $pengajuan->judul_pengajuan }}
        </div>

        <form action="{{ route('admin.pengajuan.update', $pengajuan->id) }}"
              method="POST">

            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="status">Status Pengajuan</label>

                <select name="status" id="status" required>
                    <option value="menunggu" @selected(old('status', $pengajuan->status) === 'menunggu')>
                        Menunggu
                    </option>

                    <option value="diproses" @selected(old('status', $pengajuan->status) === 'diproses')>
                        Diproses
                    </option>

                    <option value="perlu_perbaikan" @selected(old('status', $pengajuan->status) === 'perlu_perbaikan')>
                        Perlu Perbaikan
                    </option>

                    <option value="disetujui" @selected(old('status', $pengajuan->status) === 'disetujui')>
                        Disetujui
                    </option>

                    <option value="ditolak" @selected(old('status', $pengajuan->status) === 'ditolak')>
                        Ditolak
                    </option>

                    <option value="selesai" @selected(old('status', $pengajuan->status) === 'selesai')>
                        Selesai
                    </option>
                </select>

                @error('status')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="catatan">Catatan Admin</label>

                <textarea
                    name="catatan"
                    id="catatan"
                    placeholder="Masukkan catatan untuk pengajuan ini..."
                >{{ old('catatan', $pengajuan->catatan) }}</textarea>

                @error('catatan')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn primary">
                Simpan Perubahan
            </button>

            <a href="{{ route('admin.pengajuan.show', $pengajuan->id) }}"
               class="btn light">
                Batal
            </a>

        </form>

    </div>
</div>

@endsection
