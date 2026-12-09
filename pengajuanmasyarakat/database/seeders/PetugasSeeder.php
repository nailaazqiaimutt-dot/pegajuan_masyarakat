<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class PetugasSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('users')->updateOrInsert(
            ['username' => 'petugas'],
            [
                'name' => 'Petugas',
                'password' => Hash::make('petugas123'),
                'role' => 'petugas',
                'no_hp' => '081234567890',
                'alamat' => 'Kantor Pelayanan',
                'status' => 'aktif',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        $user = DB::table('users')
            ->where('username', 'petugas')
            ->first();

        DB::table('petugas')->updateOrInsert(
            ['user_id' => $user->id],
            [
                'nip' => '199001012026001',
                'jabatan' => 'Petugas Pelayanan',
                'bagian' => 'Pelayanan Masyarakat',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
    }
}
