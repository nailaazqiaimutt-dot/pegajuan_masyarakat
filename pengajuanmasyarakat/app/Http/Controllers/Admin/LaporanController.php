<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengajuan;

class LaporanController extends Controller
{
    public function index()
    {
        $pengajuan = Pengajuan::query()->get();

        $totalPengajuan = $pengajuan->count();

        return view('admin.laporan.index', compact(
            'pengajuan',
            'totalPengajuan'
        ));
    }

    public function cetak()
    {
        $pengajuan = Pengajuan::query()->get();

        $totalPengajuan = $pengajuan->count();

        return view('admin.laporan.index', compact(
            'pengajuan',
            'totalPengajuan'
        ))->with('modeCetak', true);
    }
}
