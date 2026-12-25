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
        Schema::create('bot_learned_topics', function (Blueprint $table) {
            $table->id();

            // Which assistant the topic belongs to, so a question taught to one
            // track never answers on another. Nullable to allow a topic that is
            // safe on every track.
            $table->unsignedTinyInteger('persona')->nullable()->index();

            // A short machine name for the topic, prefixed so it can never
            // collide with a hand-written bank key.
            $table->string('topic', 64);

            // The first question that produced it, kept for the reviewer.
            $table->text('sample_question')->nullable();

            // The words that route to it, in the same comma-separated shape the
            // hand-written banks use, so the same scorer reads both.
            $table->text('routing_words')->nullable();

            // The paraphrases, as JSON, in English — the app translates them on
            // the way out exactly like every other line.
            $table->json('answers');

            // pending until a person approves it; only approved topics answer.
            $table->string('status', 16)->default('pending')->index();

            // The trainer row this came from, so the two lists can be tied.
            $table->unsignedBigInteger('source_unmatched_id')->nullable();

            // How many times an approved topic has been used to answer.
            $table->unsignedInteger('hits')->default(0);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bot_learned_topics');
    }
};
