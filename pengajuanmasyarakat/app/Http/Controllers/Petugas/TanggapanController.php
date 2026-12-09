<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TanggapanController extends Controller
{
    public function index()
    {
        $tanggapan = DB::table('tanggapans')
            ->latest()
            ->get();

        return view('petugas.tanggapan.index', compact('tanggapan'));
    }

    public function create()
    {
        $pengajuan = DB::table('pengajuans')->latest()->get();

        return view('petugas.tanggapan.create', compact('pengajuan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_pengajuan' => 'required',
            'isi_tanggapan' => 'required|string',
        ]);

        DB::table('tanggapans')->insert([
            'id_pengajuan' => $request->id_pengajuan,
            'isi_tanggapan' => $request->isi_tanggapan,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()
            ->route('petugas.tanggapan.index')
            ->with('success', 'Tanggapan berhasil disimpan.');
    }
}
