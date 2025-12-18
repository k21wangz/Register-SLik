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
            $table->string('file_ktp')->nullable();
            $table->string('file_ktp_pasangan')->nullable();
            $table->string('file_kk')->nullable();
            $table->string('file_buku_nikah')->nullable();
            $table->string('file_surat_bersedia')->nullable();
            $table->text('file_supporting_docs')->nullable(); // JSON encoded for multiple files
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
