<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Menambah kolom pada dokumen_pengajuans untuk fitur upload dokumen.
 * Migration lama TIDAK diubah, jadi aman dijalankan pada database yang sudah ada:
 *   php artisan migrate
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('dokumen_pengajuans', function (Blueprint $table) {
            if (!Schema::hasColumn('dokumen_pengajuans', 'jenis_dokumen')) {
                $table->string('jenis_dokumen', 100)->nullable()->after('nama_dokumen');
            }
            if (!Schema::hasColumn('dokumen_pengajuans', 'nama_file')) {
                $table->string('nama_file')->nullable()->after('jenis_dokumen');
            }
            if (!Schema::hasColumn('dokumen_pengajuans', 'keterangan')) {
                $table->text('keterangan')->nullable()->after('ukuran_file');
            }
        });
    }

    public function down(): void
    {
        Schema::table('dokumen_pengajuans', function (Blueprint $table) {
            foreach (['jenis_dokumen', 'nama_file', 'keterangan'] as $kolom) {
                if (Schema::hasColumn('dokumen_pengajuans', $kolom)) {
                    $table->dropColumn($kolom);
                }
            }
        });
    }
};
