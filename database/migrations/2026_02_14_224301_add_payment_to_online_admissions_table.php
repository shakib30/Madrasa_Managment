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
    public function up(): void
    {
        Schema::table('online_admissions', function (Blueprint $table) {
            $table->string('payment_method')->nullable()->after('email');
            $table->string('transaction_id')->nullable()->after('payment_method');
            $table->decimal('payment_amount', 8, 2)->nullable()->after('transaction_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('online_admissions', function (Blueprint $table) {
            $table->dropColumn(['payment_method', 'transaction_id', 'payment_amount']);
        });
    }
};
