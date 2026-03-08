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
        // ১. হোস্টেল/বিল্ডিং টেবিল
        Schema::create('hostels', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // যেমন: উসমান (রা:) ভবন
            $table->string('type')->default('Boys'); // Boys/Girls
            $table->text('address')->nullable();
            $table->timestamps();
        });

        // ২. রুম টেবিল (সিট ক্যাপাসিটি সহ)
        Schema::create('hostel_rooms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('hostel_id')->constrained('hostels')->onDelete('cascade');
            $table->string('room_number');
            $table->integer('capacity'); // মোট সিট সংখ্যা (যেমন: ৫)
            $table->decimal('cost_per_seat', 10, 2)->default(0); // সিট ভাড়া (অপশনাল)
            $table->timestamps();
        });

        // ৩. মেম্বার টেবিলে রুম আইডি যোগ করা
        Schema::table('hostel_members', function (Blueprint $table) {
            $table->foreignId('hostel_room_id')->nullable()->after('student_id')->constrained('hostel_rooms');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('hostel_management_tables');
    }
};
