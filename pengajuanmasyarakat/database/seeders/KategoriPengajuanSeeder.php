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
                'persyaratan' => 'KTP, KK, dan surat keterangan tidak mampu.',
            ],
            [
                'nama_kategori' => 'Bantuan Sembako',
                'deskripsi' => 'Bantuan kebutuhan pokok masyarakat.',
                'persyaratan' => 'KTP, KK, dan surat keterangan domisili.',
            ],
            [
                'nama_kategori' => 'Bantuan Pendidikan',
                'deskripsi' => 'Bantuan biaya pendidikan dan perlengkapan sekolah.',
                'persyaratan' => 'KTP orang tua, KK, dan surat keterangan sekolah.',
            ],
            [
                'nama_kategori' => 'Bantuan Kesehatan',
                'deskripsi' => 'Bantuan biaya pengobatan dan pelayanan kesehatan.',
                'persyaratan' => 'KTP, KK, dan surat keterangan kesehatan.',
            ],
            [
                'nama_kategori' => 'Bantuan UMKM',
                'deskripsi' => 'Bantuan modal dan pengembangan usaha masyarakat.',
                'persyaratan' => 'KTP, KK, dan surat keterangan usaha.',
            ],
            [
                'nama_kategori' => 'Bantuan Rumah Tidak Layak Huni',
                'deskripsi' => 'Bantuan perbaikan rumah masyarakat kurang mampu.',
                'persyaratan' => 'KTP, KK, dan foto kondisi rumah.',
            ],
            [
                'nama_kategori' => 'Bantuan Lansia',
                'deskripsi' => 'Bantuan kebutuhan hidup bagi lanjut usia.',
                'persyaratan' => 'KTP, KK, dan surat keterangan domisili.',
            ],
            [
                'nama_kategori' => 'Bantuan Penyandang Disabilitas',
                'deskripsi' => 'Bantuan fasilitas dan kebutuhan penyandang disabilitas.',
                'persyaratan' => 'KTP, KK, dan dokumen pendukung.',
            ],
            [
                'nama_kategori' => 'Bantuan Korban Bencana',
                'deskripsi' => 'Bantuan bagi masyarakat terdampak bencana.',
                'persyaratan' => 'KTP, KK, dan bukti terdampak bencana.',
            ],
            [
                'nama_kategori' => 'Bantuan Pertanian',
                'deskripsi' => 'Bantuan bibit, pupuk, dan alat pertanian.',
                'persyaratan' => 'KTP, KK, dan surat keterangan kelompok tani.',
            ],
            [
                'nama_kategori' => 'Bantuan Peternakan',
                'deskripsi' => 'Bantuan ternak dan perlengkapan peternakan.',
                'persyaratan' => 'KTP, KK, dan keterangan usaha peternakan.',
            ],
            [
                'nama_kategori' => 'Bantuan Perikanan',
                'deskripsi' => 'Bantuan alat dan kebutuhan usaha perikanan.',
                'persyaratan' => 'KTP, KK, dan keterangan usaha perikanan.',
            ],
            [
                'nama_kategori' => 'Bantuan Infrastruktur Lingkungan',
                'deskripsi' => 'Pengajuan perbaikan jalan, drainase, dan fasilitas umum.',
                'persyaratan' => 'Identitas pemohon dan surat pengantar lingkungan.',
            ],
            [
                'nama_kategori' => 'Bantuan Administrasi Umum',
                'deskripsi' => 'Pelayanan administrasi dan surat keterangan masyarakat.',
                'persyaratan' => 'KTP, KK, dan dokumen pendukung sesuai keperluan.',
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
