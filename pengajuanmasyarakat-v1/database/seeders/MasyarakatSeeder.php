<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class MasyarakatSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('users')->updateOrInsert(
            ['username' => 'masyarakat'],
            [
                'name' => 'Masyarakat',
                'password' => Hash::make('masyarakat123'),
                'role' => 'masyarakat',
                'no_hp' => '081234567890',
                'alamat' => 'Alamat Masyarakat',
                'status' => 'aktif',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        $user = DB::table('users')
            ->where('username', 'masyarakat')
            ->first();

        DB::table('masyarakats')->updateOrInsert(
            ['user_id' => $user->id],
            [
                'nik' => '1234567890123456',
                'tempat_lahir' => 'Langsa',
                'tanggal_lahir' => '2000-01-01',
                'jenis_kelamin' => 'L',
                'pekerjaan' => 'Pelajar',
                'alamat_lengkap' => 'Alamat Masyarakat',
                'desa_kelurahan' => 'Gampong Jawa',
                'kecamatan' => 'Langsa Kota',
                'kabupaten' => 'Kota Langsa',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
    }
}
