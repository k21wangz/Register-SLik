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
        Schema::create('slik_requests', function (Blueprint $table) {
            $table->id();
            $table->string('register_number')->unique();
            $table->string('applicant_name');
            $table->date('request_date');
            $table->string('ao_name');
            $table->string('branch_code');
            $table->string('merged_file_path')->nullable();
            $table->foreignId('user_id')->constrained();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('slik_requests');
    }
};
