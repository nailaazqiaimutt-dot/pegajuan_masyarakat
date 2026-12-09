<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengajuan;
use Illuminate\Http\Request;

class PengajuanController extends Controller
{
    /**
     * Menampilkan daftar seluruh pengajuan masyarakat.
     */
    public function index()
    {
        $pengajuans = Pengajuan::with([
            'masyarakat.user',
            'kategoriPengajuan',
        ])
        ->latest()
        ->paginate(10);

        return view('admin.pengajuan.index', compact('pengajuans'));
    }

    /**
     * Menampilkan detail pengajuan.
     */
    public function show($id)
    {
        $pengajuan = Pengajuan::with([
            'masyarakat.user',
            'kategoriPengajuan',
        ])->findOrFail($id);

        return view('admin.pengajuan.show', compact('pengajuan'));
    }
}
