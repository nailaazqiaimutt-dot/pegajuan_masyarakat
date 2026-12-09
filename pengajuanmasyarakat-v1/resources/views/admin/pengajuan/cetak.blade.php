
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Pengajuan</title>

    <style>
        body { font-family:Arial,sans-serif; color:#222; padding:30px; }
        .header { text-align:center; border-bottom:3px solid #222; padding-bottom:15px; margin-bottom:25px; }
        .header h2 { margin:5px 0; }
        table { width:100%; border-collapse:collapse; }
        td { padding:10px; border-bottom:1px solid #ddd; vertical-align:top; }
        td:first-child { width:210px; font-weight:bold; }
        .signature { margin-top:70px; width:260px; margin-left:auto; text-align:center; }
        .actions { margin-bottom:25px; }
        button { padding:10px 18px; cursor:pointer; }
        @media print { .actions {display:none;} body {padding:0;} }
    </style>
</head>

<body>

<div class="actions">
    <button onclick="window.print()">Cetak Pengajuan</button>
    <button onclick="window.close()">Tutup</button>
</div>

<div class="header">
    <h2>PEMERINTAH DESA / KELURAHAN</h2>
    <h2>LAYANAN PENGAJUAN MASYARAKAT</h2>
    <p>Dokumen Informasi Pengajuan Masyarakat</p>
</div>

<h3 style="text-align:center;">DATA PENGAJUAN</h3>

<table>
    <tr>
        <td>Nomor Pengajuan</td>
        <td>{{ $pengajuan->nomor_pengajuan }}</td>
    </tr>
    <tr>
        <td>Nama Pemohon</td>
        <td>{{ $pengajuan->masyarakat?->user?->name ?? '-' }}</td>
    </tr>
    <tr>
        <td>Kategori</td>
        <td>{{ $pengajuan->kategori?->nama_kategori ?? '-' }}</td>
    </tr>
    <tr>
        <td>Judul Pengajuan</td>
        <td>{{ $pengajuan->judul_pengajuan }}</td>
    </tr>
    <tr>
        <td>Tanggal Pengajuan</td>
        <td>{{ $pengajuan->tanggal_pengajuan?->format('d-m-Y') ?? '-' }}</td>
    </tr>
    <tr>
        <td>Status</td>
        <td>{{ ucfirst(str_replace('_', ' ', $pengajuan->status)) }}</td>
    </tr>
    <tr>
        <td>Isi Pengajuan</td>
        <td>{{ $pengajuan->isi_pengajuan }}</td>
    </tr>
    <tr>
        <td>Catatan</td>
        <td>{{ $pengajuan->catatan ?: '-' }}</td>
    </tr>
</table>

<div class="signature">
    <p>Mengetahui,</p>
    <p>Petugas / Admin</p>
    <br><br><br>
    <p><strong>(................................)</strong></p>
</div>

</body>
</html>
