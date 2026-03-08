<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('online_admissions', function (Blueprint $table) {
            $table->string('exam_roll')->nullable()->after('tracking_no');
            $table->integer('exam_marks')->nullable()->after('exam_roll');
            $table->string('exam_status')->default('pending')->after('exam_marks'); // pending, passed, failed
            $table->timestamp('admit_card_generated_at')->nullable()->after('exam_status');
            $table->boolean('is_admitted')->default(false)->after('status');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('online_admissions', function (Blueprint $table) {
            $table->dropColumn(['exam_roll', 'exam_marks', 'exam_status', 'admit_card_generated_at', 'is_admitted']);
        });
    }
};
