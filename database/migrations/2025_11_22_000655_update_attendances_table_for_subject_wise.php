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
        // ১. ফরেন কি চেক বন্ধ করা (যাতে এরর না দেয়)
        Schema::disableForeignKeyConstraints();

        try {
            Schema::table('attendances', function (Blueprint $table) {
                
                // ২. সাবজেক্ট আইডি যোগ করা (যদি না থাকে)
                if (!Schema::hasColumn('attendances', 'subject_id')) {
                    $table->foreignId('subject_id')->nullable()->after('section_id')->constrained('subjects')->onDelete('cascade');
                }

                // ৩. আগের ইউনিক ইনডেক্স ড্রপ করা
                // আমরা সরাসরি ইনডেক্সের নাম বলে দিচ্ছি
                try {
                    $table->dropUnique('attendances_student_id_attendance_date_unique');
                } catch (\Exception $e) {
                    // ইনডেক্স না পেলে সমস্যা নেই, ইগনোর করবে
                }

                // ৪. নতুন ইউনিক রুল সেট করা
                try {
                    $table->unique(['student_id', 'attendance_date', 'subject_id'], 'att_unique_subject');
                } catch (\Exception $e) {
                    // ইনডেক্স আগে থেকেই থাকলে ইগনোর করবে
                }
            });
        } catch (\Exception $e) {
            // অন্য কোনো সমস্যা হলে দেখাবে
            echo "Migration Warning: " . $e->getMessage();
        }

        // ৫. ফরেন কি চেক আবার চালু করা
        Schema::enableForeignKeyConstraints();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
};
