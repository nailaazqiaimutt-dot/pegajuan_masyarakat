<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Masyarakat;
use App\Models\User;
use App\Models\Pengajuan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class MasyarakatController extends Controller
{
    /**
     * Menampilkan seluruh data masyarakat.
     */
    public function index()
    {
        $masyarakat = Masyarakat::with('user')
            ->latest()
            ->paginate(10);

        return view('admin.masyarakat.index', compact('masyarakat'));
    }

    /**
     * Menampilkan halaman tambah masyarakat.
     */
    public function create()
    {
        return view('admin.masyarakat.create');
    }

    /**
     * Menyimpan data masyarakat.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username',
            'password' => 'required|string|min:8',
            'no_hp' => 'nullable|string|max:20',

            'nik' => 'required|string|size:16|unique:masyarakats,nik',
            'tempat_lahir' => 'nullable|string|max:255',
            'tanggal_lahir' => 'nullable|date',
            'jenis_kelamin' => 'nullable|in:L,P',
            'pekerjaan' => 'nullable|string|max:255',
            'alamat_lengkap' => 'nullable|string',
            'desa_kelurahan' => 'nullable|string|max:255',
            'kecamatan' => 'nullable|string|max:255',
            'kabupaten' => 'nullable|string|max:255',
        ]);

        DB::transaction(function () use ($validated) {

            $user = User::create([
                'name' => $validated['name'],
                'username' => $validated['username'],
                'password' => Hash::make($validated['password']),
                'role' => 'masyarakat',
                'no_hp' => $validated['no_hp'] ?? null,
                'alamat' => $validated['alamat_lengkap'] ?? null,
                'status' => 'aktif',
            ]);

            Masyarakat::create([
                'user_id' => $user->id,
                'nik' => $validated['nik'],
                'tempat_lahir' => $validated['tempat_lahir'] ?? null,
                'tanggal_lahir' => $validated['tanggal_lahir'] ?? null,
                'jenis_kelamin' => $validated['jenis_kelamin'] ?? null,
                'pekerjaan' => $validated['pekerjaan'] ?? null,
                'alamat_lengkap' => $validated['alamat_lengkap'] ?? null,
                'desa_kelurahan' => $validated['desa_kelurahan'] ?? null,
                'kecamatan' => $validated['kecamatan'] ?? null,
                'kabupaten' => $validated['kabupaten'] ?? null,
            ]);
        });

        return redirect()
            ->route('admin.masyarakat.index')
            ->with('success', 'Data masyarakat berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail masyarakat.
     */
    public function detail($id)
    {
        $masyarakat = Masyarakat::with('user')
            ->findOrFail($id);

        return view('admin.masyarakat.detail', compact('masyarakat'));
    }

    /**
     * Alternatif method show.
     */
    public function show($id)
    {
        return $this->detail($id);
    }

    /**
     * Menampilkan halaman edit masyarakat.
     */
    public function edit($id)
    {
        $masyarakat = Masyarakat::with('user')
            ->findOrFail($id);

        return view('admin.masyarakat.edit', compact('masyarakat'));
    }

    /**
     * Memperbarui data masyarakat.
     */
    public function update(Request $request, $id)
    {
        $masyarakat = Masyarakat::with('user')
            ->findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',

            'username' => [
                'required',
                'string',
                'max:255',
                Rule::unique('users', 'username')
                    ->ignore($masyarakat->user_id),
            ],

            'password' => 'nullable|string|min:8',
            'no_hp' => 'nullable|string|max:20',

            'nik' => [
                'required',
                'string',
                'size:16',
                Rule::unique('masyarakats', 'nik')
                    ->ignore($masyarakat->id),
            ],

            'tempat_lahir' => 'nullable|string|max:255',
            'tanggal_lahir' => 'nullable|date',
            'jenis_kelamin' => 'nullable|in:L,P',
            'pekerjaan' => 'nullable|string|max:255',
            'alamat_lengkap' => 'nullable|string',
            'desa_kelurahan' => 'nullable|string|max:255',
            'kecamatan' => 'nullable|string|max:255',
            'kabupaten' => 'nullable|string|max:255',
        ]);

        DB::transaction(function () use ($validated, $masyarakat) {

            if ($masyarakat->user) {
                $userData = [
                    'name' => $validated['name'],
                    'username' => $validated['username'],
                    'no_hp' => $validated['no_hp'] ?? null,
                    'alamat' => $validated['alamat_lengkap'] ?? null,
                ];

                if (!empty($validated['password'])) {
                    $userData['password'] = Hash::make(
                        $validated['password']
                    );
                }

                $masyarakat->user->update($userData);
            }

            $masyarakat->update([
                'nik' => $validated['nik'],
                'tempat_lahir' => $validated['tempat_lahir'] ?? null,
                'tanggal_lahir' => $validated['tanggal_lahir'] ?? null,
                'jenis_kelamin' => $validated['jenis_kelamin'] ?? null,
                'pekerjaan' => $validated['pekerjaan'] ?? null,
                'alamat_lengkap' => $validated['alamat_lengkap'] ?? null,
                'desa_kelurahan' => $validated['desa_kelurahan'] ?? null,
                'kecamatan' => $validated['kecamatan'] ?? null,
                'kabupaten' => $validated['kabupaten'] ?? null,
            ]);
        });

        return redirect()
            ->route('admin.masyarakat.index')
            ->with('success', 'Data masyarakat berhasil diperbarui.');
    }

    /**
     * Menghapus data masyarakat.
     */
    public function destroy($id)
    {
        $masyarakat = Masyarakat::with('user')
            ->findOrFail($id);

        // Periksa apakah masyarakat masih memiliki pengajuan.
        $memilikiPengajuan = Pengajuan::where(
            'masyarakat_id',
            $masyarakat->id
        )->exists();

        if ($memilikiPengajuan) {
            return redirect()
                ->route('admin.masyarakat.index')
                ->with(
                    'error',
                    'Data masyarakat tidak dapat dihapus karena masih memiliki riwayat pengajuan.'
                );
        }

        DB::transaction(function () use ($masyarakat) {

            if ($masyarakat->user) {
                $masyarakat->user->delete();
            } else {
                $masyarakat->delete();
            }
        });

        return redirect()
            ->route('admin.masyarakat.index')
            ->with('success', 'Data masyarakat berhasil dihapus.');
    }
}
