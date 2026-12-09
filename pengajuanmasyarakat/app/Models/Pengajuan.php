<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengajuan extends Model
{
    protected $table = 'pengajuans';

    protected $fillable = [
        'nomor_pengajuan',
        'masyarakat_id',
        'kategori_pengajuan_id',
        'petugas_id',
        'judul_pengajuan',
        'isi_pengajuan',
        'tanggal_pengajuan',
        'status',
        'catatan',
    ];

    protected $casts = [
        'tanggal_pengajuan' => 'date',
    ];

    // Relasi ke masyarakat
    public function masyarakat()
    {
        return $this->belongsTo(Masyarakat::class, 'masyarakat_id');
    }

    // Relasi ke kategori pengajuan
    public function kategori()
    {
        return $this->belongsTo(
            KategoriPengajuan::class,
            'kategori_pengajuan_id'
        );
    }

    // Relasi ke petugas
    public function petugas()
    {
        return $this->belongsTo(Petugas::class, 'petugas_id');
    }

    // Relasi ke dokumen pengajuan
    public function dokumen()
    {
        return $this->hasMany(
            DokumenPengajuan::class,
            'pengajuan_id'
        );
    }
}
