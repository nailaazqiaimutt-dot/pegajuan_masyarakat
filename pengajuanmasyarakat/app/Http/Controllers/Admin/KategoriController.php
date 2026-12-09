<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KategoriPengajuan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KategoriController extends Controller
{
    public function index(Request $request)
    {
        $query = KategoriPengajuan::query();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where('nama_kategori', 'like', "%{$search}%");
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $kategori = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $totalKategori = KategoriPengajuan::count();
        $kategoriAktif = KategoriPengajuan::where('status', 1)->count();
        $kategoriNonaktif = KategoriPengajuan::where('status', 0)->count();

        return view('admin.kategori.index', compact(
            'kategori',
            'totalKategori',
            'kategoriAktif',
            'kategoriNonaktif'
        ));
    }

    public function create()
    {
        return view('admin.kategori.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_kategori' => [
                'required',
                'string',
                'max:100',
                'unique:kategori_pengajuans,nama_kategori',
            ],
            'deskripsi' => [
                'required',
                'string',
            ],
            'persyaratan' => [
                'required',
                'string',
            ],
            'status' => [
                'required',
                'boolean',
            ],
        ], [
            'nama_kategori.required' => 'Nama kategori wajib diisi.',
            'nama_kategori.unique' => 'Nama kategori sudah tersedia.',
            'nama_kategori.max' => 'Nama kategori maksimal 100 karakter.',
            'deskripsi.required' => 'Deskripsi wajib diisi.',
            'persyaratan.required' => 'Persyaratan wajib diisi.',
            'status.required' => 'Status wajib dipilih.',
        ]);

        KategoriPengajuan::create($validated);

        return redirect()
            ->route('admin.kategori.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit(KategoriPengajuan $kategori)
    {
        return view('admin.kategori.edit', compact('kategori'));
    }

    public function update(Request $request, KategoriPengajuan $kategori)
    {
        $validated = $request->validate([
            'nama_kategori' => [
                'required',
                'string',
                'max:100',
                Rule::unique('kategori_pengajuans', 'nama_kategori')
                    ->ignore($kategori->id),
            ],
            'deskripsi' => [
                'required',
                'string',
            ],
            'persyaratan' => [
                'required',
                'string',
            ],
            'status' => [
                'required',
                'boolean',
            ],
        ]);

        $kategori->update($validated);

        return redirect()
            ->route('admin.kategori.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(KategoriPengajuan $kategori)
    {
        if ($kategori->pengajuans()->exists()) {
            return back()->with(
                'error',
                'Kategori tidak dapat dihapus karena sudah digunakan dalam pengajuan.'
            );
        }

        $kategori->delete();

        return redirect()
            ->route('admin.kategori.index')
            ->with('success', 'Kategori berhasil dihapus.');
    }
}
