<?php

namespace Tests\Feature;

use App\Http\Controllers\Admin\AdminUserController;
use App\Mail\AdminLoginCode;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class AdminAccountsTest extends TestCase
{
    use RefreshDatabase;

    private function superAdmin(): User
    {
        return User::factory()->create(['email' => 'boss@dawistet.test', 'password' => 'secret-pass1', 'role' => User::SUPER_ADMIN]);
    }

    private function admin(array $attributes = []): User
    {
        return User::factory()->create(['email' => 'staff@dawistet.test', 'password' => 'secret-pass1', 'role' => User::ADMIN, ...$attributes]);
    }

    /** Capture the code from the last AdminLoginCode email. */
    private function sentCode(string $purpose): string
    {
        $code = null;
        Mail::assertSent(AdminLoginCode::class, function (AdminLoginCode $mail) use (&$code, $purpose) {
            if ($mail->purpose === $purpose) {
                $code = $mail->code;
            }

            return true;
        });

        return $code;
    }

    // ---------- Forgot password ----------

    public function test_login_page_links_to_forgot_password(): void
    {
        $this->get('/admin/login')->assertSee('Forgot password?')->assertSee('/admin/password/forgot', false);
    }

    public function test_forgot_password_says_when_account_does_not_exist(): void
    {
        Mail::fake();
        $this->post('/admin/password/forgot', ['email' => 'nobody@dawistet.test'])
            ->assertSessionHasErrors(['email' => 'This account does not exist.']);
        Mail::assertNothingSent();
    }

    public function test_reset_password_with_emailed_code(): void
    {
        Mail::fake();
        $user = $this->admin();

        $this->post('/admin/password/forgot', ['email' => 'staff@dawistet.test'])->assertRedirect('/admin/password/reset');
        $code = $this->sentCode('reset');
        Mail::assertSent(AdminLoginCode::class, fn ($m) => $m->hasTo('staff@dawistet.test') && str_contains($m->envelope()->subject, 'password reset'));
        $this->get('/admin/password/reset')->assertOk()->assertSee('Expires in');

        // Weak password and wrong code are both refused.
        $this->post('/admin/password/reset', ['code' => $code, 'password' => 'short', 'password_confirmation' => 'short'])->assertSessionHasErrors('password');
        $wrong = $code === '000000' ? '111111' : '000000';
        $this->post('/admin/password/reset', ['code' => $wrong, 'password' => 'NewPass123!', 'password_confirmation' => 'NewPass123!'])->assertSessionHasErrors('code');

        $this->post('/admin/password/reset', ['code' => $code, 'password' => 'NewPass123!', 'password_confirmation' => 'NewPass123!'])
            ->assertRedirect('/admin/login')
            ->assertSessionHas('status', 'Password changed. Sign in with your new password.');

        $this->assertTrue(Hash::check('NewPass123!', $user->fresh()->password));
        $this->assertGuest();
    }

    public function test_three_bad_reset_codes_lock_out(): void
    {
        Mail::fake();
        $this->admin();
        $this->post('/admin/password/forgot', ['email' => 'staff@dawistet.test']);
        $wrong = $this->sentCode('reset') === '000000' ? '111111' : '000000';
        $body = ['code' => $wrong, 'password' => 'NewPass123!', 'password_confirmation' => 'NewPass123!'];

        $this->post('/admin/password/reset', $body);
        $this->post('/admin/password/reset', $body);
        $this->post('/admin/password/reset', $body)->assertSessionHasErrors(['email' => 'Too many failed attempts. Try again later.']);
    }

    // ---------- Super admin manages admins ----------

    public function test_super_admin_creates_admin_and_sees_shareable_details(): void
    {
        $this->actingAs($this->superAdmin());

        $page = $this->get('/admin/settings')->assertOk()->assertSee('Admin accounts')->assertSee('Super admin')->assertSee('The super admin account can’t be deleted.', false);
        $this->assertMatchesRegularExpression('/name="temp_password" x-model="pw"/', $page->getContent());

        $this->post('/admin/settings/admins', ['name' => 'Mary Wanjiru', 'email' => ' Mary@Dawistet.test ', 'temp_password' => '123456'])
            ->assertSessionHasNoErrors();

        $mary = User::where('email', 'mary@dawistet.test')->sole();
        $this->assertSame(User::ADMIN, $mary->role);
        $this->assertTrue($mary->must_change_password);
        $this->assertSame('123456', $mary->temp_password);
        $this->assertNotSame('123456', $mary->getRawOriginal('temp_password')); // stored encrypted
        $this->assertSame($mary->id, session('admin_opened'));

        // The account's expandable card always shows the sign-in details to copy.
        $this->get('/admin/settings')
            ->assertSee('mary@dawistet.test')
            ->assertSee('Waiting for first sign-in')
            ->assertSee('https://dawistetindustrial.com/admin/login')
            ->assertSee('Temporary password')
            ->assertSee('123456')
            ->assertSee('Copy message with all details')
            ->assertSee('Collapse');

        // Duplicate emails and bad temporary passwords are refused.
        $this->post('/admin/settings/admins', ['name' => 'Mary', 'email' => 'mary@dawistet.test', 'temp_password' => '123456'])->assertSessionHasErrorsIn('admin', 'email');
        $this->post('/admin/settings/admins', ['name' => 'Joe', 'email' => 'joe@dawistet.test', 'temp_password' => '123'])->assertSessionHasErrorsIn('admin', 'temp_password');
    }

    public function test_login_links_show_live_site_and_local_link_only_when_local(): void
    {
        config(['app.url' => 'http://localhost:3000']);
        $links = AdminUserController::loginLinks();
        $this->assertSame('https://dawistetindustrial.com/admin/login', $links['Live website']);
        $this->assertArrayHasKey('This computer (local)', $links);

        config(['app.url' => 'https://dawistetindustrial.com']);
        $this->assertSame(['Live website' => 'https://dawistetindustrial.com/admin/login'], AdminUserController::loginLinks());
    }

    public function test_super_admin_can_reset_and_delete_admins_but_never_the_super_admin(): void
    {
        $boss = $this->superAdmin();
        $staff = $this->admin();
        $this->actingAs($boss);

        $this->put("/admin/settings/admins/{$staff->id}/password", ['temp_password' => 'Oven-1234'])
            ->assertSessionHas('admin_opened', $staff->id);
        $this->assertSame('Oven-1234', $staff->fresh()->temp_password);
        $this->assertTrue($staff->fresh()->must_change_password);
        $this->assertTrue(Hash::check('Oven-1234', $staff->fresh()->password));

        $this->delete("/admin/settings/admins/{$boss->id}")->assertForbidden();
        $this->put("/admin/settings/admins/{$boss->id}/password", ['temp_password' => 'Oven-1234'])->assertForbidden();

        $this->delete("/admin/settings/admins/{$staff->id}")->assertRedirect();
        $this->assertModelMissing($staff);
        $this->assertModelExists($boss);
    }

    public function test_regular_admins_cannot_manage_accounts(): void
    {
        $boss = $this->superAdmin();
        $staff = $this->admin();
        $other = User::factory()->create(['role' => User::ADMIN]);
        $this->actingAs($staff);

        $this->get('/admin/settings')->assertOk()->assertSee('Notification emails')->assertDontSee('Admin accounts');
        $this->post('/admin/settings/admins', ['name' => 'Joe', 'email' => 'joe@dawistet.test', 'temp_password' => '123456'])->assertForbidden();
        $this->delete("/admin/settings/admins/{$boss->id}")->assertForbidden();
        $this->delete("/admin/settings/admins/{$other->id}")->assertForbidden();
        $this->put("/admin/settings/admins/{$other->id}/password", ['temp_password' => '123456'])->assertForbidden();
        $this->assertSame(3, User::count());
    }

    // ---------- First sign-in with a temporary password ----------

    public function test_first_sign_in_skips_code_and_forces_password_change_then_codes_apply(): void
    {
        Mail::fake();
        $this->admin(['password' => '123456', 'must_change_password' => true]);

        // Temporary password signs straight in, with no code, to the change-password screen.
        $this->post('/admin/login', ['email' => 'staff@dawistet.test', 'password' => '123456'])->assertRedirect('/admin/password/change');
        Mail::assertNothingSent();
        $this->assertAuthenticated();

        // Every other admin page sends them back until they choose a password.
        $this->get('/admin')->assertRedirect('/admin/password/change');
        $this->get('/admin/orders')->assertRedirect('/admin/password/change');
        $this->get('/admin/password/change')->assertOk()->assertSee('Enter a new password');

        $this->put('/admin/password/change', ['password' => 'NewPass123!', 'password_confirmation' => 'Different1'])->assertSessionHasErrors('password');
        // Each missing requirement is reported, not just the first.
        $this->put('/admin/password/change', ['password' => '12345678', 'password_confirmation' => '12345678'])->assertSessionHasErrors('password');
        $messages = session('errors')->get('password');
        $this->assertContains('The password must contain at least one capital and one lowercase letter.', $messages);
        $this->assertContains('The password must contain at least one special character, e.g. ! @ # $.', $messages);
        $this->followingRedirects()->put('/admin/password/change', ['password' => 'abcdefgh', 'password_confirmation' => 'abcdefgh'])->assertSee('at least one special character', false)->assertSee('at least one number', false);

        $this->put('/admin/password/change', ['password' => 'NewPass123!', 'password_confirmation' => 'NewPass123!'])->assertRedirect('/admin');
        $this->assertNull(User::where('email', 'staff@dawistet.test')->sole()->temp_password);

        $this->get('/admin')->assertOk();
        $this->get('/admin/password/change')->assertRedirect('/admin');

        // Next sign-in uses the emailed code like everyone else.
        $this->post('/admin/logout');
        $this->post('/admin/login', ['email' => 'staff@dawistet.test', 'password' => 'NewPass123!'])->assertRedirect('/admin/login/verify');
        $this->assertGuest();
        Mail::assertSent(AdminLoginCode::class, fn ($m) => $m->purpose === 'sign-in');
    }
}
