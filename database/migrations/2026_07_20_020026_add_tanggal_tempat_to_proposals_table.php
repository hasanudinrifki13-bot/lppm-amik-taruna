<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('proposals', function (Blueprint $table) {
            $table->string('tanggal_pelaksanaan_tugas')->nullable()->after('nomor_surat_tugas');
            $table->string('tempat_pelaksanaan_tugas')->nullable()->after('tanggal_pelaksanaan_tugas');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('proposals', function (Blueprint $table) {
            $table->dropColumn(['tanggal_pelaksanaan_tugas', 'tempat_pelaksanaan_tugas']);
        });
    }
};
