<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PengajuanController extends Controller
{
    public function index()
    {
        $pengajuan = DB::table('pengajuans')
            ->latest()
            ->get();

        return view('petugas.pengajuan.index', compact('pengajuan'));
    }

    public function detail($id)
    {
        $pengajuan = DB::table('pengajuans')
            ->where('id', $id)
            ->first();

        if (!$pengajuan) {
            abort(404, 'Data pengajuan tidak ditemukan.');
        }

        return view('petugas.pengajuan.detail', compact('pengajuan'));
    }

    public function proses(Request $request, $id)
    {
        $pengajuan = DB::table('pengajuans')
            ->where('id', $id)
            ->first();

        if (!$pengajuan) {
            abort(404, 'Data pengajuan tidak ditemukan.');
        }

        return back()->with(
            'success',
            'Data pengajuan berhasil ditemukan.'
        );
    }
}
