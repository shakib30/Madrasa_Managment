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
        \Illuminate\Support\Facades\DB::statement('ALTER TABLE online_admissions MODIFY father_name VARCHAR(255) NULL, MODIFY mother_name VARCHAR(255) NULL, MODIFY phone VARCHAR(255) NULL, MODIFY address VARCHAR(255) NULL, MODIFY desired_class VARCHAR(255) NULL, MODIFY previous_school VARCHAR(255) NULL');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        \Illuminate\Support\Facades\DB::statement('ALTER TABLE online_admissions MODIFY father_name VARCHAR(255) NOT NULL, MODIFY mother_name VARCHAR(255) NOT NULL, MODIFY phone VARCHAR(255) NOT NULL');
    }
};
