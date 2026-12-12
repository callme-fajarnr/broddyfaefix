<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Http\Events\RequestHandled;
use Illuminate\Support\Facades\Event;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Facades\Gate;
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
        // Bila website dipasang di subfolder (mis. MAMP: /broddyfaelite/public), Livewire
        // menulis alamat update tanpa nama folder. Di domain utama blok ini tidak berbuat apa-apa.
        // Memakai event ini karena skrip Livewire halaman publik disisipkan setelah middleware.
        Event::listen(RequestHandled::class, function (RequestHandled $event) {
            $base = $event->request->getBaseUrl();
            $content = $event->response->getContent();

            if ($base === '' || ! is_string($content)
                || ! str_contains((string) $event->response->headers->get('content-type'), 'text/html')) {
                return;
            }

            $original = $event->response->original ?? null;
            $event->response->setContent(
                str_replace('data-update-uri="/', 'data-update-uri="' . e($base) . '/', $content)
            );
            $event->response->original = $original;
        });

        // Hanya super admin yang boleh mengelola akun.
        Gate::define('manage-users', fn (User $user) => $user->isSuperadmin());

        // Tautan dibangun dari APP_URL, bukan dari header Host request,
        // supaya tidak bisa diarahkan ke domain palsu.
        ResetPassword::toMailUsing(function (User $user, string $token) {
            $url = rtrim(config('app.url'), '/')
                . route('password.reset', ['token' => $token, 'email' => $user->email], false);
            $minutes = config('auth.passwords.users.expire');

            return (new MailMessage)
                ->subject('Atur ulang password panel admin')
                ->view('emails.reset-password', compact('user', 'url', 'minutes'));
        });
    }
}
