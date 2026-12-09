<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Masyarakat;
use Illuminate\Http\Request;

class MasyarakatController extends Controller
{
    public function index()
    {
        $masyarakats = Masyarakat::with('user')
            ->latest()
            ->paginate(10);

        $totalMasyarakat = Masyarakat::count();

        return view('admin.masyarakat.index', compact(
            'masyarakats',
            'totalMasyarakat'
        ));
    }
}
