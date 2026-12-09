<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DokumenPengajuan extends Model
{
    protected $table = 'dokumen_pengajuans';

    protected $fillable = [
        'pengajuan_id',
        'nama_dokumen',
        'jenis_dokumen',
        'nama_file',
        'file_path',
        'tipe_file',
        'ukuran_file',
        'keterangan',
    ];

    public function pengajuan()
    {
        return $this->belongsTo(Pengajuan::class, 'pengajuan_id');
    }

    /** Ukuran file dalam format mudah dibaca (KB / MB). */
    public function getUkuranTampilAttribute(): string
    {
        $bytes = (int) $this->ukuran_file;

        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2, ',', '.') . ' MB';
        }

        return number_format(max($bytes, 0) / 1024, 1, ',', '.') . ' KB';
    }
}
