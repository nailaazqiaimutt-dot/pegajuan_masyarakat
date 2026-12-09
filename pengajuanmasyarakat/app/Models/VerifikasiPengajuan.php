<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VerifikasiPengajuan extends Model
{
    protected $table = 'verifikasi_pengajuans';

    protected $fillable = [
        'pengajuan_id',
        'user_id',
        'hasil',
        'catatan',
        'tanggal_verifikasi',
    ];
}
