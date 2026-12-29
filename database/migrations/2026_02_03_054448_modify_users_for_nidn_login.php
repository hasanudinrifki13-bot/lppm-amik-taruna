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
    Schema::table('users', function (Blueprint $table) {
        $table->string('nidn')->nullable()->unique()->after('id');
        $table->string('jabatan')->nullable()->after('name');
        $table->string('no_hp')->nullable()->after('jabatan');
        // Email buat opsional jika ingin fokus ke NIDN
        $table->string('email')->nullable()->change();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
