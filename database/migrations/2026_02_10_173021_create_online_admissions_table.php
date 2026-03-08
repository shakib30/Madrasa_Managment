<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('online_admissions', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('father_name');
            $table->string('mother_name');
            $table->date('dob')->nullable();
            $table->string('phone');
            $table->string('address')->nullable();
            $table->string('desired_class')->nullable();
            $table->string('previous_school')->nullable();
            $table->string('photo')->nullable();
            $table->string('birth_certificate')->nullable();
            $table->string('tracking_no')->unique();
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->text('admin_note')->nullable();
            $table->timestamps();
        });
    }
    public function down()
    {
        Schema::dropIfExists('online_admissions');
    }
};
