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
        Schema::table('accounts', function (Blueprint $table) {
            $table->dateTime('uncategorized_watch_window_started_at')->nullable()->after('watch_time');
            $table->unsignedInteger('uncategorized_watch_window_seconds')->default(0)->after('uncategorized_watch_window_started_at');
            $table->dateTime('uncategorized_watch_limited_until')->nullable()->after('uncategorized_watch_window_seconds');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('accounts', function (Blueprint $table) {
            $table->dropColumn([
                'uncategorized_watch_window_started_at',
                'uncategorized_watch_window_seconds',
                'uncategorized_watch_limited_until',
            ]);
        });
    }
};
