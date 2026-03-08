<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('daily_activities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->date('date');
            $table->enum('type', ['tilawat', 'namaz', 'adab', 'other']);
            $table->string('detail')->nullable(); // e.g., "সূরা বাকারা ১-১০ আয়াত"
            $table->enum('rating', ['excellent', 'good', 'average', 'poor'])->default('good');
            $table->text('teacher_comment')->nullable();
            $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }
    public function down()
    {
        Schema::dropIfExists('daily_activities');
    }
};
