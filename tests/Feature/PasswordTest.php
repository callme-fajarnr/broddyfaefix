<?php

namespace Tests\Feature;

use App\Livewire\Admin\Auth\Index as Accounts;
use App\Livewire\Admin\ChangePassword;
use App\Livewire\Auth\ForgotPassword;
use App\Livewire\Auth\ResetPassword;
use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword as ResetNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Livewire\Livewire;
use Tests\TestCase;

class PasswordTest extends TestCase
{
    use RefreshDatabase;

    private function user(string $role = User::ADMIN): User
    {
        $user = User::factory()->create(['password' => 'password-lama']);
        $user->forceFill(['role' => $role])->save();

        return $user;
    }

    private function assertPassword(User $user, string $password): void
    {
        $this->assertTrue(Hash::check($password, $user->fresh()->password));
    }

    public function test_pages_open_for_guests_and_admins(): void
    {
        $this->get('/lupa-password')->assertOk()->assertSee('Super Admin');
        $this->get('/reset-password/abc?email=a@b.com')->assertOk();
        $this->actingAs($this->user())->get('/admin/password')->assertOk()->assertSee('Ganti password');
        $this->assertDatabaseCount('visitors', 0);
    }

    public function test_superadmin_resets_another_password_and_logs_that_account_out(): void
    {
        config(['session.driver' => 'database']);
        $boss = $this->user(User::SUPERADMIN);
        $staff = $this->user();
        DB::table('sessions')->insert(['id' => 'abc', 'user_id' => $staff->id, 'payload' => '', 'last_activity' => time()]);

        Livewire::actingAs($boss)->test(Accounts::class)
            ->call('startReset', $staff->id)
            ->set('newPassword', 'pendek')->call('resetPassword')->assertHasErrors('newPassword')
            ->set('newPassword', 'password-baru')->call('resetPassword')->assertHasNoErrors();

        $this->assertPassword($staff, 'password-baru');
        $this->assertDatabaseMissing('sessions', ['id' => 'abc']);
    }

    public function test_superadmin_cannot_reset_own_password_without_the_old_one(): void
    {
        $boss = $this->user(User::SUPERADMIN);

        Livewire::actingAs($boss)->test(Accounts::class)
            ->set('resetId', $boss->id)->set('newPassword', 'password-baru')->call('resetPassword');

        $this->assertPassword($boss, 'password-lama');
    }

    public function test_plain_admin_cannot_reset_other_passwords(): void
    {
        Livewire::actingAs($this->user())->test(Accounts::class)->assertForbidden();
    }

    public function test_user_changes_own_password_only_with_the_current_one(): void
    {
        $user = $this->user();

        Livewire::actingAs($user)->test(ChangePassword::class)
            ->set('current', 'salah-sekali')->set('password', 'password-baru')->set('password_confirmation', 'password-baru')
            ->call('save')->assertHasErrors('current')
            ->set('current', 'password-lama')->call('save')->assertHasNoErrors();

        $this->assertPassword($user, 'password-baru');
    }

    public function test_reset_link_uses_app_url_and_works_once(): void
    {
        config(['mail.default' => 'smtp', 'app.url' => 'https://broddyfae.test']);
        Notification::fake();
        $user = $this->user(User::SUPERADMIN);

        Livewire::test(ForgotPassword::class)->set('email', $user->email)->call('send')->assertSet('sent', true);

        $token = null;
        Notification::assertSentTo($user, ResetNotification::class, function ($notification) use ($user, &$token) {
            $token = $notification->token;
            $mail = $notification->toMail($user);
            $this->assertStringStartsWith('https://broddyfae.test/reset-password/', $mail->viewData['url']);
            $this->assertStringContainsString('Buat password baru', view($mail->view, $mail->viewData)->render());

            return true;
        });

        $form = fn () => Livewire::test(ResetPassword::class, ['token' => $token])
            ->set('email', $user->email)->set('password', 'password-baru')->set('password_confirmation', 'password-baru');

        $form()->call('save')->assertRedirect('/login');
        $this->assertPassword($user, 'password-baru');
        $form()->call('save')->assertHasErrors('email');
    }

    public function test_unknown_email_gets_the_same_answer(): void
    {
        config(['mail.default' => 'smtp']);
        Notification::fake();

        Livewire::test(ForgotPassword::class)->set('email', 'tidak@ada.com')->call('send')->assertSet('sent', true);

        Notification::assertNothingSent();
    }

    public function test_old_reset_link_dies_when_password_is_changed(): void
    {
        $user = $this->user();
        $token = Password::createToken($user);

        $user->changePassword('password-baru');

        $this->assertFalse(Password::tokenExists($user, $token));
    }

    public function test_command_resets_a_password(): void
    {
        $user = $this->user(User::SUPERADMIN);

        $this->artisan('admin:reset-password', ['email' => $user->email])
            ->expectsQuestion('Password baru (minimal 8 karakter)', 'password-baru')
            ->assertSuccessful();

        $this->assertPassword($user, 'password-baru');
    }
}
