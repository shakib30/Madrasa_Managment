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
        Schema::create('promotion_logs', function (Blueprint $table) {
            $table->id();
            $table->string('batch_id'); // একই সময়ে প্রমোশন পাওয়া ছাত্রদের গ্রুপিং করার জন্য
            $table->foreignId('student_id')->constrained()->onDelete('cascade');
            
            // আগের তথ্য (যাতে Undo করা যায়)
            $table->foreignId('previous_class_id')->constrained('academic_classes');
            $table->foreignId('previous_section_id')->constrained('sections');
            $table->string('previous_session_year');
            
            // নতুন তথ্য (শুধু দেখার জন্য)
            $table->foreignId('new_class_id')->constrained('academic_classes');
            $table->foreignId('new_section_id')->constrained('sections');
            $table->string('new_session_year');
            
            $table->foreignId('promoted_by')->constrained('users'); // কে প্রমোশন দিয়েছে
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
        Schema::dropIfExists('promotion_logs');
    }
};
