<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('donations', function (Blueprint $table) {
            $table->string('donor_email')->nullable()->after('donor_phone');
            $table->string('payment_method')->default('cash')->after('category'); // cash, bkash, nagad, bank
            $table->string('transaction_id')->nullable()->after('payment_method');
            $table->string('status')->default('approved')->after('amount'); // pending, approved, rejected. Default approved for admin created ones, checking logic in controller.
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('donations', function (Blueprint $table) {
            $table->dropColumn(['donor_email', 'payment_method', 'transaction_id', 'status']);
        });
    }
};
