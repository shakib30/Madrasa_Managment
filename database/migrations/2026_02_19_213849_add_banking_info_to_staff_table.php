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
        Schema::table('staff', function (Blueprint $table) {
            $table->string('bank_branch')->nullable()->after('bank_name');
            $table->string('mobile_banking_provider')->nullable()->after('bank_account_no'); // e.g., bKash, Nagad
            $table->string('mobile_banking_number')->nullable()->after('mobile_banking_provider');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('staff', function (Blueprint $table) {
            $table->dropColumn(['bank_branch', 'mobile_banking_provider', 'mobile_banking_number']);
        });
    }
};
