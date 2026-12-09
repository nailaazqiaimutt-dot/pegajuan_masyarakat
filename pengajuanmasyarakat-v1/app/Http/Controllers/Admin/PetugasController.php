<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class PetugasController extends Controller
{
    public function index()
    {
        return view('admin.petugas.index');
    }
}
