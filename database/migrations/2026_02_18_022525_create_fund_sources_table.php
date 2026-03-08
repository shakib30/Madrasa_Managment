<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('fund_sources', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique(); // Zakat, Sadaqah, etc.
            $table->text('description')->nullable();
            $table->boolean('status')->default(true);
            $table->timestamps();
        });

        // Seed initial data
        DB::table('fund_sources')->insert([
            ['name' => 'Zakat', 'description' => 'Funds from Zakat donations', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Sadaqah', 'description' => 'General charity funds', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Lillah', 'description' => 'Dedicated for Madrasa expenses', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Fitra', 'description' => 'Fitra collections', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Orphan Fund', 'description' => 'For orphan students support', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'General Donation', 'description' => 'Unrestricted donations', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fund_sources');
    }
};
