<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class ResetPasswordTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_reset_password_via_emailed_link(): void
    {
        Notification::fake();
        $this->withoutVite();
        $user = User::factory()->create(['email' => 'a@example.com']);

        $this->post(route('password.email'), ['email' => 'a@example.com'])->assertSessionHas('status');

        $token = null;
        Notification::assertSentTo($user, ResetPassword::class, function ($n) use (&$token) {
            $token = $n->token;

            return true;
        });

        $this->get(route('password.reset', $token))->assertOk();

        $this->post(route('password.update'), [
            'token' => $token,
            'email' => 'a@example.com',
            'password' => 'passwordbaru123',
            'password_confirmation' => 'passwordbaru123',
        ])->assertRedirect(route('login'));

        $this->assertTrue(Hash::check('passwordbaru123', $user->fresh()->password));
    }

    public function test_unknown_email_gets_same_message_and_no_mail(): void
    {
        Notification::fake();

        $this->post(route('password.email'), ['email' => 'tidakada@example.com'])->assertSessionHas('status');

        Notification::assertNothingSent();
    }

    public function test_invalid_token_is_rejected(): void
    {
        $user = User::factory()->create(['email' => 'b@example.com']);

        $this->post(route('password.update'), [
            'token' => 'salah',
            'email' => 'b@example.com',
            'password' => 'passwordbaru123',
            'password_confirmation' => 'passwordbaru123',
        ])->assertSessionHasErrors('email');

        $this->assertFalse(Hash::check('passwordbaru123', $user->fresh()->password));
    }
}
