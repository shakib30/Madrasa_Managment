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
    public function up(): void
    {
        Schema::table('messages', function (Blueprint $table) {
            $table->dropForeign(['sender_id']); // 'messages_sender_id_foreign' by default
            $table->dropForeign(['receiver_id']); // 'messages_receiver_id_foreign' by default

            $table->string('sender_type')->default('App\\\\Models\\\\User')->after('sender_id');
            $table->string('receiver_type')->default('App\\\\Models\\\\User')->after('receiver_id');

            // Index the polymorphic columns
            $table->index(['sender_type', 'sender_id']);
            $table->index(['receiver_type', 'receiver_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('messages', function (Blueprint $table) {
            $table->dropIndex(['sender_type', 'sender_id']);
            $table->dropIndex(['receiver_type', 'receiver_id']);
            $table->dropColumn('sender_type');
            $table->dropColumn('receiver_type');

            // Re-adding foreign keys would be complex here if data already violates it, 
            // but for a strict rollback we'd do it. Let's keep it simple for now.
            $table->foreign('sender_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('receiver_id')->references('id')->on('users')->onDelete('cascade');
        });
    }
};
