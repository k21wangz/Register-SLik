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
            $table->string('file_npwp')->nullable()->after('file_surat_bersedia');
            $table->string('file_ktp')->nullable()->change();
            $table->string('file_surat_bersedia')->nullable()->change();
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
