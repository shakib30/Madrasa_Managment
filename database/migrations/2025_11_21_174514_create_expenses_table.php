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
        Schema::create('expenses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('expense_category_id')->constrained();
            $table->string('title')->nullable(); // খরচের বিবরণ (সংক্ষেপে)
            $table->decimal('amount', 10, 2); // টাকার পরিমাণ
            $table->date('date'); // খরচের তারিখ
            $table->text('description')->nullable(); // বিস্তারিত
            $table->foreignId('created_by')->constrained('users'); // কে এন্ট্রি দিল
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
        Schema::dropIfExists('expenses');
    }
};
