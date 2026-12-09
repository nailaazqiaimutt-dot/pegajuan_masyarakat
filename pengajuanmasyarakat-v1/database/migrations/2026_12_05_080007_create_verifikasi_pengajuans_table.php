<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('verifikasi_pengajuans', function (Blueprint $table) {
            $table->id();

            $table->foreignId('pengajuan_id')
                  ->constrained('pengajuans')
                  ->cascadeOnDelete();

            $table->foreignId('user_id')
                  ->constrained('users')
                  ->restrictOnDelete();

            $table->enum('hasil', [
                'diterima',
                'ditolak',
                'perlu_perbaikan'
            ]);

            $table->text('catatan')->nullable();
            $table->timestamp('tanggal_verifikasi')->useCurrent();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('verifikasi_pengajuans');
    }
};