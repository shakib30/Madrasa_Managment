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
        Schema::table('students', function (Blueprint $table) {
            $table->string('student_signature')->nullable();
            $table->string('guardian_signature')->nullable();
            $table->string('birth_certificate')->nullable();
        });

        Schema::table('online_admissions', function (Blueprint $table) {
            $table->string('student_signature')->nullable();
            $table->string('guardian_signature')->nullable();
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
            $table->dropColumn(['student_signature', 'guardian_signature', 'birth_certificate']);
        });

        Schema::table('online_admissions', function (Blueprint $table) {
            $table->dropColumn(['student_signature', 'guardian_signature']);
        });
    }
};
