<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
// database/migrations/..._create_sections_table.php
    public function up(): void
    {
        Schema::create('sections', function (Blueprint $table) {
            $table->id();
            // This links the section to a class
            $table->foreignId('academic_class_id')->constrained('academic_classes')->onDelete('cascade');
            $table->string('name'); // Section Name (e.g., A, B, Gulshan)
            $table->boolean('status')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('sections');
    }
};
