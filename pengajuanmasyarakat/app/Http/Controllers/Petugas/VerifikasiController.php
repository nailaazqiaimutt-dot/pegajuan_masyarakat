<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VerifikasiController extends Controller
{
    public function index()
    {
        $pengajuan = DB::table('pengajuans')
            ->latest()
            ->get();

        return view('petugas.verifikasi.index', compact('pengajuan'));
    }

    public function detail($id)
    {
        $pengajuan = DB::table('pengajuans')
            ->where('id', $id)
            ->first();

        if (!$pengajuan) {
            abort(404, 'Data pengajuan tidak ditemukan.');
        }

        return view('petugas.verifikasi.detail', compact('pengajuan'));
    }
}
