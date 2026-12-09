<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DokumenPengajuan extends Model
{
    protected $table = 'dokumen_pengajuans';

    protected $fillable = [
        'pengajuan_id',
        'nama_dokumen',
        'nama_file',
        'file',
        'file_path',
        'jenis_dokumen',
        'keterangan',
    ];

    public function pengajuan()
    {
        return $this->belongsTo(
            Pengajuan::class,
            'pengajuan_id'
        );
    }
}
