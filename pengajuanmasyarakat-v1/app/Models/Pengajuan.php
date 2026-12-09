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

    /** Label status yang ramah dibaca. */
    public const STATUS_LABEL = [
        'menunggu'        => 'Menunggu',
        'diproses'        => 'Sedang Diproses',
        'perlu_perbaikan' => 'Perlu Perbaikan',
        'disetujui'       => 'Disetujui',
        'ditolak'         => 'Ditolak',
        'selesai'         => 'Selesai',
    ];

    public static function labelStatus(?string $status): string
    {
        return self::STATUS_LABEL[$status] ?? ucfirst(str_replace('_', ' ', (string) $status));
    }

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
