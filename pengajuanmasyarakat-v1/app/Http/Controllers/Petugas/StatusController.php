<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class StatusController extends Controller
{
    public function index()
    {
        $pengajuan = DB::table('pengajuans')
            ->latest()
            ->get();

        return view('petugas.status.index', compact('pengajuan'));
    }
}
