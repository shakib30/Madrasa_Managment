<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Drop old global unique index if present.
        try {
            Schema::table('students', function (Blueprint $table) {
                $table->dropUnique('students_roll_no_unique');
            });
        } catch (\Throwable $e) {
            // Ignore if index does not exist.
        }

        // Add scoped unique index: class + section + session + roll.
        try {
            Schema::table('students', function (Blueprint $table) {
                $table->unique(
                    ['academic_class_id', 'section_id', 'session_year', 'roll_no'],
                    'students_class_section_session_roll_unique'
                );
            });
        } catch (\Throwable $e) {
            // Ignore if already exists.
        }
    }

    public function down(): void
    {
        try {
            Schema::table('students', function (Blueprint $table) {
                $table->dropUnique('students_class_section_session_roll_unique');
            });
        } catch (\Throwable $e) {
            // Ignore if index does not exist.
        }

        try {
            Schema::table('students', function (Blueprint $table) {
                $table->unique('roll_no', 'students_roll_no_unique');
            });
        } catch (\Throwable $e) {
            // Ignore if cannot be restored due to existing data.
        }
    }
};
