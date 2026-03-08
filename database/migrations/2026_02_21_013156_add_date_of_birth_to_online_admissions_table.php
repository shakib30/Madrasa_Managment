<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('online_admissions', function (Blueprint $table) {
            $table->date('date_of_birth')->nullable()->after('dob');
        });
    }

    public function down(): void
    {
        Schema::table('online_admissions', function (Blueprint $table) {
            $table->dropColumn('date_of_birth');
        });
    }
};
