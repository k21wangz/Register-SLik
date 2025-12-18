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
        Schema::create('dukcapil_checks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('slik_request_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained(); // Checker
            $table->string('status'); // Valid, Invalid
            $table->text('notes')->nullable();
            $table->string('proof_file_path')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dukcapil_checks');
    }
};
