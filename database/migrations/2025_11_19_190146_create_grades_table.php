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
        Schema::create('grades', function (Blueprint $table) {
            $table->id();
            $table->string('grade_name'); // e.g., A+, A, F
            $table->string('grade_point'); // e.g., 5.00, 4.00, 0.00
            $table->integer('mark_from'); // Starting mark for this grade (e.g., 80)
            $table->integer('mark_to');   // Ending mark for this grade (e.g., 100)
            $table->text('comment')->nullable(); // e.g., Outstanding, Good, Fail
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
        Schema::dropIfExists('grades');
    }
};
