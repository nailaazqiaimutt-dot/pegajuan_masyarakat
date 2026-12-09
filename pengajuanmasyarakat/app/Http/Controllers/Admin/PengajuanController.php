<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengajuan;
use Illuminate\Http\Request;

class PengajuanController extends Controller
{
    /**
     * Menampilkan daftar pengajuan.
     */
    public function index()
    {
        $pengajuans = Pengajuan::with([
            'masyarakat.user',
            'kategori',
        ])
        ->latest()
        ->paginate(10);

        return view('admin.pengajuan.index', compact('pengajuans'));
    }

    /**
     * Menampilkan detail pengajuan.
     */
    public function detail($id)
    {
        $pengajuan = Pengajuan::with([
            'masyarakat.user',
            'kategori',
            'petugas',
            'dokumen',
        ])->findOrFail($id);

        return view('admin.pengajuan.show', compact('pengajuan'));
    }

    /**
     * Alias untuk route show.
     */
    public function show($id)
    {
        return $this->detail($id);
    }
}
