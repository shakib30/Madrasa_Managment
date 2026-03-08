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
        Schema::table('fee_setups', function (Blueprint $table) {
            // ১. ক্যাটাগরি কলাম যোগ করা
            if (!Schema::hasColumn('fee_setups', 'student_category')) {
                $table->string('student_category')->default('all')->after('fee_category_id');
            }

            // MySQL-এ ফরেন কির কারণে অনেক সময় ইনডেক্স ড্রপ করা যায় না।
            // তাই আগে ফরেন কি ড্রপ করে, তারপর ইনডেক্স ড্রপ করে আবার ফরেন কি অ্যাড করতে হয়।
            $table->dropForeign(['academic_class_id']);
            $table->dropForeign(['fee_category_id']);

            // ২. পুরোনো ইনডেক্সটি ড্রপ করা
            $table->dropUnique('fee_setups_academic_class_id_fee_category_id_unique');

            // ৩. নতুন ইনডেক্স দেওয়া
            $table->unique(['academic_class_id', 'fee_category_id', 'student_category'], 'fee_setup_unique');

            // ৪. ফরেন কিগুলো আবার যুক্ত করা
            $table->foreign('academic_class_id')->references('id')->on('academic_classes')->onDelete('cascade');
            $table->foreign('fee_category_id')->references('id')->on('fee_categories')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('fee_setups', function (Blueprint $table) {
            //
        });
    }
};
