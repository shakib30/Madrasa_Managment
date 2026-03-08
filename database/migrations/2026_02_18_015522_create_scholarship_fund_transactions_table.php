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
        Schema::create('scholarship_fund_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('scholarship_fund_id')->constrained()->onDelete('cascade');
            $table->decimal('amount', 15, 2);
            $table->enum('type', ['credit', 'debit']); // Credit = Add money, Debit = Spend money
            $table->string('description')->nullable();

            // Polymorphic relation to link to Invoice, CashDisbursement, etc.
            $table->nullableMorphs('reference'); // Creates reference_id and reference_type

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
        Schema::dropIfExists('scholarship_fund_transactions');
    }
};
