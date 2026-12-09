<?php

namespace App\Http\Controllers;

use App\Models\Notifikasi;
use Illuminate\Support\Facades\Auth;

class NotifikasiController extends Controller
{
    /** Daftar notifikasi milik user yang sedang login. */
    public function index()
    {
        $notifikasi = Notifikasi::where('user_id', Auth::id())
            ->latest()
            ->paginate(15);

        $belumDibaca = Notifikasi::where('user_id', Auth::id())
            ->belumDibaca()
            ->count();

        return view('notifikasi.index', compact('notifikasi', 'belumDibaca'));
    }

    /** Tandai satu notifikasi sudah dibaca lalu buka halaman tujuannya. */
    public function buka($id)
    {
        $notif = Notifikasi::where('user_id', Auth::id())->findOrFail($id);

        if (!$notif->sudah_dibaca) {
            $notif->update(['sudah_dibaca' => true]);
        }

        $link = (string) $notif->link;

        // Hanya izinkan link internal (diawali satu "/").
        if ($link !== '' && str_starts_with($link, '/') && !str_starts_with($link, '//')) {
            return redirect($link);
        }

        return redirect()->route('notifikasi.index');
    }

    public function bacaSemua()
    {
        Notifikasi::where('user_id', Auth::id())
            ->belumDibaca()
            ->update(['sudah_dibaca' => true]);

        return redirect()
            ->route('notifikasi.index')
            ->with('success', 'Semua notifikasi ditandai sudah dibaca.');
    }
}
