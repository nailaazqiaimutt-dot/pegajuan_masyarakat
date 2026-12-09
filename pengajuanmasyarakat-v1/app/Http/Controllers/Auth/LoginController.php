<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    // Menampilkan halaman login
    public function showLogin()
    {
        return view('auth.login');
    }

    // Memproses login
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        // Hanya akun aktif yang boleh login
        $credentials['status'] = 'aktif';

        if (Auth::attempt($credentials)) {

            $request->session()->regenerate();

            $role = Auth::user()->role;

            // Arahkan berdasarkan role
            if ($role === 'admin') {
                return redirect()->route('admin.dashboard');
            }

            if ($role === 'petugas') {
                return redirect()->route('petugas.dashboard');
            }

            if ($role === 'masyarakat') {
                return redirect()->route('masyarakat.dashboard');
            }

            // Jika role tidak dikenali
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
                ->with('error', 'Role akun tidak dikenali.');
        }

        return back()
            ->withInput($request->only('username'))
            ->with('error', 'Username atau password salah, atau akun tidak aktif.');
    }
}
