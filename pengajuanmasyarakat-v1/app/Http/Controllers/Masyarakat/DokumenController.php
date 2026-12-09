<?php

namespace App\Http\Controllers\Masyarakat;

use App\Http\Controllers\Controller;
use App\Models\DokumenPengajuan;
use App\Support\DokumenFile;
use App\Support\Notifier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DokumenController extends Controller
{
    private function masyarakat()
    {
        return DB::table('masyarakats')
            ->where('user_id', Auth::id())
            ->first();
    }

    private function belumAdaData()
    {
        return redirect()
            ->route('masyarakat.profil.index')
            ->with('error', 'Data masyarakat belum tersedia. Hubungi administrator.');
    }

    /** Ambil dokumen milik masyarakat yang sedang login (404 jika bukan miliknya). */
    private function dokumenMilik($id, $masyarakat): DokumenPengajuan
    {
        return DokumenPengajuan::query()
            ->whereKey($id)
            ->whereHas('pengajuan', function ($q) use ($masyarakat) {
                $q->where('masyarakat_id', $masyarakat->id);
            })
            ->with('pengajuan')
            ->firstOrFail();
    }

    // ==================================================
    // DAFTAR DOKUMEN
    // ==================================================
    public function index(Request $request)
    {
        $user = Auth::user();
        $masyarakat = $this->masyarakat();

        if (!$masyarakat) {
            return $this->belumAdaData();
        }

        $query = DB::table('dokumen_pengajuans')
            ->join('pengajuans', 'dokumen_pengajuans.pengajuan_id', '=', 'pengajuans.id')
            ->where('pengajuans.masyarakat_id', $masyarakat->id)
            ->select(
                'dokumen_pengajuans.*',
                'pengajuans.nomor_pengajuan',
                'pengajuans.judul_pengajuan',
                'pengajuans.status as status_pengajuan'
            );

        if ($request->filled('pengajuan_id')) {
            $query->where('dokumen_pengajuans.pengajuan_id', (int) $request->pengajuan_id);
        }

        if ($request->filled('q')) {
            $kata = '%' . $request->q . '%';
            $query->where(function ($w) use ($kata) {
                $w->where('dokumen_pengajuans.nama_dokumen', 'like', $kata)
                  ->orWhere('dokumen_pengajuans.jenis_dokumen', 'like', $kata)
                  ->orWhere('dokumen_pengajuans.nama_file', 'like', $kata)
                  ->orWhere('pengajuans.nomor_pengajuan', 'like', $kata);
            });
        }

        $dokumen = $query
            ->orderByDesc('dokumen_pengajuans.id')
            ->paginate(10)
            ->withQueryString();

        $pengajuanSaya = DB::table('pengajuans')
            ->where('masyarakat_id', $masyarakat->id)
            ->orderByDesc('id')
            ->get(['id', 'nomor_pengajuan', 'judul_pengajuan']);

        return view('masyarakat.dokumen.index', compact('user', 'dokumen', 'pengajuanSaya'));
    }

    // ==================================================
    // FORM UPLOAD
    // ==================================================
    public function upload(Request $request)
    {
        $masyarakat = $this->masyarakat();

        if (!$masyarakat) {
            return $this->belumAdaData();
        }

        $pengajuan = DB::table('pengajuans')
            ->where('masyarakat_id', $masyarakat->id)
            ->whereIn('status', DokumenFile::STATUS_BOLEH_UPLOAD)
            ->orderByDesc('id')
            ->get(['id', 'nomor_pengajuan', 'judul_pengajuan', 'status']);

        $jenisDokumen = DokumenFile::JENIS;
        $terpilih = (int) $request->query('pengajuan_id', 0);

        return view('masyarakat.dokumen.upload', compact('pengajuan', 'jenisDokumen', 'terpilih'));
    }

    // ==================================================
    // SIMPAN DOKUMEN
    // ==================================================
    public function store(Request $request)
    {
        $masyarakat = $this->masyarakat();

        if (!$masyarakat) {
            return $this->belumAdaData();
        }

        $validated = $request->validate([
            'pengajuan_id'  => ['required', 'integer'],
            'jenis_dokumen' => ['required', 'string', 'in:' . implode(',', DokumenFile::JENIS)],
            'nama_dokumen'  => ['nullable', 'string', 'max:150'],
            'keterangan'    => ['nullable', 'string', 'max:500'],
            'file'          => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:2048'],
        ], [
            'pengajuan_id.required'  => 'Silakan pilih pengajuan.',
            'jenis_dokumen.required' => 'Silakan pilih jenis dokumen.',
            'jenis_dokumen.in'       => 'Jenis dokumen tidak valid.',
            'file.required'          => 'Silakan pilih file yang akan diunggah.',
            'file.file'              => 'Berkas tidak valid.',
            'file.uploaded'          => 'File gagal diunggah. Pastikan ukuran file maksimal 2 MB.',
            'file.mimes'             => 'Format file harus PDF, JPG, JPEG, atau PNG.',
            'file.max'               => 'Ukuran file maksimal 2 MB.',
        ]);

        // Pengajuan harus milik user ini
        $pengajuan = DB::table('pengajuans')
            ->where('id', $validated['pengajuan_id'])
            ->where('masyarakat_id', $masyarakat->id)
            ->first();

        if (!$pengajuan) {
            return back()->withInput()->withErrors([
                'pengajuan_id' => 'Pengajuan tidak ditemukan.',
            ]);
        }

        if (!in_array($pengajuan->status, DokumenFile::STATUS_BOLEH_UPLOAD, true)) {
            return back()->withInput()->withErrors([
                'pengajuan_id' => 'Dokumen tidak dapat ditambahkan pada pengajuan yang sudah '
                    . str_replace('_', ' ', $pengajuan->status) . '.',
            ]);
        }

        $file = $request->file('file');
        $ekstensi = strtolower($file->getClientOriginalExtension() ?: $file->extension());
        $namaAsli = Str::limit(basename($file->getClientOriginalName()), 200, '');
        $namaSimpan = now()->format('YmdHis') . '_' . Str::lower(Str::random(10)) . '.' . $ekstensi;

        $tipe = $file->getMimeType();
        $ukuran = $file->getSize();

        $path = $file->storeAs(
            'dokumen/' . $masyarakat->id,
            $namaSimpan,
            DokumenFile::DISK
        );

        if (!$path) {
            return back()->withInput()->withErrors([
                'file' => 'File gagal disimpan. Silakan coba lagi.',
            ]);
        }

        DokumenPengajuan::create([
            'pengajuan_id'  => $pengajuan->id,
            'nama_dokumen'  => ($validated['nama_dokumen'] ?? null) ?: $validated['jenis_dokumen'],
            'jenis_dokumen' => $validated['jenis_dokumen'],
            'nama_file'     => $namaAsli,
            'file_path'     => $path,
            'tipe_file'     => $tipe,
            'ukuran_file'   => $ukuran,
            'keterangan'    => $validated['keterangan'] ?? null,
        ]);

        // Beritahu admin & petugas
        Notifier::keRole(
            ['admin', 'petugas'],
            'Dokumen baru diunggah',
            Auth::user()->name . ' mengunggah dokumen "' . $validated['jenis_dokumen']
                . '" untuk pengajuan ' . $pengajuan->nomor_pengajuan . '.',
            [
                'admin'   => route('admin.dokumen.index', [], false),
                'petugas' => route('petugas.dokumen.index', [], false),
            ]
        );

        return redirect()
            ->route('masyarakat.dokumen.index')
            ->with('success', 'Dokumen berhasil diunggah.');
    }

    // ==================================================
    // LIHAT / UNDUH / HAPUS
    // ==================================================
    public function lihat($id)
    {
        $masyarakat = $this->masyarakat();
        abort_if(!$masyarakat, 404);

        return DokumenFile::kirim($this->dokumenMilik($id, $masyarakat));
    }

    public function unduh($id)
    {
        $masyarakat = $this->masyarakat();
        abort_if(!$masyarakat, 404);

        return DokumenFile::kirim($this->dokumenMilik($id, $masyarakat), true);
    }

    public function destroy($id)
    {
        $masyarakat = $this->masyarakat();

        if (!$masyarakat) {
            return $this->belumAdaData();
        }

        $dokumen = $this->dokumenMilik($id, $masyarakat);

        if (!in_array($dokumen->pengajuan->status, DokumenFile::STATUS_BOLEH_HAPUS, true)) {
            return redirect()
                ->route('masyarakat.dokumen.index')
                ->with('error', 'Dokumen tidak dapat dihapus karena pengajuan sudah diproses.');
        }

        if ($dokumen->file_path) {
            Storage::disk(DokumenFile::DISK)->delete($dokumen->file_path);
        }

        $dokumen->delete();

        return redirect()
            ->route('masyarakat.dokumen.index')
            ->with('success', 'Dokumen berhasil dihapus.');
    }
}
