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
        Schema::create('bot_unmatched_messages', function (Blueprint $table) {
            $table->id();

            // Who wrote in, and the thread it came from.
            $table->unsignedBigInteger('user_id')->nullable()->index();
            $table->unsignedBigInteger('ticket_id')->nullable()->index();

            // Where the message arrived.
            $table->string('channel', 16)->default('site');

            // The member's own words, kept exactly as written so the trainer
            // can see what the assistant failed to read.
            $table->text('message');

            // Which assistant read it, and the language it would have answered
            // in, so a run of misses can be grouped by audience.
            $table->unsignedTinyInteger('persona')->nullable();
            $table->string('language', 12)->nullable();

            // The desk ticks this off once the words have been folded into the
            // assistant's knowledge, so the list only shows what is still open.
            $table->timestamp('reviewed_at')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bot_unmatched_messages');
    }
};
