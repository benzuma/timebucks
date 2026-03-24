<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DisbursementAttemptPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_disbursement_attempt_page_requires_authentication(): void
    {
        $response = $this->get(route('disbursement-attempt'));

        $response->assertRedirect(route('login'));
    }

    public function test_authenticated_user_can_view_disbursement_attempt_page(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->get(route('disbursement-attempt'));

        $response
            ->assertOk()
            ->assertSee('Disbursement Attempt')
            ->assertSee('Withdrawal Processing And Disbursement')
            ->assertSee('Payout Operations')
            ->assertSee('Countdown to next attempt');
    }
}
