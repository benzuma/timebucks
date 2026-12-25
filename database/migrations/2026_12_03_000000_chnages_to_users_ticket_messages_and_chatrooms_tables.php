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
        Schema::table('users', function (Blueprint $table) {
            $table->string('language')->nullable();
            $table->string('phone')->nullable();
            $table->string('timezone')->nullable();
            $table->text('bio')->nullable();
        });

        Schema::table('ticket_messages', function (Blueprint $table) {
            $table->string('lang')->nullable();
            $table->text('translated_content')->nullable();
        });

        Schema::table('chatrooms', function (Blueprint $table) {
            $table->string('lang')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['language', 'phone', 'timezone', 'bio']);
        });

        Schema::table('ticket_messages', function (Blueprint $table) {
            $table->dropColumn(['lang', 'translated_content']);
        });

        Schema::table('chatrooms', function (Blueprint $table) {
            $table->dropColumn('lang');
        });
    }
};
