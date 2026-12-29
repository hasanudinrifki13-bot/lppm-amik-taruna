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
            $table->string('anggota_1_nama')->nullable();
            $table->string('anggota_1_nidn')->nullable();
            $table->string('anggota_1_prodi')->nullable();
            $table->string('anggota_2_nama')->nullable();
            $table->string('anggota_2_nidn')->nullable();
            $table->string('anggota_2_prodi')->nullable();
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
