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
            // The virtual support agent who was on duty when a support reply was
            // sent. Stored per message so an older reply always keeps the agent
            // it was originally sent by, even after the rota rotates.
            $table->string('agent_name')->nullable()->after('translated_content');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ticket_messages', function (Blueprint $table) {
            $table->dropColumn('agent_name');
        });
    }
};
