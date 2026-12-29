<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('anggaran_lppm', function (Blueprint $table) {
            $table->boolean('is_active')->default(true)->after('catatan');
        });
    }

    public function down(): void
    {
        Schema::table('anggaran_lppm', function (Blueprint $table) {
            $table->dropColumn('is_active');
        });
    }
};

