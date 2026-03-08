<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            // Add these only if they don't already exist
            if (!Schema::hasColumn('invoices', 'invoice_no')) {
                $table->string('invoice_no')->nullable()->after('invoice_number');
            }
            if (!Schema::hasColumn('invoices', 'title')) {
                $table->string('title')->nullable()->after('invoice_no');
            }
            if (!Schema::hasColumn('invoices', 'payment_date')) {
                $table->date('payment_date')->nullable()->after('status');
            }
            if (!Schema::hasColumn('invoices', 'payment_method')) {
                $table->string('payment_method')->nullable()->after('payment_date');
            }
        });
    }

    public function down(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            $table->dropColumn(['invoice_no', 'title', 'payment_date', 'payment_method']);
        });
    }
};
