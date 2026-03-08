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
    public function up(): void
    {
        Schema::create('staff', function (Blueprint $table) {
            $table->id();
            // Foreign key to link with the users table
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            
            $table->string('designation'); // e.g., Head Teacher, Assistant Teacher, Accountant
            $table->string('department')->nullable(); // e.g., Academic, Accounts
            $table->string('phone');
            $table->string('gender');
            $table->date('date_of_birth');
            $table->date('join_date');
            $table->text('address');
            $table->decimal('basic_salary', 10, 2)->nullable();
            $table->string('photo')->nullable(); // To store the path of the photo
            $table->boolean('status')->default(1); // 1=Active, 0=Inactive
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
        Schema::dropIfExists('staff');
    }
};
