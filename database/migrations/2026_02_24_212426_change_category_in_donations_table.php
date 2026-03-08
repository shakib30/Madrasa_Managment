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
        \Illuminate\Support\Facades\DB::statement("ALTER TABLE donations MODIFY category VARCHAR(255) DEFAULT 'sadaqah'");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        \Illuminate\Support\Facades\DB::statement("ALTER TABLE donations MODIFY category ENUM('zakat', 'sadaqah', 'lillah', 'fitra', 'other') DEFAULT 'sadaqah'");
    }
};
