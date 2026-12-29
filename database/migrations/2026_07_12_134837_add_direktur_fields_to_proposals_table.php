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
            // Catatan dari Direktur saat pengesahan pendanaan
            if (!Schema::hasColumn('proposals', 'catatan_direktur')) {
                $table->text('catatan_direktur')->nullable()->after('catatan_keuangan');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('proposals', function (Blueprint $table) {
            $table->dropColumn('catatan_direktur');
        });
    }
};
