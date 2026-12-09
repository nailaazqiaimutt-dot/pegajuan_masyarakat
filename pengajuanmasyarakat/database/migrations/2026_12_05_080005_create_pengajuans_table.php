<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengajuans', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_pengajuan', 30)->unique();

            $table->foreignId('masyarakat_id')
                  ->constrained('masyarakats')
                  ->restrictOnDelete();

            $table->foreignId('kategori_pengajuan_id')
                  ->constrained('kategori_pengajuans')
                  ->restrictOnDelete();

            $table->foreignId('petugas_id')
                  ->nullable()
                  ->constrained('petugas')
                  ->nullOnDelete();

            $table->string('judul_pengajuan');
            $table->text('isi_pengajuan');
            $table->date('tanggal_pengajuan');

            $table->enum('status', [
                'menunggu',
                'diproses',
                'perlu_perbaikan',
                'disetujui',
                'ditolak',
                'selesai'
            ])->default('menunggu');

            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengajuans');
    }
};