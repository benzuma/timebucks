<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const TABLES = ['accounts', 'addresses', 'categories', 'chatrooms', 'comments', 'countries', 'facebook_adverts', 'facebook_groups', 'fake_comments', 'payment_methods', 'plans', 'recent_transactions', 'referral_plans', 'referrals', 'refund_guarantees', 'telegram_adverts', 'telegram_announcements', 'ticket_messages', 'ticket_notifications', 'tickets', 'transactions', 'users', 'video_users', 'videos', 'withdraw_trackings'];

    public function up(): void
    {
        foreach (self::TABLES as $name) {
            if (Schema::hasTable($name) && !Schema::hasColumn($name, 'deleted_at')) {
                Schema::table($name, function (Blueprint $table) {
                    $table->softDeletes();
                });
                if (in_array($name, ['users', 'accounts'], true)) {
                    Schema::table($name, function (Blueprint $table) {
                        $table->index('deleted_at');
                    });
                }
            }
        }
    }

    public function down(): void
    {
        throw new LogicException('Retention metadata must be preserved; this migration cannot be reversed automatically.');
    }
};
