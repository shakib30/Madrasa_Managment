<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->timestamps();
        });

        // Default settings insert
        $defaults = [
            ['key' => 'site_name', 'value' => 'মাদ্রাসা ম্যানেজমেন্ট সিস্টেম'],
            ['key' => 'site_name_en', 'value' => 'Madrasa Management System'],
            ['key' => 'site_logo', 'value' => null],
            ['key' => 'site_favicon', 'value' => null],
            ['key' => 'address', 'value' => ''],
            ['key' => 'phone', 'value' => ''],
            ['key' => 'email', 'value' => ''],
            ['key' => 'website', 'value' => ''],
            ['key' => 'current_session', 'value' => date('Y')],
            ['key' => 'established_year', 'value' => ''],
            ['key' => 'eiin_no', 'value' => ''],
            ['key' => 'principal_name', 'value' => ''],
            ['key' => 'principal_signature', 'value' => null],
            ['key' => 'whatsapp_api_url', 'value' => ''],
            ['key' => 'whatsapp_api_token', 'value' => ''],
            ['key' => 'smtp_host', 'value' => ''],
            ['key' => 'smtp_port', 'value' => '587'],
            ['key' => 'smtp_username', 'value' => ''],
            ['key' => 'smtp_password', 'value' => ''],
            ['key' => 'currency_symbol', 'value' => '৳'],
            ['key' => 'timezone', 'value' => 'Asia/Dhaka'],
            ['key' => 'language', 'value' => 'bn'],
        ];

        foreach ($defaults as $d) {
            $d['created_at'] = now();
            $d['updated_at'] = now();
            \Illuminate\Support\Facades\DB::table('settings')->insert($d);
        }
    }

    public function down()
    {
        Schema::dropIfExists('settings');
    }
};
