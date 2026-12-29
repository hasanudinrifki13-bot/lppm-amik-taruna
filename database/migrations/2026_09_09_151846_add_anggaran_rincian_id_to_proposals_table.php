<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('proposals', function (Blueprint $table) {
            // Sumber alokasi anggaran LPPM yang dipilih saat LPPM menyetujui proposal dana PT
            $table->unsignedBigInteger('anggaran_rincian_id')->nullable()->after('status_keuangan');
            $table->foreign('anggaran_rincian_id')->references('id')->on('anggaran_rincian_lppm')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('proposals', function (Blueprint $table) {
            $table->dropForeign(['anggaran_rincian_id']);
            $table->dropColumn('anggaran_rincian_id');
        });
    }
};

