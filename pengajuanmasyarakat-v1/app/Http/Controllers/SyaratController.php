<?php

namespace App\Http\Controllers;

use App\Models\KategoriPengajuan;
use Illuminate\Support\Str;

/**
 * Halaman publik "Syarat Pengajuan Bantuan".
 * Data diambil dari kategori_pengajuans (kolom persyaratan) sehingga
 * otomatis ikut berubah ketika admin mengubah kategori.
 */
class SyaratController extends Controller
{
    public function index()
    {
        $kategori = KategoriPengajuan::aktif()
            ->orderBy('nama_kategori')
            ->get()
            ->map(function ($k) {
                $k->daftar_syarat = self::pecahSyarat($k->persyaratan);
                $k->ikon = self::ikon($k->nama_kategori);
                return $k;
            });

        return view('syarat.index', compact('kategori'));
    }

    /** Ubah teks persyaratan (per baris, atau dipisah koma) menjadi daftar. */
    public static function pecahSyarat(?string $teks): array
    {
        $teks = trim((string) $teks);

        if ($teks === '') {
            return [];
        }

        // Jika admin menulis per baris, hormati baris. Jika tidak, pecah per koma / titik koma.
        $bagian = preg_match('/[\r\n]/', $teks)
            ? preg_split('/[\r\n;]+/', $teks)
            : preg_split('/[,;]+/', $teks);

        $hasil = [];

        foreach ($bagian as $item) {
            $item = trim($item);
            $item = preg_replace('/^(?:[-•*·]+|\d+[.)])\s*/u', '', $item);
            $item = preg_replace('/^(?:dan|serta)\s+/iu', '', $item);
            $item = rtrim($item, " .");

            if ($item !== '') {
                $hasil[] = Str::ucfirst($item);
            }
        }

        return $hasil;
    }

    private static function ikon(string $nama): string
    {
        $nama = Str::lower($nama);

        return match (true) {
            Str::contains($nama, 'pendidikan')               => '🎓',
            Str::contains($nama, 'kesehatan')                => '🩺',
            Str::contains($nama, ['umkm', 'usaha'])          => '🏪',
            Str::contains($nama, 'rumah')                    => '🏠',
            Str::contains($nama, 'lansia')                   => '👵',
            Str::contains($nama, 'disabilitas')              => '♿',
            Str::contains($nama, 'bencana')                  => '🌊',
            Str::contains($nama, 'pertanian')                => '🌾',
            Str::contains($nama, 'peternakan')               => '🐄',
            Str::contains($nama, 'perikanan')                => '🐟',
            Str::contains($nama, 'infrastruktur')            => '🛣️',
            Str::contains($nama, 'sembako')                  => '🛒',
            Str::contains($nama, 'administrasi')             => '🗂️',
            default                                          => '🤝',
        };
    }
}
