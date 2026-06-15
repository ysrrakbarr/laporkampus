<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class EmailVerificationRedirectTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_redirects_unverified_user_to_email_verification_notice(): void
    {
        Notification::fake();

        $response = $this->post('/register', [
            'name' => 'Pelapor Baru',
            'nim' => 'PNC999',
            'email' => 'pelapor@example.com',
            'password' => 'password',
        ]);

        $response->assertRedirect(route('verification.notice'));
        $this->assertAuthenticated();

        Notification::assertSentTo(User::where('email', 'pelapor@example.com')->first(), VerifyEmail::class);
    }

    public function test_unverified_user_dashboard_redirects_to_email_verification_notice(): void
    {
        $user = User::factory()->create([
            'email_verified_at' => null,
            'role' => 'user',
        ]);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertRedirect(route('verification.notice'));
    }

    public function test_verified_user_dashboard_renders_without_role_redirect_chain(): void
    {
        $user = User::factory()->create([
            'email_verified_at' => now(),
            'role' => 'user',
        ]);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk();
        $response->assertViewIs('dashboard');
    }

    public function test_verified_user_can_open_report_create_menu(): void
    {
        $user = User::factory()->create([
            'email_verified_at' => now(),
            'role' => 'user',
        ]);

        $response = $this->actingAs($user)->get('/user/reports/create');

        $response->assertOk();
        $response->assertViewIs('report.create');
    }

    public function test_verified_user_can_open_report_history_menu(): void
    {
        $user = User::factory()->create([
            'email_verified_at' => now(),
            'role' => 'user',
        ]);

        $response = $this->actingAs($user)->get('/user/reports');

        $response->assertOk();
        $response->assertViewIs('report.history');
    }
}
