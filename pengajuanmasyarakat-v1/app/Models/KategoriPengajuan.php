<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KategoriPengajuan extends Model
{
    protected $table = 'kategori_pengajuans';

    protected $fillable = [
        'nama_kategori',
        'deskripsi',
        'persyaratan',
        'status',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];

    public function pengajuans(): HasMany
    {
        return $this->hasMany(
            Pengajuan::class,
            'kategori_pengajuan_id'
        );
    }

    public function scopeAktif($query)
    {
        return $query->where('status', 1);
    }
}
