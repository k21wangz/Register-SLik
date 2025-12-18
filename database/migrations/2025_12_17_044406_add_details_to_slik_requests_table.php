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
        Schema::table('slik_requests', function (Blueprint $table) {
            $table->string('jenis_permohonan')->default('Konvensional'); // Konvensional, Karisma, Calon Karyawan, Audit Internal
            $table->string('nik_pemohon')->nullable();
            $table->string('status_pernikahan')->nullable(); // Menikah, Belum Menikah, Janda/Duda
            $table->string('nama_pasangan')->nullable();
            $table->string('nik_pasangan')->nullable();
            $table->string('tempat_lahir')->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->text('alamat')->nullable();
            
            // Credit Details
            $table->decimal('plafond', 15, 2)->nullable();
            $table->integer('jangka_waktu')->nullable(); // Bulan
            $table->string('tujuan_pinjaman')->nullable();
            $table->json('agunan')->nullable(); // Checkbox values
            $table->string('kategori_kredit')->nullable(); // Baru, Mengulang Lunas, Top Up, 3R
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('slik_requests', function (Blueprint $table) {
            //
        });
    }
};
