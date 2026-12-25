<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('ticket_messages', function (Blueprint $table) {
            // Marks a message as written by the assistant rather than a person,
            // so the thread can show it under the assistant's own name/badge.
            $table->boolean('is_bot')->default(false)->after('agent_name');

            // The topic the assistant answered with (for later reporting and
            // for the answer flow).
            $table->string('bot_topic', 64)->nullable()->after('is_bot');

            // Whether this reply offered the "request a person" button.
            $table->boolean('bot_offer_human')->default(false)->after('bot_topic');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ticket_messages', function (Blueprint $table) {
            $table->dropColumn(['is_bot', 'bot_topic', 'bot_offer_human']);
        });
    }
};
