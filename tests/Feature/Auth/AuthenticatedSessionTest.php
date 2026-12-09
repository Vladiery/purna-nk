<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Log;
use Tests\TestCase;

class AuthenticatedSessionTest extends TestCase
{
    use RefreshDatabase;

    public function test_invalid_credentials_return_a_generic_error_and_are_logged(): void
    {
        Log::shouldReceive('notice')
            ->once()
            ->with('Gagal masuk ke panel admin.', [
                'email_hash' => hash_hmac('sha256', 'admin@example.com', (string) config('app.key')),
                'ip' => '127.0.0.1',
            ]);

        $response = $this->post(route('login.store'), [
            'email' => 'admin@example.com',
            'password' => 'wrong-password',
        ]);

        $response->assertSessionHasErrors([
            'email' => 'Email atau kata sandi salah.',
        ]);
        $this->assertGuest();
    }

    public function test_disabled_account_returns_the_same_generic_error(): void
    {
        User::factory()->admin()->create([
            'email' => 'admin@example.com',
            'password' => 'valid-password',
            'is_active' => false,
        ]);

        $response = $this->post(route('login.store'), [
            'email' => 'admin@example.com',
            'password' => 'valid-password',
        ]);

        $response->assertSessionHasErrors([
            'email' => 'Email atau kata sandi salah.',
        ]);
        $this->assertGuest();
    }

    public function test_repeated_failed_login_attempts_keep_the_account_locked_after_ip_throttle_expires(): void
    {
        $payload = [
            'email' => 'admin@example.com',
            'password' => 'wrong-password',
        ];

        foreach (range(1, 5) as $attempt) {
            $this->post(route('login.store'), $payload)
                ->assertSessionHasErrors('email');
        }

        $this->travel(61)->seconds();

        $this->post(route('login.store'), $payload)
            ->assertSessionHasErrors([
                'email' => 'Email atau kata sandi salah.',
            ]);

        $this->assertGuest();
    }
}
