<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('academic_calendars', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->enum('type', ['holiday', 'exam', 'event', 'meeting', 'other'])->default('event');
            $table->string('color', 7)->default('#4361ee');
            $table->boolean('is_holiday')->default(false);
            $table->timestamps();
        });
    }
    public function down()
    {
        Schema::dropIfExists('academic_calendars');
    }
};
