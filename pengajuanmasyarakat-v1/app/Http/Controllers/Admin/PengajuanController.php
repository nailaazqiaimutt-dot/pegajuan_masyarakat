<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengajuan;
use App\Support\Notifier;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PengajuanController extends Controller
{
    /**
     * Menampilkan daftar pengajuan.
     */
    public function index()
    {
        $pengajuans = Pengajuan::with([
            'masyarakat.user',
            'kategori',
        ])
        ->latest()
        ->paginate(10);

        return view('admin.pengajuan.index', compact('pengajuans'));
    }

    /**
     * Menampilkan detail pengajuan.
     */
    public function detail($id)
    {
        $pengajuan = Pengajuan::with([
            'masyarakat.user',
            'kategori',
            'petugas',
            'dokumen',
        ])->findOrFail($id);

        return view('admin.pengajuan.show', compact('pengajuan'));
    }

    /**
     * Alias untuk route show.
     */
    public function show($id)
    {
        return $this->detail($id);
    }

    /**
     * Halaman ubah status pengajuan.
     */
    public function edit($id)
    {
        $pengajuan = Pengajuan::with([
            'masyarakat.user',
            'kategori',
        ])->findOrFail($id);

        return view('admin.pengajuan.edit', compact('pengajuan'));
    }

    /**
     * Simpan perubahan status. Pemohon otomatis mendapat notifikasi.
     */
    public function update(Request $request, $id)
    {
        $pengajuan = Pengajuan::with('masyarakat')->findOrFail($id);

        $validated = $request->validate([
            'status'  => ['required', Rule::in(array_keys(Pengajuan::STATUS_LABEL))],
            'catatan' => ['nullable', 'string', 'max:2000'],
        ], [
            'status.required' => 'Status pengajuan wajib dipilih.',
            'status.in'       => 'Status pengajuan tidak valid.',
        ]);

        $statusLama   = $pengajuan->status;
        $catatanLama  = $pengajuan->catatan;
        $catatanBaru  = $validated['catatan'] ?? null;

        $pengajuan->status  = $validated['status'];
        $pengajuan->catatan = $catatanBaru;
        $pengajuan->save();

        if ($statusLama !== $validated['status'] || $catatanLama !== $catatanBaru) {
            Notifier::statusBerubah($pengajuan, $statusLama, $validated['status'], $catatanBaru);
        }

        return redirect()
            ->route('admin.pengajuan.edit', $pengajuan->id)
            ->with('success', 'Status pengajuan berhasil diperbarui dan notifikasi dikirim ke pemohon.');
    }
}
