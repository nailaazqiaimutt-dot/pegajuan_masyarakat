<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class ErdController extends Controller
{
    public function index()
    {
        $entitas = [
            ['users',                 'Akun login semua role (admin, petugas, masyarakat).',                'id'],
            ['masyarakats',           'Profil lengkap masyarakat (NIK, alamat, dll). 1 user = 1 profil.',   'user_id → users'],
            ['petugas',               'Profil petugas (NIP, jabatan, bagian). 1 user = 1 profil.',          'user_id → users'],
            ['kategori_pengajuans',   'Jenis bantuan beserta persyaratannya.',                              '-'],
            ['pengajuans',            'Pengajuan bantuan yang dikirim masyarakat.',                         'masyarakat_id, kategori_pengajuan_id, petugas_id'],
            ['dokumen_pengajuans',    'Dokumen yang diunggah untuk sebuah pengajuan.',                      'pengajuan_id → pengajuans'],
            ['verifikasi_pengajuans', 'Hasil verifikasi pengajuan oleh petugas/admin.',                     'pengajuan_id, user_id'],
            ['tanggapans',            'Tanggapan petugas terhadap pengajuan.',                              'pengajuan_id, user_id'],
            ['riwayat_pengajuans',    'Catatan perubahan status pengajuan.',                                'pengajuan_id, user_id'],
            ['notifikasis',           'Notifikasi untuk user (status pengajuan, dokumen baru, dll).',       'user_id → users'],
        ];

        $relasi = [
            ['users',               'masyarakats',           '1 : 0..1'],
            ['users',               'petugas',               '1 : 0..1'],
            ['users',               'notifikasis',           '1 : N'],
            ['users',               'verifikasi_pengajuans', '1 : N'],
            ['users',               'tanggapans',            '1 : N'],
            ['users',               'riwayat_pengajuans',    '0..1 : N'],
            ['masyarakats',         'pengajuans',            '1 : N'],
            ['kategori_pengajuans', 'pengajuans',            '1 : N'],
            ['petugas',             'pengajuans',            '0..1 : N'],
            ['pengajuans',          'dokumen_pengajuans',    '1 : N'],
            ['pengajuans',          'verifikasi_pengajuans', '1 : N'],
            ['pengajuans',          'tanggapans',            '1 : N'],
            ['pengajuans',          'riwayat_pengajuans',    '1 : N'],
        ];

        return view('admin.erd.index', compact('entitas', 'relasi'));
    }
}
