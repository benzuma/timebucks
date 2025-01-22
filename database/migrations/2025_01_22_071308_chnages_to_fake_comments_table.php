<?php

use App\Models\Comment;
use App\Models\ReferralPlan;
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
        Schema::table('fake_comments', function (Blueprint $table) {
            $table->foreignIdFor(ReferralPlan::class)->nullable();
            $table->integer('type')->default(Comment::VIDEO)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('fake_comments', function (Blueprint $table) {
            // $table->dropForeignIdFor(ReferralPlan::class);
            $table->dropColumn('referral_plan_id');
            $table->dropColumn('type');
        });
    }
};
