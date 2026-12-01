<?php

namespace Tests\Feature;

use App\Http\Controllers\Admin\AdminUserController;
use App\Mail\AdminLoginCode;
use App\Mail\AdminPasswordResetLink;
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

    /** The reset link from the last AdminPasswordResetLink email. */
    private function sentResetUrl(): string
    {
        $url = null;
        Mail::assertSent(AdminPasswordResetLink::class, function (AdminPasswordResetLink $mail) use (&$url) {
            $url = $mail->url;

            return true;
        });

        return $url;
    }

    // ---------- Forgot password ----------

    public function test_login_page_links_to_forgot_password(): void
    {
        $this->get('/admin/login')->assertSee('Forgot password?')->assertSee('/admin/password/forgot', false);
        $this->get('/admin/password/forgot')->assertOk()->assertSee('Enter your email')->assertSee('Send reset link');
    }

    public function test_forgot_password_says_when_account_does_not_exist(): void
    {
        Mail::fake();
        $this->post('/admin/password/forgot', ['email' => 'nobody@dawistet.test'])
            ->assertSessionHasErrors(['email' => 'This account does not exist.']);
        Mail::assertNothingSent();
    }

    public function test_reset_password_with_emailed_link(): void
    {
        Mail::fake();
        $user = $this->admin(['must_change_password' => true, 'temp_password' => 'Oven-1234']);

        $this->post('/admin/password/forgot', ['email' => 'staff@dawistet.test'])
            ->assertSessionHas('status', 'Reset link sent to staff@dawistet.test. It expires in 24 hours.');

        // The link points at this site (APP_URL: localhost here, the live domain in production).
        $url = $this->sentResetUrl();
        $this->assertStringStartsWith(url('/admin/password/reset/'), $url);
        $this->assertStringContainsString('email=staff%40dawistet.test', $url);
        Mail::assertSent(AdminPasswordResetLink::class, fn ($m) => $m->hasTo('staff@dawistet.test') && $m->hours === 24
            && str_contains($m->render(), 'Reset password') && str_contains($m->render(), $url));

        // Asking again straight away is refused rather than sending a second email.
        $this->post('/admin/password/forgot', ['email' => 'staff@dawistet.test'])->assertSessionHasErrors('email');

        $this->get($url)->assertOk()->assertSee('Enter a new password for')->assertSee('staff@dawistet.test');
        $token = basename(parse_url($url, PHP_URL_PATH));

        // Weak passwords are refused with every missing rule listed.
        $this->post('/admin/password/reset', ['token' => $token, 'email' => 'staff@dawistet.test', 'password' => 'weakpass', 'password_confirmation' => 'weakpass'])
            ->assertSessionHasErrors('password');

        $this->post('/admin/password/reset', ['token' => $token, 'email' => 'staff@dawistet.test', 'password' => 'NewPass123!', 'password_confirmation' => 'NewPass123!'])
            ->assertRedirect('/admin/login')
            ->assertSessionHas('status', 'Password changed. Sign in with your new password.');

        $user->refresh();
        $this->assertTrue(Hash::check('NewPass123!', $user->password));
        $this->assertFalse($user->must_change_password);
        $this->assertNull($user->temp_password);
        $this->assertGuest();

        // The link works only once.
        $this->get($url)->assertOk()->assertSee('This reset link has expired or was already used.');
        $this->post('/admin/password/reset', ['token' => $token, 'email' => 'staff@dawistet.test', 'password' => 'Other123!', 'password_confirmation' => 'Other123!'])
            ->assertRedirect('/admin/password/forgot')->assertSessionHasErrors('email');
    }

    public function test_reset_link_expires_after_24_hours(): void
    {
        Mail::fake();
        $this->admin();
        $this->post('/admin/password/forgot', ['email' => 'staff@dawistet.test']);
        $url = $this->sentResetUrl();

        $this->travel(23)->hours();
        $this->get($url)->assertSee('Enter a new password for');

        $this->travel(2)->hours();
        $this->get($url)->assertSee('This reset link has expired or was already used.');
    }

    public function test_forged_reset_links_are_rejected(): void
    {
        $this->admin();
        $this->get('/admin/password/reset/not-a-real-token?email=staff@dawistet.test')->assertSee('This reset link has expired or was already used.');
        $this->post('/admin/password/reset', ['token' => 'not-a-real-token', 'email' => 'staff@dawistet.test', 'password' => 'NewPass123!', 'password_confirmation' => 'NewPass123!'])
            ->assertSessionHasErrors('email');
        $this->assertFalse(Hash::check('NewPass123!', User::where('email', 'staff@dawistet.test')->value('password')));
    }

    // ---------- Super admin manages admins ----------

    public function test_super_admin_creates_admin_and_sees_shareable_details(): void
    {
        $this->actingAs($this->superAdmin());

        $page = $this->get('/admin/settings')->assertOk()->assertSee('Admin accounts')->assertSee('Super admin')->assertSee('This is you.', false);
        $this->assertMatchesRegularExpression('/name="temp_password" x-model="pw"/', $page->getContent());

        $this->post('/admin/settings/admins', ['name' => 'Mary Wanjiru', 'email' => ' Mary@Dawistet.test ', 'temp_password' => '123456', 'role' => 'admin'])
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
        $this->post('/admin/settings/admins', ['name' => 'Mary', 'email' => 'mary@dawistet.test', 'temp_password' => '123456', 'role' => 'admin'])->assertSessionHasErrorsIn('admin', 'email');
        $this->post('/admin/settings/admins', ['name' => 'Joe', 'email' => 'joe@dawistet.test', 'temp_password' => '123', 'role' => 'admin'])->assertSessionHasErrorsIn('admin', 'temp_password');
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

    public function test_super_admin_can_reset_and_delete_admins_but_not_themselves(): void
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

        $this->delete("/admin/settings/admins/{$staff->id}")->assertRedirect(route('admin.settings'));
        $this->assertModelMissing($staff);
        $this->assertModelExists($boss);
    }

    public function test_deleting_an_already_deleted_admin_returns_to_settings_instead_of_404(): void
    {
        $this->actingAs($this->superAdmin());
        $staff = $this->admin();

        $this->delete("/admin/settings/admins/{$staff->id}")->assertRedirect(route('admin.settings'));
        // A double-submitted form sends the same request again.
        $this->delete("/admin/settings/admins/{$staff->id}")
            ->assertRedirect(route('admin.settings'))
            ->assertSessionHas('status', 'That admin account no longer exists.');
    }

    public function test_super_admin_can_create_another_super_admin(): void
    {
        $this->actingAs($this->superAdmin());
        $this->get('/admin/settings')->assertSee('name="role"', false)->assertSee('Super admin');

        $this->post('/admin/settings/admins', ['name' => 'Grace Achieng', 'email' => 'grace@dawistet.test', 'temp_password' => '123456', 'role' => 'super_admin'])
            ->assertSessionHasNoErrors()
            ->assertSessionHas('status', 'Super admin account created for grace@dawistet.test');

        $grace = User::where('email', 'grace@dawistet.test')->sole();
        $this->assertTrue($grace->isSuperAdmin());
        $this->assertTrue($grace->must_change_password);

        $this->post('/admin/settings/admins', ['name' => 'Joe', 'email' => 'joe@dawistet.test', 'temp_password' => '123456', 'role' => 'owner'])
            ->assertSessionHasErrorsIn('admin', 'role');
    }

    public function test_promote_and_demote_with_safety_rules(): void
    {
        $boss = $this->superAdmin();
        $staff = $this->admin();
        $this->actingAs($boss);

        // Promote an admin, then demote them back.
        $this->patch("/admin/settings/admins/{$staff->id}/role", ['role' => 'super_admin'])
            ->assertSessionHas('status', "{$staff->name} is now a super admin");
        $this->assertTrue($staff->fresh()->isSuperAdmin());
        $this->get('/admin/settings')->assertSee('Make admin');

        $this->patch("/admin/settings/admins/{$staff->id}/role", ['role' => 'admin']);
        $this->assertFalse($staff->fresh()->isSuperAdmin());
        $this->delete("/admin/settings/admins/{$staff->id}")->assertRedirect();
        $this->assertModelMissing($staff);

        // Nobody can change their own role, so the last super admin can never demote themselves.
        $this->patch("/admin/settings/admins/{$boss->id}/role", ['role' => 'admin'])->assertForbidden();
        $this->assertTrue($boss->fresh()->isSuperAdmin());
        $this->patch("/admin/settings/admins/{$boss->id}/role", ['role' => 'nonsense'])->assertForbidden();
    }

    public function test_promoted_super_admin_can_manage_accounts_including_other_super_admins(): void
    {
        $boss = $this->superAdmin();
        $staff = $this->admin(['role' => User::SUPER_ADMIN]);
        $this->actingAs($staff);

        $this->get('/admin/settings')->assertSee('Admin accounts');
        $this->put("/admin/settings/admins/{$boss->id}/password", ['temp_password' => 'Oven-1234'])->assertSessionHasNoErrors();
        $this->assertSame('Oven-1234', $boss->fresh()->temp_password);

        $this->patch("/admin/settings/admins/{$boss->id}/role", ['role' => 'admin']);
        $this->assertFalse($boss->fresh()->isSuperAdmin());
        $this->assertSame(1, User::where('role', User::SUPER_ADMIN)->count());
    }

    public function test_regular_admins_cannot_manage_accounts(): void
    {
        $boss = $this->superAdmin();
        $staff = $this->admin();
        $other = User::factory()->create(['role' => User::ADMIN]);
        $this->actingAs($staff);

        $this->get('/admin/settings')->assertOk()->assertSee('Notification emails')->assertDontSee('Admin accounts');
        $this->post('/admin/settings/admins', ['name' => 'Joe', 'email' => 'joe@dawistet.test', 'temp_password' => '123456', 'role' => 'admin'])->assertForbidden();
        $this->delete("/admin/settings/admins/{$boss->id}")->assertForbidden();
        $this->delete("/admin/settings/admins/{$other->id}")->assertForbidden();
        $this->patch("/admin/settings/admins/{$other->id}/role", ['role' => 'super_admin'])->assertForbidden();
        $this->put("/admin/settings/admins/{$other->id}/password", ['temp_password' => '123456'])->assertForbidden();
        $this->patch("/admin/settings/admins/{$other->id}/suspend")->assertForbidden();
        $this->assertFalse($other->fresh()->isSuspended());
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
        Mail::assertSent(AdminLoginCode::class);
    }

    // ---------- Delete super admins ----------

    public function test_super_admin_can_delete_another_super_admin(): void
    {
        $boss = $this->superAdmin();
        $other = $this->admin(['role' => User::SUPER_ADMIN]);
        $this->actingAs($boss);

        $this->get('/admin/settings')->assertSee('Delete account')->assertSee("Delete {$other->email}", false);
        $this->delete("/admin/settings/admins/{$other->id}")
            ->assertRedirect(route('admin.settings'))
            ->assertSessionHas('status', 'Super admin account staff@dawistet.test deleted');
        $this->assertModelMissing($other);
    }

    public function test_the_last_active_super_admin_cannot_be_deleted_or_suspended(): void
    {
        $boss = $this->superAdmin();
        // A suspended super admin does not count: they can't sign in to manage accounts.
        $other = $this->admin(['role' => User::SUPER_ADMIN, 'suspended_at' => now()]);

        $this->assertTrue($boss->isLastActiveSuperAdmin());
        $this->assertFalse($other->isLastActiveSuperAdmin());

        // The only active super admin is always the one signed in, and can't act on their own account.
        $this->actingAs($boss);
        $this->delete("/admin/settings/admins/{$boss->id}")->assertForbidden();
        $this->patch("/admin/settings/admins/{$boss->id}/suspend")->assertForbidden();
        $this->patch("/admin/settings/admins/{$boss->id}/role", ['role' => 'admin'])->assertForbidden();
        $this->assertModelExists($boss);
        $this->assertTrue($boss->fresh()->isSuperAdmin());

        // Restoring the suspended super admin makes both deletable by each other again.
        $this->patch("/admin/settings/admins/{$other->id}/unsuspend");
        $this->assertFalse($boss->fresh()->isLastActiveSuperAdmin());
    }

    // ---------- Suspend ----------

    public function test_super_admin_suspends_and_unsuspends_an_admin(): void
    {
        $boss = $this->superAdmin();
        $staff = $this->admin();
        $this->actingAs($boss);

        $this->get('/admin/settings')->assertSee('>Suspend<', false);
        $this->patch("/admin/settings/admins/{$staff->id}/suspend")
            ->assertSessionHas('status', "{$staff->name} is suspended and can no longer sign in");
        $this->assertTrue($staff->fresh()->isSuspended());
        $this->get('/admin/settings')->assertSee('>Suspended<', false)->assertSee('Unsuspend');

        $this->patch("/admin/settings/admins/{$staff->id}/unsuspend")
            ->assertSessionHas('status', "{$staff->name} can sign in again");
        $this->assertFalse($staff->fresh()->isSuspended());

        // Nobody can suspend themselves.
        $this->patch("/admin/settings/admins/{$boss->id}/suspend")->assertForbidden();
        $this->assertFalse($boss->fresh()->isSuspended());
    }

    public function test_suspended_admin_cannot_sign_in_or_reset_password(): void
    {
        Mail::fake();
        $this->admin(['suspended_at' => now()]);

        $this->post('/admin/login', ['email' => 'staff@dawistet.test', 'password' => 'secret-pass1'])
            ->assertSessionHasErrors(['email' => User::SUSPENDED_MESSAGE]);
        $this->assertGuest();

        $this->post('/admin/password/forgot', ['email' => 'staff@dawistet.test'])
            ->assertSessionHasErrors(['email' => User::SUSPENDED_MESSAGE]);
        Mail::assertNothingSent();
    }

    public function test_suspending_signs_out_an_admin_who_is_already_signed_in(): void
    {
        $staff = $this->admin();
        $this->actingAs($staff)->get('/admin')->assertOk();

        $staff->update(['suspended_at' => now()]);

        $this->get('/admin/orders')->assertRedirect(route('admin.login'))->assertSessionHasErrors(['email' => User::SUSPENDED_MESSAGE]);
        $this->assertGuest();
    }

    public function test_admin_suspended_while_waiting_for_the_code_is_not_signed_in(): void
    {
        Mail::fake();
        $staff = $this->admin();

        $this->post('/admin/login', ['email' => 'staff@dawistet.test', 'password' => 'secret-pass1'])->assertRedirect('/admin/login/verify');
        $code = null;
        Mail::assertSent(AdminLoginCode::class, function (AdminLoginCode $mail) use (&$code) {
            $code = $mail->code;

            return true;
        });

        $staff->update(['suspended_at' => now()]);

        $this->post('/admin/login/verify', ['code' => $code])->assertRedirect(route('admin.login'))->assertSessionHasErrors('email');
        $this->assertGuest();
    }
}
