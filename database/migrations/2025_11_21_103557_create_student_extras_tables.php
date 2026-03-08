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
    public function up()
    {
        // ১. হোস্টেল মেম্বারশিপ টেবিল
        Schema::create('hostel_members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->onDelete('cascade');
            $table->string('building_name');
            $table->string('room_number');
            $table->string('seat_number')->nullable();
            $table->date('join_date');
            $table->date('leave_date')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // ২. হিফজ ট্র্যাকিং টেবিল (Study Tracking)
        Schema::create('hifz_progresses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->onDelete('cascade');
            $table->date('date');
            $table->integer('para_number')->nullable();
            $table->string('page_number')->nullable(); // পৃষ্ঠা নম্বর
            $table->string('sabaq')->nullable(); // সবক (নতুন পড়া)
            $table->string('sabaq_para')->nullable(); // সবক পারা (পিছনের পড়া)
            $table->string('amukhuta')->nullable(); // আমুখতা (রিভিশন)
            $table->text('teacher_comment')->nullable();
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
        Schema::dropIfExists('student_extras_tables');
    }
};
