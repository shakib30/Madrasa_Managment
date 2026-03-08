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
        Schema::table('staff_applications', function (Blueprint $table) {
            $table->string('father_name')->nullable()->after('name');
            $table->string('mother_name')->nullable()->after('father_name');
            $table->string('address')->nullable()->after('mother_name');
            $table->string('gender')->nullable()->after('phone');
            $table->string('blood_group')->nullable()->after('gender');
            $table->string('nid')->nullable()->after('blood_group');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('staff_applications', function (Blueprint $table) {
            $table->dropColumn(['father_name', 'mother_name', 'address', 'gender', 'blood_group', 'nid']);
        });
    }
};
