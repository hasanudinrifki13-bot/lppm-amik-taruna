<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Buat tabel anggaran_lppm (diinput Wadir II) dan
     * anggaran_rincian_lppm (diisi LPPM, rincian alokasi + realisasi).
     *
     * Alur status anggaran_lppm:
     *   draft → rincian_disusun → diverifikasi → disahkan
     */
    public function up(): void
    {
        // Tabel utama anggaran tahunan (diinput Wadir II)
        Schema::create('anggaran_lppm', function (Blueprint $table) {
            $table->id();
            $table->year('tahun')->unique()->comment('Tahun anggaran, unik 1 per tahun');
            $table->bigInteger('total_anggaran')->comment('Total dana PT untuk LPPM (dalam Rupiah)');
            $table->text('catatan')->nullable()->comment('Catatan Wadir II');
            $table->enum('status', [
                'draft',            // Wadir II sudah input, LPPM belum buat rincian
                'rincian_disusun',  // LPPM sudah buat rincian, siap cross-check Wadir II
                'diverifikasi',     // Wadir II sudah cross-check, siap diteruskan ke Direktur
                'disahkan',         // Direktur sudah sahkan
            ])->default('draft');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete()
                  ->comment('Wadir II yang menginput');
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete()
                  ->comment('Wadir II yang memverifikasi');
            $table->timestamp('verified_at')->nullable();
            $table->foreignId('ratified_by')->nullable()->constrained('users')->nullOnDelete()
                  ->comment('Direktur yang mengesahkan');
            $table->timestamp('ratified_at')->nullable();
            $table->timestamps();
        });

        // Tabel rincian alokasi per kategori (diisi LPPM)
        Schema::create('anggaran_rincian_lppm', function (Blueprint $table) {
            $table->id();
            $table->foreignId('anggaran_lppm_id')->constrained('anggaran_lppm')->cascadeOnDelete();
            $table->string('nama_rincian')->comment('Misal: Penelitian, Pengabdian, SINTA, Cek Plagiasi, dll');
            $table->bigInteger('jumlah_alokasi')->default(0)->comment('Dana yang dialokasikan');
            $table->bigInteger('jumlah_terpakai')->default(0)->comment('Realisasi/pemakaian, bisa diupdate manual LPPM');
            $table->text('keterangan')->nullable();
            $table->integer('urutan')->default(0)->comment('Urutan tampil di dashboard');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('anggaran_rincian_lppm');
        Schema::dropIfExists('anggaran_lppm');
    }
};
