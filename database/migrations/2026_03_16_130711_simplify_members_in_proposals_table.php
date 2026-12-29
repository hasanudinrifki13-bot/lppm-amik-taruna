<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('proposals', function (Blueprint $table) {
            // Menghapus kolom lama yang kaku
            $table->dropColumn([
                'anggota_1_nama', 'anggota_1_nidn', 'anggota_1_prodi',
                'anggota_2_nama', 'anggota_2_nidn', 'anggota_2_prodi'
            ]);

            // Menambah satu kolom JSON untuk semua data anggota (unlimited)
            $table->json('detail_anggota')->nullable()->after('dana_usulan');
        });
    }

    public function down()
    {
        Schema::table('proposals', function (Blueprint $table) {
            $table->string('anggota_1_nama')->nullable();
            $table->string('anggota_1_nidn')->nullable();
            $table->string('anggota_1_prodi')->nullable();
            $table->string('anggota_2_nama')->nullable();
            $table->string('anggota_2_nidn')->nullable();
            $table->string('anggota_2_prodi')->nullable();
            $table->dropColumn('detail_anggota');
        });
    }
};
