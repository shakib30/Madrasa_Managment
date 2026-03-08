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
        if (Schema::hasColumn('students', 'transport_id')) {
            Schema::table('students', function (Blueprint $table) {
                $table->dropForeign(['transport_id']);
                $table->dropColumn('transport_id');
            });
        }
        Schema::dropIfExists('transports');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Could recreate it here but we are discarding it
    }
};
