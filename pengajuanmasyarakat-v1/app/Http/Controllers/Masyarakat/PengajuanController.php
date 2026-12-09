<?php

namespace App\Http\Controllers\Masyarakat;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Support\Notifier;

class PengajuanController extends Controller
{
    private function masyarakat()
    {
        return DB::table('masyarakats')
            ->where('user_id', Auth::id())
            ->first();
    }

    public function index()
    {
        $masyarakat = $this->masyarakat();

        if (!$masyarakat) {
            return redirect()
                ->route('masyarakat.profil.index')
                ->with('error', 'Data masyarakat belum tersedia. Hubungi administrator.');
        }

        $pengajuan = DB::table('pengajuans')
            ->join(
                'kategori_pengajuans',
                'pengajuans.kategori_pengajuan_id',
                '=',
                'kategori_pengajuans.id'
            )
            ->where('pengajuans.masyarakat_id', $masyarakat->id)
            ->select(
                'pengajuans.*',
                'kategori_pengajuans.nama_kategori'
            )
            ->orderByDesc('pengajuans.created_at')
            ->get();

        return view('masyarakat.pengajuan.index', compact(
            'pengajuan',
            'masyarakat'
        ));
    }

    public function create()
    {
        $masyarakat = $this->masyarakat();

        if (!$masyarakat) {
            return redirect()
                ->route('masyarakat.profil.index')
                ->with('error', 'Data masyarakat belum tersedia. Hubungi administrator.');
        }

        $kategori = DB::table('kategori_pengajuans')
            ->where('status', true)
            ->orderBy('nama_kategori')
            ->get();

        return view('masyarakat.pengajuan.create', compact(
            'kategori',
            'masyarakat'
        ));
    }

    public function store(Request $request)
    {
        $masyarakat = $this->masyarakat();

        if (!$masyarakat) {
            return redirect()
                ->route('masyarakat.profil.index')
                ->with('error', 'Data masyarakat belum tersedia. Hubungi administrator.');
        }

        $validated = $request->validate([
            'kategori_pengajuan_id' => [
                'required',
                'integer',
                'exists:kategori_pengajuans,id'
            ],
            'judul_pengajuan' => [
                'required',
                'string',
                'max:255'
            ],
            'isi_pengajuan' => [
                'required',
                'string',
                'min:10'
            ],
        ], [
            'kategori_pengajuan_id.required' => 'Silakan pilih kategori pengajuan.',
            'kategori_pengajuan_id.exists' => 'Kategori pengajuan tidak ditemukan.',
            'judul_pengajuan.required' => 'Judul pengajuan wajib diisi.',
            'isi_pengajuan.required' => 'Isi pengajuan wajib diisi.',
            'isi_pengajuan.min' => 'Isi pengajuan minimal 10 karakter.',
        ]);

        $kategoriAktif = DB::table('kategori_pengajuans')
            ->where('id', $validated['kategori_pengajuan_id'])
            ->where('status', true)
            ->exists();

        if (!$kategoriAktif) {
            return back()
                ->withInput()
                ->withErrors([
                    'kategori_pengajuan_id' => 'Kategori tersebut sedang tidak aktif.'
                ]);
        }

        $nomorPengajuan = 'PGN-' . now()->format('Ymd') . '-' .
            Str::upper(Str::random(6));

        DB::table('pengajuans')->insert([
            'nomor_pengajuan' => $nomorPengajuan,
            'masyarakat_id' => $masyarakat->id,
            'kategori_pengajuan_id' => $validated['kategori_pengajuan_id'],
            'petugas_id' => null,
            'judul_pengajuan' => $validated['judul_pengajuan'],
            'isi_pengajuan' => $validated['isi_pengajuan'],
            'tanggal_pengajuan' => now()->toDateString(),
            'status' => 'menunggu',
            'catatan' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Notifikasi untuk admin & petugas
        Notifier::keRole(
            ['admin', 'petugas'],
            'Pengajuan baru masuk',
            Auth::user()->name . ' mengirim pengajuan "' . $validated['judul_pengajuan']
                . '" dengan nomor ' . $nomorPengajuan . '.',
            [
                'admin'   => route('admin.pengajuan.index', [], false),
                'petugas' => route('petugas.pengajuan.index', [], false),
            ]
        );

        // Notifikasi konfirmasi untuk pemohon
        Notifier::kirim(
            Auth::id(),
            'Pengajuan berhasil dikirim',
            'Pengajuan ' . $nomorPengajuan . ' sudah diterima dan berstatus Menunggu. '
                . 'Jangan lupa unggah dokumen persyaratan.',
            route('masyarakat.dokumen.upload', [], false)
        );

        return redirect()
            ->route('masyarakat.pengajuan.index')
            ->with('success', 'Pengajuan berhasil dikirim. Nomor pengajuan: ' . $nomorPengajuan . '. Silakan unggah dokumen persyaratan di menu Dokumen.');
    }
}
