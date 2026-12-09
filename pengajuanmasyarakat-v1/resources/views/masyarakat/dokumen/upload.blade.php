@extends('layouts.masyarakat')

@section('title', 'Upload Dokumen')

@push('styles')
<style>
    .up-grid { display:grid; grid-template-columns: minmax(0,1.6fr) minmax(0,1fr); gap:22px; align-items:start; max-width:1050px; }
    .up-label { display:block; font-weight:600; margin-bottom:8px; font-size:13px; }
    .up-input { width:100%; padding:12px; border:1px solid #d9e1ec; border-radius:9px; background:#fff; font-family:inherit; font-size:13px; }
    .up-input:focus { outline:2px solid #bfd6ff; border-color:#2563eb; }
    .up-field { margin-bottom:20px; }
    .up-drop { display:block; border:2px dashed #b9c9de; border-radius:12px; padding:26px 18px; text-align:center; background:#f7faff; cursor:pointer; transition:.2s; }
    .up-drop:hover, .up-drop.over { background:#eaf2ff; border-color:#2563eb; }
    .up-drop .ic { font-size:34px; }
    .up-drop p { font-size:13px; color:#52647d; margin-top:6px; }
    .up-drop small { color:#8995a7; font-size:11px; }
    .up-name { margin-top:10px; font-size:12px; font-weight:700; color:#166534; }
    .up-btn { background:#2563eb; color:#fff; border:0; padding:13px 22px; border-radius:9px; font-weight:600; cursor:pointer; font-size:13px; font-family:inherit; }
    .up-btn:hover { background:#1d4ed8; }
    .up-btn.gray { background:#e5e7eb; color:#334155; text-decoration:none; display:inline-block; }
    .up-side h3 { font-size:15px; margin-bottom:12px; color:#172b4d; }
    .up-side ul { margin-left:18px; font-size:12.5px; line-height:1.9; color:#52647d; }
    @media (max-width: 900px) { .up-grid { grid-template-columns: 1fr; } }
</style>
@endpush

@section('content')

<div class="page-heading">
    <h1>Upload Dokumen</h1>
    <p>Unggah dokumen persyaratan untuk pengajuan bantuan yang sudah kamu buat.</p>
</div>

@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

@if($errors->any())
    <div class="alert alert-danger">
        <strong>Periksa kembali formulir:</strong>
        <ul style="margin:8px 0 0 20px;">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@if($pengajuan->isEmpty())
    <div class="card" style="padding:40px; text-align:center; max-width:700px;">
        <div style="font-size:42px;margin-bottom:12px;">📝</div>
        <h3 style="margin-bottom:8px;">Belum Ada Pengajuan yang Bisa Dilengkapi</h3>
        <p style="color:#64748b;margin-bottom:20px;">
            Dokumen diunggah untuk sebuah pengajuan. Buat pengajuan terlebih dahulu
            (atau pastikan pengajuanmu belum berstatus disetujui, ditolak, atau selesai).
        </p>
        <a href="{{ route('masyarakat.pengajuan.create') }}" class="up-btn" style="text-decoration:none;display:inline-block;">+ Buat Pengajuan</a>
    </div>
@else

<div class="up-grid">

    <div class="card" style="padding:28px;">
        <form action="{{ route('masyarakat.dokumen.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="up-field">
                <label class="up-label">Pengajuan <span style="color:red;">*</span></label>
                <select name="pengajuan_id" class="up-input" required>
                    <option value="">-- Pilih Pengajuan --</option>
                    @foreach($pengajuan as $p)
                        <option value="{{ $p->id }}"
                            {{ (string) old('pengajuan_id', $terpilih ?: ($pengajuan->count() === 1 ? $p->id : 0)) === (string) $p->id ? 'selected' : '' }}>
                            {{ $p->nomor_pengajuan }} — {{ \Illuminate\Support\Str::limit($p->judul_pengajuan, 40) }}
                            ({{ \App\Models\Pengajuan::labelStatus($p->status) }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="up-field">
                <label class="up-label">Jenis Dokumen <span style="color:red;">*</span></label>
                <select name="jenis_dokumen" class="up-input" required>
                    <option value="">-- Pilih Jenis Dokumen --</option>
                    @foreach($jenisDokumen as $j)
                        <option value="{{ $j }}" {{ old('jenis_dokumen') === $j ? 'selected' : '' }}>{{ $j }}</option>
                    @endforeach
                </select>
            </div>

            <div class="up-field">
                <label class="up-label">Nama Dokumen <small style="color:#8995a7;font-weight:400;">(opsional)</small></label>
                <input type="text" name="nama_dokumen" class="up-input" maxlength="150"
                       value="{{ old('nama_dokumen') }}" placeholder="Contoh: KTP Kepala Keluarga">
            </div>

            <div class="up-field">
                <label class="up-label">File Dokumen <span style="color:red;">*</span></label>

                <label class="up-drop" id="drop" for="file">
                    <div class="ic">⬆️</div>
                    <p><strong>Klik untuk memilih file</strong> atau seret ke sini</p>
                    <small>PDF, JPG, JPEG, PNG — maksimal 2 MB</small>
                    <div class="up-name" id="fileName"></div>
                </label>

                <input type="file" id="file" name="file" accept=".pdf,.jpg,.jpeg,.png" required style="display:none;">
            </div>

            <div class="up-field">
                <label class="up-label">Keterangan <small style="color:#8995a7;font-weight:400;">(opsional)</small></label>
                <textarea name="keterangan" rows="3" maxlength="500" class="up-input"
                          placeholder="Catatan tambahan untuk petugas...">{{ old('keterangan') }}</textarea>
            </div>

            <div style="display:flex;gap:12px;flex-wrap:wrap;">
                <button type="submit" class="up-btn">Upload Dokumen</button>
                <a href="{{ route('masyarakat.dokumen.index') }}" class="up-btn gray">Kembali</a>
            </div>
        </form>
    </div>

    <div class="card up-side" style="padding:24px;">
        <h3>Ketentuan Upload</h3>
        <ul>
            <li>Format file: <strong>PDF, JPG, JPEG, PNG</strong></li>
            <li>Ukuran maksimal <strong>2 MB</strong> per file</li>
            <li>Pastikan dokumen jelas dan terbaca</li>
            <li>Dokumen hanya bisa dihapus saat pengajuan masih <em>Menunggu</em> atau <em>Perlu Perbaikan</em></li>
            <li>Cek dokumen apa saja yang dibutuhkan di halaman
                <a href="{{ route('syarat') }}" target="_blank" style="color:#2563eb;">Syarat Pengajuan</a></li>
        </ul>
    </div>

</div>

@endif

@endsection

@push('scripts')
<script>
    (function () {
        var input = document.getElementById('file');
        var label = document.getElementById('fileName');
        var drop = document.getElementById('drop');
        if (!input) return;

        function show() {
            if (input.files && input.files.length) {
                var f = input.files[0];
                var mb = (f.size / 1048576).toFixed(2);
                label.textContent = '✔ ' + f.name + ' (' + mb + ' MB)';
                label.style.color = f.size > 2097152 ? '#b91c1c' : '#166534';
                if (f.size > 2097152) label.textContent += ' — melebihi 2 MB';
            } else {
                label.textContent = '';
            }
        }

        input.addEventListener('change', show);

        ['dragenter', 'dragover'].forEach(function (ev) {
            drop.addEventListener(ev, function (e) { e.preventDefault(); drop.classList.add('over'); });
        });
        ['dragleave', 'drop'].forEach(function (ev) {
            drop.addEventListener(ev, function (e) { e.preventDefault(); drop.classList.remove('over'); });
        });
        drop.addEventListener('drop', function (e) {
            if (e.dataTransfer.files.length) {
                input.files = e.dataTransfer.files;
                show();
            }
        });
    })();
</script>
@endpush
