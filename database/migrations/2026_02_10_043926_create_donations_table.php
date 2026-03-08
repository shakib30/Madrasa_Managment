<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('donations', function (Blueprint $table) {
            $table->id();
            $table->string('donor_name');
            $table->string('donor_phone')->nullable();
            $table->string('donor_address')->nullable();
            $table->enum('category', ['zakat', 'sadaqah', 'lillah', 'fitra', 'other'])->default('sadaqah');
            $table->decimal('amount', 12, 2);
            $table->date('date');
            $table->string('receipt_no')->nullable();
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }
    public function down()
    {
        Schema::dropIfExists('donations');
    }
};
