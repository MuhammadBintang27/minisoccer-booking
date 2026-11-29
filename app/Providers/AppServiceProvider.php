<?php

namespace App\Providers;

use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if (app()->environment('production')) {
            URL::forceScheme('https');
        }

        ResetPassword::toMailUsing(fn (object $notifiable, string $token) => (new MailMessage)
            ->subject('Reset Password - Soccer Bumi Teuku Umar')
            ->greeting('Halo '.$notifiable->name.',')
            ->line('Kami menerima permintaan reset password untuk akun kamu.')
            ->action('Reset Password', route('password.reset', ['token' => $token, 'email' => $notifiable->getEmailForPasswordReset()]))
            ->line('Link ini berlaku '.config('auth.passwords.users.expire').' menit.')
            ->line('Kalau kamu tidak meminta reset password, abaikan email ini.'));
    }
}