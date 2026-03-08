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
        Schema::table('students', function (Blueprint $table) {
            // We will add new ID columns first.
            // We make them nullable to avoid issues with existing data.
            $table->foreignId('academic_class_id')->nullable()->after('roll_no')->constrained('academic_classes');
            $table->foreignId('section_id')->nullable()->after('academic_class_id')->constrained('sections');
            
            // You can choose to drop the old text-based columns later if you want
            // For now, we will keep them to avoid breaking existing code
            // $table->dropColumn(['class_name', 'section']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('students', function (Blueprint $table) {
            //
        });
    }
};
