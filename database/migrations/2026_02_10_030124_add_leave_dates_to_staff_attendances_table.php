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
        Schema::table('staff_attendances', function (Blueprint $table) {
            $table->date('leave_start_date')->nullable()->after('note');
            $table->date('leave_end_date')->nullable()->after('leave_start_date');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('staff_attendances', function (Blueprint $table) {
            //
        });
    }
};
