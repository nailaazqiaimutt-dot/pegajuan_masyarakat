<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class PetugasMiddleware
{
    /**
     * Memeriksa hak akses pengguna sebagai petugas.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Periksa apakah pengguna sudah login
        if (!Auth::check()) {
            return redirect()->route('login')
                ->with('error', 'Silakan login terlebih dahulu.');
        }

        // Ambil data pengguna yang sedang login
        $user = Auth::user();

        // Periksa apakah role pengguna adalah petugas
        if ($user->role !== 'petugas') {

            // Tolak akses jika bukan petugas
            abort(403, 'Maaf, Anda tidak memiliki akses ke halaman Petugas.');
        }

        // Periksa status akun
        if ($user->status !== 'aktif') {

            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
                ->with('error', 'Akun Anda tidak aktif. Silakan hubungi administrator.');
        }

        // Jika semua pemeriksaan berhasil, lanjutkan ke halaman tujuan
        return $next($request);
    }
}