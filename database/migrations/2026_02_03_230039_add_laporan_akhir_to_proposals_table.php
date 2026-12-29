<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('proposals', function (Blueprint $table) {
            $table->string('file_laporan_akhir')->nullable();
            $table->enum('status_laporan', ['belum_unggah', 'diproses', 'disetujui', 'revisi'])->default('belum_unggah');
            $table->text('catatan_laporan')->nullable(); // Untuk revisi dari LPPM
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('proposals', function (Blueprint $table) {
            //
        });
    }
};
