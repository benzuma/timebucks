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
        Schema::create('reply_clips', function (Blueprint $table) {
            $table->id();
            // The shortcut an agent types (e.g. "/hi"). Shared by the whole
            // support desk, so it must be unique across the table.
            $table->string('shortcut', 40)->unique();
            $table->text('text');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reply_clips');
    }
};
