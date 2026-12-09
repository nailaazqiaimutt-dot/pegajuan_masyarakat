<?php

namespace App\Http\Controllers\Masyarakat;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class RiwayatController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $riwayat = DB::table('riwayat_pengajuans')
            ->get();

        return view('masyarakat.riwayat.index', compact(
            'user',
            'riwayat'
        ));
    }
}
