<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\DokumenPengajuan;
use App\Support\DokumenFile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Daftar dokumen untuk admin dan petugas (dipakai bersama oleh kedua role).
 * Route: admin.dokumen.* dan petugas.dokumen.*
 */
class DokumenController extends Controller
{
    public function index(Request $request)
    {
        $query = DB::table('dokumen_pengajuans')
            ->join('pengajuans', 'dokumen_pengajuans.pengajuan_id', '=', 'pengajuans.id')
            ->join('masyarakats', 'pengajuans.masyarakat_id', '=', 'masyarakats.id')
            ->join('users', 'masyarakats.user_id', '=', 'users.id')
            ->select(
                'dokumen_pengajuans.*',
                'pengajuans.nomor_pengajuan',
                'pengajuans.judul_pengajuan',
                'pengajuans.status as status_pengajuan',
                'users.name as nama_pemohon'
            );

        if ($request->filled('q')) {
            $kata = '%' . $request->q . '%';
            $query->where(function ($w) use ($kata) {
                $w->where('dokumen_pengajuans.nama_dokumen', 'like', $kata)
                  ->orWhere('dokumen_pengajuans.jenis_dokumen', 'like', $kata)
                  ->orWhere('dokumen_pengajuans.nama_file', 'like', $kata)
                  ->orWhere('pengajuans.nomor_pengajuan', 'like', $kata)
                  ->orWhere('users.name', 'like', $kata);
            });
        }

        if ($request->filled('jenis')) {
            $query->where('dokumen_pengajuans.jenis_dokumen', $request->jenis);
        }

        $dokumen = $query
            ->orderByDesc('dokumen_pengajuans.id')
            ->paginate(15)
            ->withQueryString();

        $total = DB::table('dokumen_pengajuans')->count();
        $jenisDokumen = DokumenFile::JENIS;

        return view('staff.dokumen.index', compact('dokumen', 'total', 'jenisDokumen'));
    }

    public function lihat($id)
    {
        return DokumenFile::kirim(DokumenPengajuan::findOrFail($id));
    }

    public function unduh($id)
    {
        return DokumenFile::kirim(DokumenPengajuan::findOrFail($id), true);
    }
}
