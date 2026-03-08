<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('scholarships', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // e.g., "মেধা বৃত্তি", "অভাবী বৃত্তি"
            $table->decimal('discount_percent', 5, 2)->default(0);
            $table->decimal('discount_amount', 10, 2)->default(0);
            $table->text('criteria')->nullable();
            $table->boolean('status')->default(true);
            $table->timestamps();
        });

        // Student scholarship assignment
        Schema::table('students', function (Blueprint $table) {
            $table->foreignId('scholarship_id')->nullable()->constrained('scholarships')->nullOnDelete();
        });
    }
    public function down()
    {
        Schema::table('students', function (Blueprint $table) {
            $table->dropForeign(['scholarship_id']);
            $table->dropColumn('scholarship_id');
        });
        Schema::dropIfExists('scholarships');
    }
};
