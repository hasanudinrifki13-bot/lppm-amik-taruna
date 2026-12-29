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
        Schema::table('proposals', function (Blueprint $blueprint) {
            // Menambahkan kolom dana detail setelah kolom dana_usulan yang lama
            // Menggunakan bigint untuk antisipasi nominal besar
            $blueprint->bigInteger('dana_mandiri')->default(0)->after('dana_usulan');
            $blueprint->bigInteger('dana_hibah')->default(0)->after('dana_mandiri');
            $blueprint->bigInteger('dana_pt')->default(0)->after('dana_hibah');

            // Mengubah tipe dana_usulan menjadi bigint agar konsisten (opsional)
            $blueprint->bigInteger('dana_usulan')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('proposals', function (Blueprint $blueprint) {
            $blueprint->dropColumn(['dana_mandiri', 'dana_hibah', 'dana_pt']);
        });
    }
};
