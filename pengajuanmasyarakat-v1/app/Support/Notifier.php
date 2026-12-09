<?php

namespace App\Support;

use App\Models\Pengajuan;
use Illuminate\Support\Facades\DB;
use Throwable;

/**
 * Pembuat notifikasi terpusat.
 * Semua method dibungkus try/catch: kegagalan notifikasi tidak boleh
 * membuat proses utama (kirim pengajuan, upload, ubah status) ikut error.
 */
class Notifier
{
    public static function kirim(int $userId, string $judul, string $pesan, ?string $link = null): void
    {
        try {
            DB::table('notifikasis')->insert([
                'user_id'      => $userId,
                'judul'        => mb_substr($judul, 0, 150),
                'pesan'        => $pesan,
                'link'         => $link,
                'sudah_dibaca' => false,
                'created_at'   => now(),
                'updated_at'   => now(),
            ]);
        } catch (Throwable $e) {
            report($e);
        }
    }

    /** Kirim ke semua user aktif dengan role tertentu. */
    public static function keRole(array|string $roles, string $judul, string $pesan, array $linkPerRole = []): void
    {
        try {
            $roles = (array) $roles;

            $users = DB::table('users')
                ->whereIn('role', $roles)
                ->where('status', 'aktif')
                ->get(['id', 'role']);

            foreach ($users as $u) {
                self::kirim($u->id, $judul, $pesan, $linkPerRole[$u->role] ?? null);
            }
        } catch (Throwable $e) {
            report($e);
        }
    }

    /** Beritahu pemilik pengajuan bahwa statusnya berubah. */
    public static function statusBerubah(Pengajuan $pengajuan, ?string $statusLama, string $statusBaru, ?string $catatan = null): void
    {
        $userId = optional($pengajuan->masyarakat)->user_id;

        if (!$userId) {
            return;
        }

        $pesan = 'Status pengajuan ' . $pengajuan->nomor_pengajuan
            . ' (' . $pengajuan->judul_pengajuan . ') berubah dari '
            . Pengajuan::labelStatus($statusLama) . ' menjadi '
            . Pengajuan::labelStatus($statusBaru) . '.';

        if ($catatan) {
            $pesan .= ' Catatan petugas: ' . $catatan;
        }

        self::kirim(
            $userId,
            'Status pengajuan: ' . Pengajuan::labelStatus($statusBaru),
            $pesan,
            route('masyarakat.pengajuan.index', [], false)
        );
    }
}
