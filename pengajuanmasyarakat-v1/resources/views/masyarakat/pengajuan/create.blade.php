
@extends('layouts.masyarakat')

@section('content')

<div class="page-heading">
    <h1>Buat Pengajuan</h1>
    <p>Silakan lengkapi formulir untuk mengirim pengajuan kepada petugas.</p>
</div>

<div class="card" style="max-width:900px; padding:28px;">

    <div style="margin-bottom:24px;">
        <h2 style="font-size:20px; margin-bottom:6px;">Formulir Pengajuan Masyarakat</h2>
        <p style="color:#64748b; font-size:14px;">
            Pastikan informasi yang kamu masukkan sudah benar.
        </p>
    </div>

    @if(session('error'))
        <div class="alert">{{ session('error') }}</div>
    @endif

    @if($errors->any())
        <div class="alert">
            <strong>Periksa kembali formulir:</strong>
            <ul style="margin:8px 0 0 20px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if($kategori->isEmpty())
        <div class="alert">
            Belum ada kategori pengajuan yang aktif. Silakan hubungi administrator.
        </div>
    @else

    <form action="{{ route('masyarakat.pengajuan.store') }}" method="POST">
        @csrf

        <div style="margin-bottom:20px;">
            <label style="display:block; font-weight:600; margin-bottom:8px;">
                Nama Pemohon
            </label>
            <input
                type="text"
                value="{{ auth()->user()->name }}"
                readonly
                style="width:100%; padding:12px; border:1px solid #ddd; border-radius:9px; background:#f3f4f6;"
            >
        </div>

        <div style="margin-bottom:20px;">
            <label style="display:block; font-weight:600; margin-bottom:8px;">
                Kategori Pengajuan <span style="color:red;">*</span>
            </label>
            <select
                name="kategori_pengajuan_id"
                required
                style="width:100%; padding:12px; border:1px solid #ddd; border-radius:9px; background:white;"
            >
                <option value="">-- Pilih Kategori Pengajuan --</option>
                @foreach($kategori as $item)
                    <option
                        value="{{ $item->id }}"
                        {{ old('kategori_pengajuan_id') == $item->id ? 'selected' : '' }}
                    >
                        {{ $item->nama_kategori }}
                    </option>
                @endforeach
            </select>
        </div>

        <div id="syaratBox" style="display:none; margin:-8px 0 20px; background:#f0f9ff; border:1px solid #bfe3f7; border-radius:10px; padding:14px 16px; font-size:13px; color:#1e4e6b;">
            <strong>Dokumen yang perlu disiapkan:</strong>
            <ul id="syaratList" style="margin:8px 0 0 20px; line-height:1.8;"></ul>
            <div style="margin-top:8px; font-size:12px;">
                Setelah mengirim pengajuan, unggah dokumen di menu <strong>Dokumen</strong>.
                <a href="{{ route('syarat') }}" target="_blank" style="color:#2563eb;">Lihat semua syarat</a>
            </div>
        </div>

        <div style="margin-bottom:20px;">
            <label style="display:block; font-weight:600; margin-bottom:8px;">
                Judul Pengajuan <span style="color:red;">*</span>
            </label>
            <input
                type="text"
                name="judul_pengajuan"
                value="{{ old('judul_pengajuan') }}"
                placeholder="Masukkan judul pengajuan"
                maxlength="255"
                required
                style="width:100%; padding:12px; border:1px solid #ddd; border-radius:9px;"
            >
        </div>

        <div style="margin-bottom:24px;">
            <label style="display:block; font-weight:600; margin-bottom:8px;">
                Isi Pengajuan <span style="color:red;">*</span>
            </label>
            <textarea
                name="isi_pengajuan"
                rows="7"
                minlength="10"
                required
                placeholder="Jelaskan pengajuan Anda secara lengkap..."
                style="width:100%; padding:12px; border:1px solid #ddd; border-radius:9px; resize:vertical;"
            >{{ old('isi_pengajuan') }}</textarea>
            <small style="color:#64748b;">
                Minimal 10 karakter. Jelaskan kebutuhan atau tujuan pengajuan dengan jelas.
            </small>
        </div>

        <div style="display:flex; gap:12px; flex-wrap:wrap;">
            <button
                type="submit"
                style="background:#2563eb; color:white; border:0; padding:13px 22px; border-radius:9px; font-weight:600; cursor:pointer;"
            >
                Kirim Pengajuan
            </button>

            <a
                href="{{ route('masyarakat.pengajuan.index') }}"
                style="background:#e5e7eb; color:#334155; padding:13px 22px; border-radius:9px; text-decoration:none; font-weight:600;"
            >
                Kembali
            </a>
        </div>
    </form>
    @endif
</div>

@endsection

@push('scripts')
<script>
    (function () {
        var syarat = @json(
            $kategori->mapWithKeys(function ($k) {
                return [$k->id => \App\Http\Controllers\SyaratController::pecahSyarat($k->persyaratan)];
            })
        );

        var select = document.querySelector('select[name="kategori_pengajuan_id"]');
        var box = document.getElementById('syaratBox');
        var list = document.getElementById('syaratList');
        if (!select || !box || !list) return;

        function tampil() {
            var items = syarat[select.value] || [];
            list.innerHTML = '';
            items.forEach(function (t) {
                var li = document.createElement('li');
                li.textContent = t;
                list.appendChild(li);
            });
            box.style.display = items.length ? 'block' : 'none';
        }

        select.addEventListener('change', tampil);
        tampil();
    })();
</script>
@endpush
