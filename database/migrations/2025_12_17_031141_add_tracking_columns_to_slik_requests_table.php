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
            $table->string('status')->default('New'); // New, Dukcapil Valid, Dukcapil Invalid, SLIK Done
            $table->string('dukcapil_status')->nullable(); // Valid, Invalid
            $table->string('dukcapil_note')->nullable();
            $table->string('dukcapil_diff_file_path')->nullable();
            $table->foreignId('dukcapil_checked_by')->nullable()->constrained('users');
            $table->timestamp('dukcapil_checked_at')->nullable();

            $table->string('slik_result_file_path')->nullable();
            $table->foreignId('slik_checked_by')->nullable()->constrained('users');
            $table->timestamp('slik_checked_at')->nullable();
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
