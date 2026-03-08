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
        Schema::create('scholarship_funds', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // e.g., "Zakat Fund", "General Merit Fund"
            $table->text('description')->nullable();
            $table->decimal('current_balance', 15, 2)->default(0);
            $table->decimal('target_amount', 15, 2)->nullable(); // Optional fundraising goal
            $table->boolean('status')->default(true); // Active/Inactive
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
        Schema::dropIfExists('scholarship_funds');
    }
};
