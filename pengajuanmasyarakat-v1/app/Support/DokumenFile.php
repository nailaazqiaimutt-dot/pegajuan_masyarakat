<?php

namespace App\Support;

use App\Models\DokumenPengajuan;
use Illuminate\Support\Facades\Storage;

class DokumenFile
{
    public const DISK = 'local';

    public const JENIS = [
        'KTP',
        'Kartu Keluarga (KK)',
        'Surat Keterangan Tidak Mampu',
        'Surat Keterangan Domisili',
        'Surat Keterangan Usaha',
        'Surat Keterangan Sekolah',
        'Surat Keterangan Kesehatan',
        'Foto Kondisi / Bukti Pendukung',
        'Surat Pengantar',
        'Lainnya',
    ];

    /** Status pengajuan yang masih boleh ditambah dokumen. */
    public const STATUS_BOLEH_UPLOAD = ['menunggu', 'diproses', 'perlu_perbaikan'];

    /** Status pengajuan yang masih boleh menghapus dokumen. */
    public const STATUS_BOLEH_HAPUS = ['menunggu', 'perlu_perbaikan'];

    /** Tampilkan (inline) atau unduh file dokumen. */
    public static function kirim(DokumenPengajuan $dokumen, bool $unduh = false)
    {
        $disk = Storage::disk(self::DISK);

        if (!$dokumen->file_path || !$disk->exists($dokumen->file_path)) {
            abort(404, 'File dokumen tidak ditemukan di penyimpanan.');
        }

        $namaTampil = $dokumen->nama_file ?: basename($dokumen->file_path);
        $path = $disk->path($dokumen->file_path);

        if ($unduh) {
            return response()->download($path, $namaTampil);
        }

        return response()->file($path, [
            'Content-Type'        => $dokumen->tipe_file ?: 'application/octet-stream',
            'Content-Disposition' => 'inline; filename="' . addslashes($namaTampil) . '"',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public static function ikon(?string $tipe): string
    {
        return match (true) {
            $tipe === 'application/pdf'              => '📕',
            str_starts_with((string) $tipe, 'image/') => '🖼️',
            default                                   => '📄',
        };
    }
}
