<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     * Since the staff form is now dynamic (fields come from system settings),
     * these columns must be nullable so staff can be created without them.
     */
    public function up()
    {
        Schema::table('staff', function (Blueprint $table) {
            $table->string('designation')->nullable()->change();
            $table->string('phone')->nullable()->change();
            $table->string('gender')->nullable()->change();
            $table->date('date_of_birth')->nullable()->change();
            $table->text('address')->nullable()->change();
            $table->string('nid')->nullable()->change();
            $table->string('education')->nullable()->change();
            $table->string('father_name')->nullable()->change();
            $table->string('mother_name')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::table('staff', function (Blueprint $table) {
            // Note: reversing nullable changes is complex; skipping to avoid data loss
        });
    }
};
