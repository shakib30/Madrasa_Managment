<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('transports', function (Blueprint $table) {
            $table->id();
            $table->string('route_name');
            $table->string('vehicle_no')->nullable();
            $table->string('driver_name')->nullable();
            $table->string('driver_phone')->nullable();
            $table->decimal('monthly_fee', 10, 2)->default(0);
            $table->text('stops')->nullable(); // JSON array of stops
            $table->boolean('status')->default(true);
            $table->timestamps();
        });

        // Add transport_id to students
        Schema::table('students', function (Blueprint $table) {
            $table->foreignId('transport_id')->nullable()->constrained('transports')->nullOnDelete();
        });
    }
    public function down()
    {
        Schema::table('students', function (Blueprint $table) {
            $table->dropForeign(['transport_id']);
            $table->dropColumn('transport_id');
        });
        Schema::dropIfExists('transports');
    }
};
