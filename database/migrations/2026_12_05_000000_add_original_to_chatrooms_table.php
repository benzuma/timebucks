<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * The chatroom stores each scripted line twice: the canonical English base
     * in "message" and the speaker's own-language line in "original". The chat
     * UI translates the English base for each viewer and can reveal the
     * original on demand.
     */
    public function up(): void
    {
        Schema::table('chatrooms', function (Blueprint $table) {
            $table->text('original')->nullable()->after('message');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('chatrooms', function (Blueprint $table) {
            $table->dropColumn('original');
        });
    }
};
