<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\KategoriPengajuan;

class KategoriPengajuanSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'nama_kategori' => 'Bantuan Sosial',
                'deskripsi' => 'Bantuan sosial untuk masyarakat kurang mampu.',
                'persyaratan' => "Fotokopi KTP pemohon\nFotokopi Kartu Keluarga (KK)\nSurat Keterangan Tidak Mampu dari desa/kelurahan\nFoto kondisi tempat tinggal (jika diminta petugas)",
            ],
            [
                'nama_kategori' => 'Bantuan Sembako',
                'deskripsi' => 'Bantuan kebutuhan pokok masyarakat.',
                'persyaratan' => "Fotokopi KTP pemohon\nFotokopi Kartu Keluarga (KK)\nSurat Keterangan Domisili dari desa/kelurahan",
            ],
            [
                'nama_kategori' => 'Bantuan Pendidikan',
                'deskripsi' => 'Bantuan biaya pendidikan dan perlengkapan sekolah.',
                'persyaratan' => "Fotokopi KTP orang tua/wali\nFotokopi Kartu Keluarga (KK)\nSurat Keterangan Sekolah/kampus aktif\nRincian kebutuhan biaya pendidikan",
            ],
            [
                'nama_kategori' => 'Bantuan Kesehatan',
                'deskripsi' => 'Bantuan biaya pengobatan dan pelayanan kesehatan.',
                'persyaratan' => "Fotokopi KTP pemohon\nFotokopi Kartu Keluarga (KK)\nSurat Keterangan dokter/fasilitas kesehatan\nRincian biaya pengobatan",
            ],
            [
                'nama_kategori' => 'Bantuan UMKM',
                'deskripsi' => 'Bantuan modal dan pengembangan usaha masyarakat.',
                'persyaratan' => "Fotokopi KTP pemohon\nFotokopi Kartu Keluarga (KK)\nSurat Keterangan Usaha\nFoto tempat usaha",
            ],
            [
                'nama_kategori' => 'Bantuan Rumah Tidak Layak Huni',
                'deskripsi' => 'Bantuan perbaikan rumah masyarakat kurang mampu.',
                'persyaratan' => "Fotokopi KTP pemohon\nFotokopi Kartu Keluarga (KK)\nFoto kondisi rumah (depan, dalam, atap)\nBukti kepemilikan atau surat keterangan tanah",
            ],
            [
                'nama_kategori' => 'Bantuan Lansia',
                'deskripsi' => 'Bantuan kebutuhan hidup bagi lanjut usia.',
                'persyaratan' => "Fotokopi KTP lansia\nFotokopi Kartu Keluarga (KK)\nSurat Keterangan Domisili",
            ],
            [
                'nama_kategori' => 'Bantuan Penyandang Disabilitas',
                'deskripsi' => 'Bantuan fasilitas dan kebutuhan penyandang disabilitas.',
                'persyaratan' => "Fotokopi KTP pemohon\nFotokopi Kartu Keluarga (KK)\nSurat keterangan disabilitas dari dokter/instansi terkait\nFoto pemohon",
            ],
            [
                'nama_kategori' => 'Bantuan Korban Bencana',
                'deskripsi' => 'Bantuan bagi masyarakat terdampak bencana.',
                'persyaratan' => "Fotokopi KTP pemohon\nFotokopi Kartu Keluarga (KK)\nSurat keterangan terdampak bencana dari desa/kelurahan\nFoto kerusakan akibat bencana",
            ],
            [
                'nama_kategori' => 'Bantuan Pertanian',
                'deskripsi' => 'Bantuan bibit, pupuk, dan alat pertanian.',
                'persyaratan' => "Fotokopi KTP pemohon\nFotokopi Kartu Keluarga (KK)\nSurat keterangan anggota kelompok tani\nBukti luas lahan garapan",
            ],
            [
                'nama_kategori' => 'Bantuan Peternakan',
                'deskripsi' => 'Bantuan ternak dan perlengkapan peternakan.',
                'persyaratan' => "Fotokopi KTP pemohon\nFotokopi Kartu Keluarga (KK)\nSurat keterangan usaha peternakan\nFoto kandang/ternak",
            ],
            [
                'nama_kategori' => 'Bantuan Perikanan',
                'deskripsi' => 'Bantuan alat dan kebutuhan usaha perikanan.',
                'persyaratan' => "Fotokopi KTP pemohon\nFotokopi Kartu Keluarga (KK)\nSurat keterangan usaha perikanan\nFoto alat/usaha perikanan",
            ],
            [
                'nama_kategori' => 'Bantuan Infrastruktur Lingkungan',
                'deskripsi' => 'Pengajuan perbaikan jalan, drainase, dan fasilitas umum.',
                'persyaratan' => "Fotokopi KTP pemohon\nSurat pengantar dari kepala lingkungan/desa\nFoto kondisi lokasi yang diajukan",
            ],
            [
                'nama_kategori' => 'Bantuan Administrasi Umum',
                'deskripsi' => 'Pelayanan administrasi dan surat keterangan masyarakat.',
                'persyaratan' => "Fotokopi KTP pemohon\nFotokopi Kartu Keluarga (KK)\nDokumen pendukung sesuai keperluan",
            ],
        ];

        foreach ($data as $item) {
            KategoriPengajuan::updateOrCreate(
                ['nama_kategori' => $item['nama_kategori']],
                array_merge($item, ['status' => true])
            );
        }
    }
}
