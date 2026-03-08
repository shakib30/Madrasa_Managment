<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('staff_applications', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('phone');
            $table->string('email')->nullable();
            $table->string('designation')->nullable(); // Desired position
            $table->string('photo')->nullable();
            $table->string('resume')->nullable(); // CV
            $table->longText('custom_values')->nullable(); // JSON data for dynamic fields
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->string('tracking_no')->unique()->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('staff_applications');
    }
};
