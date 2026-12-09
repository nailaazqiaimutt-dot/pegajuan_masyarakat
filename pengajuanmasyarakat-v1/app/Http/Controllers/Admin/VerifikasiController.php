<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\VerifikasiPengajuan;

class VerifikasiController extends Controller
{
    public function index()
    {
        // Mengambil seluruh data verifikasi dari database
        $verifikasi = VerifikasiPengajuan::latest()->get();

        // Menghitung jumlah data
        $totalVerifikasi = $verifikasi->count();

        // Mengirim data ke halaman Blade
        return view('admin.verifikasi.index', compact(
            'verifikasi',
            'totalVerifikasi'
        ));
    }

    public function detail($id)
    {
        $data = VerifikasiPengajuan::findOrFail($id);

        return view('admin.verifikasi.detail', compact('data'));
    }
}
