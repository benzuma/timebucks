<?php

namespace Tests\Feature;

use App\Http\Controllers\Helpers\ModalsHelper;
use App\Models\Account;
use App\Models\Category;
use App\Models\Plan;
use App\Models\Referral;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Video;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UncategorizedWatchLimitTest extends TestCase
{
    use RefreshDatabase;

    public function test_uncategorized_watch_limit_modal_has_priority_while_lock_is_active(): void
    {
        $user = $this->qualifiedUncategorizedUser();

        $user->account()->update([
            'uncategorized_watch_window_started_at' => now(),
            'uncategorized_watch_window_seconds' => 50 * 60,
            'uncategorized_watch_limited_until' => now()->addHours(24),
        ]);

        $modal = ModalsHelper::activeDashboardModal($user->fresh());

        $this->assertSame('uncategorizedWatchLimitModal', $modal['modalMethod']);
        $this->assertSame('dialog', $modal['modalPresentation']);
        $this->assertFalse($modal['dismissible']);
        $this->assertCount(2, $modal['buttons']);
        $this->assertStringContainsString('50 minutes/day', $modal['modalText']);
    }

    public function test_expired_uncategorized_watch_limit_is_cleared_and_other_modals_can_show(): void
    {
        $user = $this->qualifiedUncategorizedUser();

        $user->account()->update([
            'uncategorized_watch_window_started_at' => now()->subHours(25),
            'uncategorized_watch_window_seconds' => 50 * 60,
            'uncategorized_watch_limited_until' => now()->subMinute(),
        ]);

        $modal = ModalsHelper::activeDashboardModal($user->fresh());

        $this->assertSame('eighthModal', $modal['modalMethod']);
        $this->assertNull($user->fresh()->account->uncategorized_watch_limited_until);
    }

    public function test_watch_time_is_capped_after_fifty_minutes_for_qualified_uncategorized_user(): void
    {
        $user = $this->qualifiedUncategorizedUser();
        $category = Category::create(['name' => 'Sponsored']);
        $video = Video::create([
            'title' => 'Sponsored video',
            'code' => 'abc123',
            'category_id' => $category->id,
        ]);

        $response = $this->actingAs($user)->post('/watch-time', [
            'videoId' => $video->code,
            'time' => 50 * 60,
        ]);

        $response
            ->assertOk()
            ->assertJson([
                'acceptedSeconds' => 50 * 60,
                'watchLimited' => true,
            ]);

        $account = $user->fresh()->account;

        $this->assertSame(50 * 60, (int) $account->uncategorized_watch_window_seconds);
        $this->assertNotNull($account->uncategorized_watch_limited_until);

        $watchTimeAfterCap = (int) $account->watch_time;

        $response = $this->actingAs($user)->post('/watch-time', [
            'videoId' => $video->code,
            'time' => 30,
        ]);

        $response
            ->assertOk()
            ->assertJson([
                'acceptedSeconds' => 0,
                'watchLimited' => true,
            ]);

        $this->assertSame($watchTimeAfterCap, (int) $user->fresh()->account->watch_time);
    }

    private function qualifiedUncategorizedUser(): User
    {
        $user = User::factory()->create(['created_at' => now()->subDays(20)]);

        Account::create([
            'user_id' => $user->id,
            'balance' => 3000,
            'watch_time' => 750 * 60,
        ]);

        Referral::create([
            'user_id' => $user->id,
            'code' => 'owner-code',
            'has_postpaid_loan' => false,
        ]);

        Transaction::create([
            'user_id' => $user->id,
            'amount' => 2500,
            'type' => Transaction::WITHDRAW,
            'status' => Transaction::PENDING,
            'created_at' => now()->subDays(6),
            'updated_at' => now()->subDays(6),
        ]);

        Plan::create([
            'name' => 'Gold',
            'specs' => 'Test plan',
            'amount' => 300,
            'lowest_withdrawal_amount' => 2500,
            'highest_withdrawal_amount' => 5000,
        ]);

        for ($i = 0; $i < 15; $i++) {
            $friend = User::factory()->create();

            Account::create([
                'user_id' => $friend->id,
                'watch_time' => 100 * 60,
            ]);

            Referral::create([
                'user_id' => $friend->id,
                'referrer_id' => $user->id,
                'code' => "friend-code-{$i}",
                'completed' => true,
                'has_postpaid_loan' => false,
            ]);
        }

        return $user;
    }
}
