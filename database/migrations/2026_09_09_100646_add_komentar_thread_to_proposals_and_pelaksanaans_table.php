<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tambah kolom komentar_thread (JSON) ke tabel proposals dan pelaksanaans.
     * Kolom ini menyimpan array thread percakapan komentar antar role
     * (LPPM, Wadir II, Direktur) sehingga histori tidak tertimpa.
     */
    public function up(): void
    {
        Schema::table('proposals', function (Blueprint $table) {
            $table->json('komentar_thread')->nullable()->after('catatan_laporan')
                  ->comment('Thread percakapan komentar antar role, format JSON array');
        });

        Schema::table('pelaksanaans', function (Blueprint $table) {
            $table->json('komentar_thread')->nullable()->after('komentar_lppm')
                  ->comment('Thread komentar berbalas LPPM-Dosen per logbook entry');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('proposals', function (Blueprint $table) {
            $table->dropColumn('komentar_thread');
        });

        Schema::table('pelaksanaans', function (Blueprint $table) {
            $table->dropColumn('komentar_thread');
        });
    }
};
