<?php

namespace App\Http\Controllers\Masyarakat;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DokumenController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $dokumen = DB::table('dokumen_pengajuans')
            ->latest()
            ->get();

        return view('masyarakat.dokumen.index', compact(
            'user',
            'dokumen'
        ));
    }
}
