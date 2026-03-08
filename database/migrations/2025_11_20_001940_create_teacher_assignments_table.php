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
    public function up(): void
    {
        Schema::create('teacher_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('teacher_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('academic_class_id')->constrained('academic_classes')->onDelete('cascade');
            $table->foreignId('section_id')->constrained('sections')->onDelete('cascade');
            
            // Add the subject_id column directly here
            $table->foreignId('subject_id')->nullable()->constrained('subjects')->onDelete('cascade');
            
            $table->timestamps();

            // Create the final unique constraint with a short name
            $table->unique(
                ['teacher_id', 'academic_class_id', 'section_id', 'subject_id'], 
                'teacher_assignment_unique' // A very short and clear name
            );
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('teacher_assignments');
    }
};
